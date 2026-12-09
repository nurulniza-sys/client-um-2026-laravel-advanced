<?php

namespace App\Events;

use App\Models\Booking;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class BookingCancelled implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(public Booking $booking) {}

    /**
     * @return array<int, PrivateChannel>
     */
    public function broadcastOn(): array
    {
        $this->booking->loadMissing('tenant');

        return [
            new PrivateChannel('tenant.'.$this->booking->tenant->uuid),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'uuid' => $this->booking->uuid,
            'facility' => $this->booking->facility->uuid,
            'starts_at' => $this->booking->starts_at,
            'ends_at' => $this->booking->ends_at,
            'status' => $this->booking->status,
        ];
    }
}