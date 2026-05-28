<?php

namespace App\Http\Controllers\User;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class BookingController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $statuses = ['all', 'pending', 'approved', 'ongoing', 'rejected', 'cancelled', 'completed'];
        $activeTab = in_array($request->status, $statuses) ? $request->status : 'all';

        $query = Booking::with(['room.facilities', 'room.roomType'])
            ->where('user_id', auth()->id())
            ->orderByRaw("FIELD(status, 'ongoing', 'approved', 'pending', 'rejected', 'cancelled', 'completed')")
            ->orderBy('booking_date', 'desc');

        if ($activeTab !== 'all') {
            $query->where('status', $activeTab);
        }

        $bookings = $query->get();

        $counts = Booking::where('user_id', auth()->id())
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('user.bookings.index', compact('bookings', 'activeTab', 'counts'));
    }

    public function create(Request $request)
    {
        $room = Room::with('facilities', 'roomType')->findOrFail($request->room_id);

        if (! $room->is_active) {
            return redirect()->route('home')->with('error', 'Ruangan tidak tersedia untuk dipinjam.');
        }

        $date      = $request->date && $request->date >= today()->format('Y-m-d')
            ? $request->date
            : today()->format('Y-m-d');
        $startTime = $request->start_time;
        $endTime   = $request->end_time;
        $kapasitas = $request->integer('kapasitas') ?: null;

        $timeSlots    = AppSetting::timeSlots();
        $bookingStart = AppSetting::get('booking_start', '07:00');
        $bookingEnd   = AppSetting::get('booking_end',   '21:00');

        return view('user.bookings.create', compact('room', 'date', 'startTime', 'endTime', 'kapasitas', 'timeSlots', 'bookingStart', 'bookingEnd'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_id'          => 'required|exists:rooms,id',
            'booking_date'     => 'required|date|after_or_equal:today',
            'start_time'       => 'required|date_format:H:i',
            'end_time'         => 'required|date_format:H:i',
            'purpose'          => 'required|string|max:255',
            'attendees_count'  => 'required|integer|min:1',
            'notes'            => 'nullable|string|max:1000',
        ], [
            'room_id.required'         => 'Ruangan wajib dipilih.',
            'room_id.exists'           => 'Ruangan tidak ditemukan.',
            'booking_date.required'    => 'Tanggal peminjaman wajib diisi.',
            'booking_date.date'        => 'Format tanggal tidak valid.',
            'booking_date.after_or_equal' => 'Tanggal tidak boleh di masa lalu.',
            'start_time.required'      => 'Jam mulai wajib diisi.',
            'start_time.date_format'   => 'Format jam mulai tidak valid.',
            'end_time.required'        => 'Jam selesai wajib diisi.',
            'end_time.date_format'     => 'Format jam selesai tidak valid.',
            'purpose.required'         => 'Keperluan/tujuan wajib diisi.',
            'purpose.max'              => 'Keperluan maksimal 255 karakter.',
            'attendees_count.required' => 'Perkiraan jumlah peserta wajib diisi.',
            'attendees_count.integer'  => 'Jumlah peserta harus berupa angka.',
            'attendees_count.min'      => 'Jumlah peserta minimal 1.',
        ]);

        $validator->after(function ($v) use ($request) {
            $start = $request->start_time;
            $end   = $request->end_time;

            if (! $start || ! $end) return;

            try {
                $startCarbon = Carbon::createFromFormat('H:i', $start)->startOfMinute();
                $endCarbon   = Carbon::createFromFormat('H:i', $end)->startOfMinute();
            } catch (\Exception $e) {
                return;
            }

            if ($endCarbon <= $startCarbon) {
                $v->errors()->add('end_time', 'Jam selesai harus lebih dari jam mulai.');
                return;
            }

            if ($startCarbon->diffInMinutes($endCarbon) < 30) {
                $v->errors()->add('end_time', 'Durasi minimal 30 menit.');
                return;
            }

            // Jam operasional dari database settings
            $opStart = AppSetting::get('booking_start', '07:00');
            $opEnd   = AppSetting::get('booking_end',   '21:00');

            try {
                $opStartCarbon = Carbon::createFromFormat('H:i', $opStart)->startOfMinute();
                $opEndCarbon   = Carbon::createFromFormat('H:i', $opEnd)->startOfMinute();
            } catch (\Exception $e) {
                return;
            }

            if ($startCarbon < $opStartCarbon) {
                $v->errors()->add('start_time', "Jam mulai tidak boleh sebelum {$opStart}.");
            }

            if ($endCarbon > $opEndCarbon) {
                $v->errors()->add('end_time', "Jam selesai tidak boleh lebih dari {$opEnd}.");
            }
        });

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $validator->validated();

        // Pastikan ruangan masih aktif
        $room = Room::findOrFail($data['room_id']);
        if (! $room->is_active) {
            return back()
                ->withErrors(['room_id' => 'Ruangan sudah tidak tersedia untuk dipinjam.'])
                ->withInput();
        }

        // Check conflict with APPROVED bookings only
        $conflict = Booking::where('room_id', $data['room_id'])
            ->where('booking_date', $data['booking_date'])
            ->where('status', BookingStatus::APPROVED)
            ->where('start_time', '<', $data['end_time'] . ':00')
            ->where('end_time', '>', $data['start_time'] . ':00')
            ->exists();

        if ($conflict) {
            return back()
                ->withErrors(['start_time' => 'Ruangan sudah terpesan pada waktu tersebut.'])
                ->withInput();
        }

        $booking = Booking::create([
            'user_id'         => auth()->id(),
            'room_id'         => $data['room_id'],
            'booking_date'    => $data['booking_date'],
            'start_time'      => $data['start_time'] . ':00',
            'end_time'        => $data['end_time'] . ':00',
            'purpose'         => $data['purpose'],
            'attendees_count' => $data['attendees_count'],
            'notes'           => $data['notes'] ?? null,
            'status'          => BookingStatus::PENDING,
        ]);

        return redirect()->route('bookings.success', $booking);
    }

    public function success(Booking $booking)
    {
        $this->authorize('view', $booking);

        $booking->load(['room.facilities', 'room.roomType']);

        return view('user.bookings.success', compact('booking'));
    }

    public function show(Booking $booking)
    {
        $this->authorize('view', $booking);

        $booking->load(['room.facilities', 'room.roomType', 'reviewer']);

        return view('user.bookings.show', compact('booking'));
    }

    public function cancel(Booking $booking)
    {
        $this->authorize('cancel', $booking);

        if ($booking->status !== BookingStatus::PENDING) {
            return back()->with('error', 'Hanya peminjaman berstatus Menunggu yang dapat dibatalkan.');
        }

        $booking->update(['status' => BookingStatus::CANCELLED]);

        return redirect()->route('user.bookings.index')
            ->with('success', 'Peminjaman berhasil dibatalkan.');
    }
}
