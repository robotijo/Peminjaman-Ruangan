<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    use AuthorizesRequests;

    public function pending(Request $request)
    {
        $rooms = Room::orderBy('name')->get();

        $query = Booking::with(['user', 'room'])
            ->where('status', BookingStatus::PENDING)
            ->orderBy('created_at', 'asc');

        if ($request->filled('room_id')) {
            $query->where('room_id', $request->room_id);
        }

        if ($request->filled('date')) {
            $query->whereDate('booking_date', $request->date);
        }

        $bookings = $query->get();

        return view('admin.bookings.pending', compact('bookings', 'rooms'));
    }

    public function index(Request $request)
    {
        $rooms = Room::orderBy('name')->get();

        $query = Booking::with(['user', 'room'])
            ->orderByRaw("FIELD(status, 'pending', 'ongoing', 'approved', 'rejected', 'cancelled', 'completed')")
            ->orderBy('created_at', 'desc');

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('room_id')) {
            $query->where('room_id', $request->room_id);
        }

        if ($request->filled('date')) {
            $query->whereDate('booking_date', $request->date);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"));
        }

        $bookings = $query->get();

        return view('admin.bookings.index', compact('bookings', 'rooms'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'room.facilities', 'room.roomType', 'reviewer']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function approve(Booking $booking)
    {
        $this->authorize('approve', $booking);

        if ($booking->status !== BookingStatus::PENDING) {
            return back()->with('error', 'Hanya peminjaman berstatus Menunggu yang dapat disetujui.');
        }

        $booking->update([
            'status'      => BookingStatus::APPROVED,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Peminjaman berhasil disetujui.');
    }

    public function reject(Request $request, Booking $booking)
    {
        $this->authorize('reject', $booking);

        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
        ]);

        if ($booking->status !== BookingStatus::PENDING) {
            return back()->with('error', 'Hanya peminjaman berstatus Menunggu yang dapat ditolak.');
        }

        $booking->update([
            'status'           => BookingStatus::REJECTED,
            'reviewed_by'      => auth()->id(),
            'reviewed_at'      => now(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        return back()->with('success', 'Peminjaman berhasil ditolak.');
    }
}
