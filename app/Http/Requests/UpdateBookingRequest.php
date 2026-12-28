<?php

namespace App\Http\Requests;

use App\Enums\BookingStatus;
use App\Models\Booking;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $time = $this->input('preferred_time');

        if (is_string($time) && strlen($time) >= 5) {
            $time = substr(trim($time), 0, 5);
        }

        $this->merge([
            'customer_name' => is_string($this->input('customer_name')) ? trim($this->input('customer_name')) : $this->input('customer_name'),
            'customer_email' => is_string($this->input('customer_email')) ? trim($this->input('customer_email')) : $this->input('customer_email'),
            'customer_phone' => is_string($this->input('customer_phone')) ? trim($this->input('customer_phone')) : $this->input('customer_phone'),
            'preferred_time' => $time,
            'address' => is_string($this->input('address')) ? trim($this->input('address')) : $this->input('address'),
            'city' => is_string($this->input('city')) ? trim($this->input('city')) : $this->input('city'),
            'postal_code' => is_string($this->input('postal_code')) ? trim($this->input('postal_code')) : $this->input('postal_code'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Booking|null $booking */
        $booking = $this->route('booking');
        $dateRules = ['required', 'date'];

        // Allow keeping an existing past date when updating status/notes,
        // but prevent rescheduling a booking into a new past date.
        $submittedDate = $this->input('preferred_date');
        $existingDate = $booking?->preferred_date?->format('Y-m-d');

        if ($submittedDate !== $existingDate) {
            $dateRules[] = 'after_or_equal:today';
        }

        return [
            'customer_name' => ['required', 'string', 'min:2', 'max:120'],
            'customer_email' => ['required', 'email', 'max:160'],
            'customer_phone' => ['required', 'string', 'min:7', 'max:30', 'regex:/^[0-9+\-\s().]+$/'],
            'service_id' => [
                'required',
                'integer',
                Rule::exists('services', 'id')->where('is_active', true),
            ],
            'preferred_date' => $dateRules,
            'preferred_time' => ['required', 'date_format:H:i'],
            'address' => ['required', 'string', 'min:5', 'max:255'],
            'city' => ['nullable', 'string', 'max:120'],
            'postal_code' => ['nullable', 'string', 'max:20', 'regex:/^[A-Za-z0-9\-\s]+$/'],
            'status' => ['required', Rule::enum(BookingStatus::class)],
            'estimated_price' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_name.required' => 'Please enter the customer\'s full name.',
            'customer_name.min' => 'Customer name must be at least 2 characters.',
            'customer_email.required' => 'Please provide an email address for booking updates.',
            'customer_email.email' => 'Please enter a valid email address.',
            'customer_phone.required' => 'Please enter a contact phone number.',
            'customer_phone.min' => 'Phone number must be at least 7 characters.',
            'customer_phone.regex' => 'Phone number may only contain digits, spaces, +, -, and parentheses.',
            'service_id.required' => 'Please select a service for this booking.',
            'service_id.exists' => 'The selected service is invalid or no longer active.',
            'preferred_date.required' => 'Please choose a preferred service date.',
            'preferred_date.after_or_equal' => 'Rescheduled date cannot be in the past.',
            'preferred_time.required' => 'Please choose a preferred start time.',
            'preferred_time.date_format' => 'Please enter a valid time in HH:MM format.',
            'address.required' => 'Please enter the service address or location.',
            'address.min' => 'Please provide a more complete street address.',
            'postal_code.regex' => 'Postal code may only contain letters, numbers, spaces, and hyphens.',
            'status.required' => 'Please choose a booking status.',
            'status.Illuminate\Validation\Rules\Enum' => 'Please select a valid booking status.',
            'estimated_price.numeric' => 'Estimated price must be a valid amount.',
            'estimated_price.min' => 'Estimated price cannot be negative.',
        ];
    }
}
