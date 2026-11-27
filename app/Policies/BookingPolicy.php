<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        return $user->isAdmin() || $booking->user_id === $user->id;
    }

    public function pay(User $user, Booking $booking): bool
    {
        return $booking->user_id === $user->id
            && in_array($booking->status, ['pending', 'confirmed'], true)
            && !$booking->isPaid();
    }

    public function cancel(User $user, Booking $booking): bool
    {
        if ($user->isAdmin()) {
            return in_array($booking->status, ['pending', 'confirmed'], true);
        }

        return $booking->user_id === $user->id && $booking->canBeCancelledByCustomer();
    }
}
