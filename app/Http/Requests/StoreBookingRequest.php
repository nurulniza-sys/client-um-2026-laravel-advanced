<?php

namespace App\Http\Requests;

use App\Models\Facility;
use App\Services\Booking\BookingValidationService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Validator;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'facility' => ['required', 'string', 'exists:facilities,uuid'],
            'starts_at' => ['required', 'date', 'after:now'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'purpose' => ['required', 'string', 'max:255'],
            'attendees' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                try {
                    (new BookingValidationService)->validate(
                        $this->facility(),
                        CarbonImmutable::parse($this->input('starts_at')),
                        CarbonImmutable::parse($this->input('ends_at')),
                        (int) $this->input('attendees'),
                    );
                } catch (ValidationException $e) {
                    foreach ($e->errors() as $key => $messages) {
                        foreach ($messages as $message) {
                            $validator->errors()->add($key, $message);
                        }
                    }
                }
            },
        ];
    }

    public function facility(): Facility
    {
        return Facility::where('uuid', $this->input('facility'))->firstOrFail();
    }
}
