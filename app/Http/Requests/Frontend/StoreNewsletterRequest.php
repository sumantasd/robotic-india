<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;

class StoreNewsletterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:120'],
            'newsletter_email' => ['required', 'email', 'max:120'],
            'website' => ['nullable', 'max:0'], // Honeypot spam trap
        ];
    }

    public function messages(): array
    {
        return [
            'website.max' => 'Spam protection triggered.',
        ];
    }
}
