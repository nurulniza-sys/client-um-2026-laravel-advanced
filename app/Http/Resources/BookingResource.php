<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Booking */
class BookingResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'starts_at' => $this->starts_at,
            'ends_at' => $this->ends_at,
            'purpose' => $this->purpose,
            'attendees' => $this->attendees,
            'status' => $this->status,
            'facility' => [
                'uuid' => $this->facility->uuid,
                'name' => $this->facility->name,
                'type' => $this->facility->type,
                'capacity' => $this->facility->capacity,
            ],
        ];
    }
}