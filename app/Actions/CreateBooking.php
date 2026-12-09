<?php

namespace App\Actions;

use App\Data\BookingData;
use App\Events\BookingCreated;
use App\Jobs\PushBookingToCalendar;
use App\Mail\BookingReceived;
use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

/**
 * The one place a booking is made. The website, the API and the CSV import all call it,
 * so a rule added here applies to all three.
 */
class CreateBooking
{
    /**
     * A broken rule throws a ValidationException: Laravel turns it into a form error on the
     * website and a 422 in the API, and the import catches it to skip the row.
     */
    public function handle(User $user, Facility $facility, BookingData $data, string $status = 'pending'): Booking
    {
        if (! $facility->isOpenBetween($data->startsAt, $data->endsAt)) {
            throw ValidationException::withMessages(['starts_at' => 'The facility is closed at that time.']);
        }

        if ($data->attendees > $facility->capacity) {
            throw ValidationException::withMessages(['attendees' => "The facility only fits {$facility->capacity} people."]);
        }

        if (Booking::overlapping($facility->id, $data->startsAt->toDateTimeString(), $data->endsAt->toDateTimeString())->exists()) {
            throw ValidationException::withMessages(['starts_at' => 'That time slot is already booked.']);
        }

        $booking = Booking::create([
            'tenant_id' => $facility->tenant_id,
            'facility_id' => $facility->id,
            'user_id' => $user->id,
            'starts_at' => $data->startsAt,
            'ends_at' => $data->endsAt,
            'purpose' => $data->purpose,
            'attendees' => $data->attendees,
            'status' => $status,
        ]);

        $booking->setRelation('facility', $facility);
        $booking->setRelation('user', $user);

        Mail::to($user)->queue(new BookingReceived($booking));
        PushBookingToCalendar::dispatch($booking);
        BookingCreated::dispatch($booking);

        return $booking;
    }
}