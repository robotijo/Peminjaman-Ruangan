<?php

namespace App\Console\Commands;

use App\Enums\BookingStatus;
use App\Models\Booking;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class UpdateBookingStatus extends Command
{
    protected $signature   = 'booking:update-status';
    protected $description = 'Perbarui status booking: approved → ongoing, approved/ongoing → completed';

    public function handle(): int
    {
        $now  = Carbon::now();
        $time = $now->format('H:i:s');
        $date = $now->toDateString();

        // 1. approved + hari ini + jam sekarang dalam rentang → ONGOING
        $toOngoing = Booking::where('status', BookingStatus::APPROVED)
            ->whereDate('booking_date', $date)
            ->where('start_time', '<=', $time)
            ->where('end_time', '>', $time)
            ->get();

        foreach ($toOngoing as $booking) {
            $booking->update(['status' => BookingStatus::ONGOING]);
        }

        // 2a. approved + tanggal sudah lewat (seluruhnya) → COMPLETED
        // 2b. approved + hari ini tapi end_time sudah terlewat → COMPLETED
        // 2c. ongoing  + tanggal sudah lewat atau end_time terlewat → COMPLETED
        $toCompleted = Booking::whereIn('status', [BookingStatus::APPROVED, BookingStatus::ONGOING])
            ->where(function ($q) use ($date, $time) {
                // Tanggal booking sudah lewat
                $q->whereDate('booking_date', '<', $date)
                  // Atau hari ini tapi jam akhir sudah lewat
                  ->orWhere(function ($q2) use ($date, $time) {
                      $q2->whereDate('booking_date', $date)
                         ->where('end_time', '<=', $time);
                  });
            })
            ->get();

        foreach ($toCompleted as $booking) {
            $booking->update(['status' => BookingStatus::COMPLETED]);
        }

        $this->info("[{$now->format('Y-m-d H:i:s')}] Selesai — ongoing: {$toOngoing->count()}, completed: {$toCompleted->count()}");

        return Command::SUCCESS;
    }
}
