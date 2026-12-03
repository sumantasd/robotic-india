<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;

class StoreDealerEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'mobile' => ['required', 'string', 'regex:/^[0-9+\-\s()]{8,20}$/'],
            'email' => ['required', 'email', 'max:120'],
            'business_name' => ['required', 'string', 'min:2', 'max:160'],
            'business_type' => ['required', 'string', 'max:80'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'pin_code' => ['required', 'string', 'max:15'],
            'address' => ['nullable', 'string', 'max:500'],
            'interested_categories' => ['nullable', 'array'],
            'interested_categories.*' => ['string', 'max:120'],
            'message' => ['nullable', 'string', 'max:2000'],
            'consent' => ['accepted'],
            'website' => ['nullable', 'max:0'], // Honeypot spam trap
        ];
    }

    public function messages(): array
    {
        return [
            'mobile.regex' => 'Please enter a valid 8 to 20 digit phone number.',
            'website.max' => 'Spam protection triggered.',
        ];
    }
}
