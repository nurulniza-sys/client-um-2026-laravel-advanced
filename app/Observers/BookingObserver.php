<?php

namespace App\Observers;

use App\Mail\BookingReceived;
use App\Models\Booking;
use Illuminate\Support\Facades\Mail;

class BookingObserver
{
    public function created(Booking $booking): void
    {
        $booking->loadMissing(['user', 'facility']);

        Mail::to($booking->user)->send(new BookingReceived($booking));
    }
}
