<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        return $user->id === $booking->user_id || $user->hasAnyRole(['Admin', 'Staf']);
    }

    public function cancel(User $user, Booking $booking): bool
    {
        return $user->id === $booking->user_id;
    }

    public function approve(User $user, Booking $booking): bool
    {
        return $user->hasAnyRole(['Admin', 'Staf']);
    }

    public function reject(User $user, Booking $booking): bool
    {
        return $user->hasAnyRole(['Admin', 'Staf']);
    }
}
