<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Models\AppSetting;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $roomTypes = RoomType::orderBy('name')->get();

        $searched = $request->hasAny([
            'tanggal', 'jam_mulai', 'jam_selesai',
            'jenis_ruangan', 'kapasitas', 'keyword', 'tersedia',
        ]);

        $rooms = null;

        if ($searched) {
            $query = Room::with(['roomType', 'facilities'])
                ->where('is_active', true);

            if ($request->filled('jenis_ruangan')) {
                $query->where('room_type_id', $request->jenis_ruangan);
            }

            if ($request->filled('kapasitas')) {
                $query->where('capacity', '>=', (int) $request->kapasitas);
            }

            if ($request->filled('keyword')) {
                $kw = $request->keyword;
                $query->where(function ($q) use ($kw) {
                    $q->where('name', 'like', "%{$kw}%")
                      ->orWhere('location', 'like', "%{$kw}%");
                });
            }

            $rooms = $query->orderBy('name')->get();

            $hasTimeFilter = $request->filled('tanggal')
                && $request->filled('jam_mulai')
                && $request->filled('jam_selesai');

            $rooms->each(function ($room) use ($request, $hasTimeFilter) {
                if ($hasTimeFilter) {
                    $room->is_available = ! Booking::where('room_id', $room->id)
                        ->whereDate('booking_date', $request->tanggal)
                        ->whereIn('status', [
                            BookingStatus::APPROVED->value,
                            BookingStatus::ONGOING->value,
                        ])
                        ->where('start_time', '<', $request->jam_selesai)
                        ->where('end_time', '>', $request->jam_mulai)
                        ->exists();
                } else {
                    $room->is_available = true;
                }
            });

            if ($request->boolean('tersedia')) {
                $rooms = $rooms->filter(fn ($r) => $r->is_available)->values();
            }
        }

        $availableToday = $bookedToday = $myActiveBookings = null;

        if (auth()->check()) {
            $today           = today();
            $totalActive     = Room::where('is_active', true)->count();
            $bookedRoomCount = Booking::whereDate('booking_date', $today)
                ->whereIn('status', [BookingStatus::APPROVED->value, BookingStatus::ONGOING->value])
                ->distinct('room_id')
                ->count('room_id');

            $bookedToday      = $bookedRoomCount;
            $availableToday   = max(0, $totalActive - $bookedRoomCount);
            $myActiveBookings = Booking::where('user_id', auth()->id())
                ->whereIn('status', [
                    BookingStatus::PENDING->value,
                    BookingStatus::APPROVED->value,
                    BookingStatus::ONGOING->value,
                ])
                ->count();
        }

        $timeSlots    = AppSetting::timeSlots();
        $bookingStart = AppSetting::get('booking_start', '07:00');
        $bookingEnd   = AppSetting::get('booking_end',   '21:00');

        return view('home', compact(
            'roomTypes', 'rooms', 'searched',
            'availableToday', 'bookedToday', 'myActiveBookings',
            'timeSlots', 'bookingStart', 'bookingEnd'
        ));
    }

    public function show(Room $room)
    {
        $room->load(['roomType', 'facilities']);

        $upcomingBookings = Booking::where('room_id', $room->id)
            ->whereDate('booking_date', '>=', today())
            ->whereIn('status', [
                BookingStatus::APPROVED->value,
                BookingStatus::ONGOING->value,
            ])
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->limit(30)
            ->get();

        return view('rooms.show', compact('room', 'upcomingBookings'));
    }
}
