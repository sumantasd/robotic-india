<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FormPreviewController extends Controller
{
    public function submitContact(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'mobile' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:120'],
            'city' => ['nullable', 'string', 'max:100'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
            'consent' => ['accepted'],
        ]);

        return back()->with('contact_success', 'Thank you for your enquiry. Validation succeeded (MySQL persistence and email notifications will be connected in Phase 3/5).');
    }

    public function submitDealer(Request $request): RedirectResponse
    {
        $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'mobile' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:120'],
            'business_name' => ['required', 'string', 'max:160'],
            'business_type' => ['required', 'string', 'max:80'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'pin_code' => ['required', 'string', 'max:12'],
            'message' => ['nullable', 'string', 'max:2000'],
            'consent' => ['accepted'],
        ]);

        return back()->with('dealer_success', 'Thank you for your dealer partnership application. Validation succeeded (Dealer CRM persistence and email notifications will be connected in Phase 3/5).');
    }

    public function submitNewsletter(Request $request): RedirectResponse
    {
        $request->validate([
            'newsletter_email' => ['required', 'email', 'max:120'],
        ]);

        return back()->with('newsletter_success', 'Thank you for subscribing. Validation succeeded (Subscriber persistence will be connected in Phase 3/5).');
    }
}
