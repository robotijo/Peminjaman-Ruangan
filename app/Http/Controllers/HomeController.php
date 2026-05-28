<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;

class HomeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::orderBy('name')->get();

        $availableToday = null;
        $bookedToday    = null;
        $myActiveBookings = null;

        if (auth()->check()) {
            $today           = today();
            $totalActive     = Room::where('is_active', true)->count();

            $bookedRoomCount = Booking::whereDate('booking_date', $today)
                ->whereIn('status', [
                    BookingStatus::APPROVED->value,
                    BookingStatus::ONGOING->value,
                ])
                ->distinct('room_id')
                ->count('room_id');

            $bookedToday    = $bookedRoomCount;
            $availableToday = max(0, $totalActive - $bookedRoomCount);

            $myActiveBookings = Booking::where('user_id', auth()->id())
                ->whereIn('status', [
                    BookingStatus::PENDING->value,
                    BookingStatus::APPROVED->value,
                    BookingStatus::ONGOING->value,
                ])
                ->count();
        }

        return view('home', compact(
            'roomTypes',
            'availableToday',
            'bookedToday',
            'myActiveBookings'
        ));
    }
}
