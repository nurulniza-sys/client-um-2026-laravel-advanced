<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Services\Booking\BookingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Booking::with(['user', 'facility'])->latest('starts_at')->paginate(25)
        );
    }

    public function show(Booking $booking): JsonResponse
    {
        return response()->json($booking->load(['user', 'facility']));
    }

    public function store(StoreBookingRequest $request, BookingService $bookings): JsonResponse
    {
        $booking = $bookings->create($request);

        return response()->json($booking->load('facility'), 201);
    }

    public function cancel(Request $request, Booking $booking): JsonResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        $booking->update(['status' => 'cancelled']);

        return response()->json($booking);
    }
}
