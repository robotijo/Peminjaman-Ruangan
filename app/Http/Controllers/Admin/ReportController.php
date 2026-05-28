<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $rooms    = Room::orderBy('name')->get();
        $units    = User::whereNotNull('unit')->where('unit', '!=', '')->distinct()->orderBy('unit')->pluck('unit');
        $activeTab = $request->get('tab', 'rekap');

        // ── Rekap Peminjaman ─────────────────────────────────────────────
        $rekapQuery = Booking::with(['user', 'room'])
            ->orderBy('booking_date', 'desc')
            ->orderBy('start_time', 'desc');

        if ($request->filled('date_from')) {
            $rekapQuery->whereDate('booking_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $rekapQuery->whereDate('booking_date', '<=', $request->date_to);
        }
        if ($request->filled('room_id')) {
            $rekapQuery->where('room_id', $request->room_id);
        }
        if ($request->filled('status') && $request->status !== 'all') {
            $rekapQuery->where('status', $request->status);
        }
        if ($request->filled('unit')) {
            $unit = $request->unit;
            $rekapQuery->whereHas('user', fn ($q) => $q->where('unit', $unit));
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $rekapQuery->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$search}%"));
        }

        $bookings = $rekapQuery->get();

        $stats = [
            'total'     => $bookings->count(),
            'approved'  => $bookings->filter(fn ($b) => in_array($b->status->value, ['approved', 'completed', 'ongoing']))->count(),
            'rejected'  => $bookings->where('status', BookingStatus::REJECTED)->count(),
            'cancelled' => $bookings->where('status', BookingStatus::CANCELLED)->count(),
        ];

        // ── Statistik Penggunaan Ruangan ─────────────────────────────────
        $period     = $request->get('period', 'all');
        $statsQuery = Booking::query();

        if ($period === 'month') {
            $statsQuery->whereYear('booking_date', now()->year)
                       ->whereMonth('booking_date', now()->month);
        } elseif ($period === '3months') {
            $statsQuery->whereBetween('booking_date', [
                now()->subMonths(3)->startOfDay(),
                now()->addMonths(3)->endOfDay(),
            ]);
        }

        $statsBookings = $statsQuery->get()->groupBy('room_id');

        $roomStats = Room::orderBy('name')->get()->map(function ($room) use ($statsBookings) {
            $rb       = $statsBookings->get($room->id, collect());
            $approved = $rb->filter(fn ($b) => in_array($b->status->value, ['approved', 'completed', 'ongoing']));

            $totalMinutes = $approved->sum(function ($b) {
                [$sh, $sm] = array_pad(explode(':', $b->start_time), 2, 0);
                [$eh, $em] = array_pad(explode(':', $b->end_time), 2, 0);
                return (($eh * 60 + $em) - ($sh * 60 + $sm));
            });

            return [
                'name'     => $room->name,
                'code'     => $room->code,
                'total'    => $rb->count(),
                'approved' => $approved->count(),
                'rejected' => $rb->filter(fn ($b) => $b->status->value === 'rejected')->count(),
                'hours'    => number_format($totalMinutes / 60, 1),
            ];
        });

        return view('admin.reports.index', compact(
            'bookings', 'rooms', 'units', 'stats',
            'roomStats', 'period', 'activeTab'
        ));
    }

    public function export(Request $request)
    {
        $query = Booking::with(['user', 'room'])
            ->orderBy('booking_date', 'desc')
            ->orderBy('start_time', 'desc');

        if ($request->filled('date_from')) {
            $query->whereDate('booking_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('booking_date', '<=', $request->date_to);
        }
        if ($request->filled('room_id')) {
            $query->where('room_id', $request->room_id);
        }
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        if ($request->filled('unit')) {
            $unit = $request->unit;
            $query->whereHas('user', fn ($q) => $q->where('unit', $unit));
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$search}%"));
        }

        $bookings = $query->get();
        $filename = 'rekap-peminjaman-' . now()->format('Ymd-His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control'       => 'no-store',
        ];

        $callback = function () use ($bookings) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel

            fputcsv($handle, ['No', 'Peminjam', 'Unit', 'Email', 'Ruangan', 'Tanggal', 'Jam Mulai', 'Jam Selesai', 'Keperluan', 'Jumlah Peserta', 'Status']);

            foreach ($bookings as $i => $booking) {
                fputcsv($handle, [
                    $i + 1,
                    $booking->user->name,
                    $booking->user->unit ?? '-',
                    $booking->user->email,
                    $booking->room->name,
                    $booking->booking_date->format('d/m/Y'),
                    substr($booking->start_time, 0, 5),
                    substr($booking->end_time, 0, 5),
                    $booking->purpose,
                    $booking->attendees_count,
                    $booking->status->label(),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
