<?php

namespace App\Services\Booking;

use App\Models\Booking;
use App\Models\Facility;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Validation\ValidationException;

class BookingValidationService
{
    public function validate(Facility $facility, CarbonInterface $start, CarbonInterface $end, int $attendees): void
    {
        if (! $facility->isOpenBetween($start, $end)) {
            throw ValidationException::withMessages(['starts_at' => 'The facility is closed at that time.']);
        }

        if ($attendees > $facility->capacity) {
            throw ValidationException::withMessages(['attendees' => "The facility only fits {$facility->capacity} people."]);
        }

        if (Booking::overlapping($facility->id, $start->toDateTimeString(), $end->toDateTimeString())->exists()) {
            throw ValidationException::withMessages(['starts_at' => 'That time slot is already booked.']);
        }
    }

    public function isWithinWorkingHours(
        string $startsAt,
        string $endsAt,
        string $openingTime,
        string $closingTime
    ): bool {
        $start = Carbon::parse($startsAt);
        $end = Carbon::parse($endsAt);

        $opening = $start->copy()->setTimeFromTimeString($openingTime);
        $closing = $start->copy()->setTimeFromTimeString($closingTime);

        return $start->gte($opening)
            && $end->lte($closing);
    }
}