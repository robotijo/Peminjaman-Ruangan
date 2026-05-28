<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $stats = [
            'total_bookings' => Booking::count(),
            'active_rooms'   => Room::where('is_active', true)->count(),
            'pending'        => Booking::where('status', BookingStatus::PENDING)->count(),
            'today_bookings' => Booking::whereDate('booking_date', $today)
                ->whereIn('status', [BookingStatus::APPROVED, BookingStatus::ONGOING])
                ->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
