<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    public function index(): \Illuminate\View\View
    {
        $rooms = Room::orderBy('name')->get();

        return view('admin.monitoring.index', compact('rooms'));
    }

    public function calendar(Request $request): JsonResponse
    {
        $query = Booking::with(['user', 'room.facilities'])
            ->whereBetween('booking_date', [
                $request->get('start', now()->startOfMonth()->toDateString()),
                $request->get('end', now()->endOfMonth()->toDateString()),
            ]);

        if ($request->filled('room_id')) {
            $query->where('room_id', $request->room_id);
        }

        $events = $query->get()->map(function (Booking $booking) {
            return [
                'id'    => $booking->id,
                'title' => $booking->user->name . ' — ' . $booking->room->name,
                'start' => $booking->booking_date->format('Y-m-d') . 'T' . $booking->start_time,
                'end'   => $booking->booking_date->format('Y-m-d') . 'T' . $booking->end_time,
                'color' => $this->statusColor($booking->status),
                'classNames'    => ['status-' . $booking->status->value],
                'extendedProps' => [
                    'room'       => $booking->room->name,
                    'borrower'   => $booking->user->name,
                    'purpose'    => $booking->purpose,
                    'status'     => $booking->status->label(),
                    'status_key' => $booking->status->value,
                    'start_time' => $booking->start_time,
                    'end_time'   => $booking->end_time,
                    'facilities' => $booking->room->facilities->pluck('name')->toArray(),
                ],
            ];
        });

        return response()->json($events);
    }

    private function statusColor(BookingStatus $status): string
    {
        return match ($status) {
            BookingStatus::PENDING   => '#f59e0b',
            BookingStatus::APPROVED  => '#22c55e',
            BookingStatus::ONGOING   => '#3b82f6',
            BookingStatus::CANCELLED => '#9ca3af',
            BookingStatus::REJECTED  => '#ef4444',
            BookingStatus::COMPLETED => '#6366f1',
        };
    }
}
