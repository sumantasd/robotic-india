<?php

namespace App\Http\Requests\Frontend;

use App\Models\Enquiry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'mobile' => ['required', 'string', 'regex:/^[0-9+\-\s()]{8,20}$/'],
            'email' => ['nullable', 'email', 'max:120'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'product_reference' => ['nullable', 'string', 'max:150'],
            'enquiry_type' => ['nullable', 'string', Rule::in([
                Enquiry::TYPE_CONTACT,
                Enquiry::TYPE_GENERAL_PRODUCT,
                Enquiry::TYPE_INDIVIDUAL_PRODUCT,
            ])],
            'subject' => ['required', 'string', 'min:2', 'max:180'],
            'message' => ['required', 'string', 'min:5', 'max:2000'],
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
