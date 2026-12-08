<?php

namespace App\Services\Booking;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Facility;
use App\Services\CampusCalendar;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class BookingService
{
    public function __construct(private readonly CampusCalendar $calendar) {}

    public function create(Request $request): Booking
    {
        $facility = $this->facility($request);
        $startsAt = CarbonImmutable::parse($request->input('starts_at'));
        $endsAt = CarbonImmutable::parse($request->input('ends_at'));

        (new BookingValidationService)->validate($facility, $startsAt, $endsAt, (int) $request->input('attendees'));

        $booking = Booking::create([
            'tenant_id' => $facility->tenant_id,
            'facility_id' => $facility->id,
            'user_id' => $request->user()->id,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'purpose' => $request->string('purpose')->toString(),
            'attendees' => $request->integer('attendees'),
            'status' => 'pending',
        ]);

        $booking->setRelation('facility', $facility);
        $booking->setRelation('user', $request->user());

        $this->calendar->push($booking);

        return $booking;
    }

    private function facility(Request $request): Facility
    {
        if ($request instanceof StoreBookingRequest) {
            return $request->facility();
        }

        return Facility::where('uuid', $request->input('facility'))->firstOrFail();
    }
}