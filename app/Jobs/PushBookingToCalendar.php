<?php

namespace App\Jobs;

use App\Contracts\Calendar;
use App\Models\Booking;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class PushBookingToCalendar implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public Booking $booking) {}

    public function handle(Calendar $calendar): void
    {
        $this->booking->loadMissing('facility');

        $calendar->push($this->booking);
    }

    /** @return array<int, int> */
    public function backoff(): array
    {
        return [3600];
    }
}