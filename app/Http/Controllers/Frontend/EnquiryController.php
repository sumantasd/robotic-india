<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StoreDealerEnquiryRequest;
use App\Http\Requests\Frontend\StoreEnquiryRequest;
use App\Http\Requests\Frontend\StoreNewsletterRequest;
use App\Mail\AdminEnquiryNotificationMail;
use App\Mail\CustomerEnquiryAcknowledgementMail;
use App\Models\Enquiry;
use App\Models\NewsletterSubscriber;
use App\Models\WebsiteSetting;
use App\Services\EnquiryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class EnquiryController extends Controller
{
    public function __construct(private readonly EnquiryService $enquiryService) {}

    public function submitContact(StoreEnquiryRequest $request): RedirectResponse
    {
        try {
            $validated = $request->validated();
            $enquiryType = $validated['enquiry_type']
                ?? (! empty($validated['product_id']) ? Enquiry::TYPE_INDIVIDUAL_PRODUCT : Enquiry::TYPE_CONTACT);

            $result = $this->enquiryService->store([
                'enquiry_type' => $enquiryType,
                'product_id' => $validated['product_id'] ?? null,
                'product_reference' => $validated['product_reference'] ?? null,
                'customer_name' => $validated['name'],
                'phone' => $validated['mobile'],
                'email' => $validated['email'] ?? null,
                'city' => $validated['city'] ?? null,
                'state' => $validated['state'] ?? null,
                'subject' => $validated['subject'],
                'message' => $validated['message'],
            ], $request);

            if (! $result['duplicate']) {
                $this->dispatchEnquiryEmails($result['enquiry']);
            }

            $msg = $result['duplicate']
                ? 'We have already received your recent enquiry (Ref: '.$result['enquiry']->enquiry_code.'). Our team will reach out shortly.'
                : 'Thank you for your enquiry! Your reference ID is '.$result['enquiry']->enquiry_code.'.';

            return back()->with('contact_success', $msg);
        } catch (Throwable $e) {
            Log::error('Contact/Product enquiry submission failed', ['error' => $e->getMessage()]);

            return back()
                ->withInput()
                ->withErrors(['contact_error' => 'Unable to submit your enquiry right now. Please try again or call us directly.']);
        }
    }

    public function submitDealer(StoreDealerEnquiryRequest $request): RedirectResponse
    {
        try {
            $validated = $request->validated();

            $result = $this->enquiryService->store([
                'enquiry_type' => Enquiry::TYPE_DEALER,
                'customer_name' => $validated['full_name'],
                'phone' => $validated['mobile'],
                'email' => $validated['email'],
                'business_name' => $validated['business_name'],
                'business_type' => $validated['business_type'],
                'city' => $validated['city'],
                'state' => $validated['state'],
                'pin_code' => $validated['pin_code'],
                'address' => $validated['address'] ?? null,
                'interested_categories' => $validated['interested_categories'] ?? ['Kitchen Chimneys'],
                'subject' => 'Dealer Partnership Application — '.$validated['business_name'],
                'message' => $validated['message'] ?? null,
            ], $request);

            if (! $result['duplicate']) {
                $this->dispatchEnquiryEmails($result['enquiry']);
            }

            $msg = $result['duplicate']
                ? 'Your dealership application (Ref: '.$result['enquiry']->enquiry_code.') was already received. Our team will contact you.'
                : 'Thank you for applying as a ROBOTIC INDIA dealer! Reference ID: '.$result['enquiry']->enquiry_code.'.';

            return back()->with('dealer_success', $msg);
        } catch (Throwable $e) {
            Log::error('Dealer enquiry submission failed', ['error' => $e->getMessage()]);

            return back()
                ->withInput()
                ->withErrors(['dealer_error' => 'Unable to submit your dealership application right now. Please try again shortly.']);
        }
    }

    public function submitNewsletter(StoreNewsletterRequest $request): RedirectResponse
    {
        try {
            $validated = $request->validated();
            $email = strtolower(trim($validated['newsletter_email']));

            $existing = NewsletterSubscriber::where('email', $email)->first();

            if ($existing) {
                if ($existing->status !== NewsletterSubscriber::STATUS_SUBSCRIBED) {
                    $existing->update([
                        'status' => NewsletterSubscriber::STATUS_SUBSCRIBED,
                        'subscribed_at' => now(),
                    ]);

                    return back()->with('newsletter_success', 'Welcome back! Your email subscription has been reactivated.');
                }

                return back()->with('newsletter_success', 'This email address is already subscribed to ROBOTIC INDIA updates.');
            }

            NewsletterSubscriber::create([
                'name' => $validated['name'] ?? null,
                'email' => $email,
                'status' => NewsletterSubscriber::STATUS_SUBSCRIBED,
                'subscribed_at' => now(),
                'ip_address' => $request->ip(),
                'source_page' => $request->headers->get('referer'),
            ]);

            return back()->with('newsletter_success', 'Thank you for subscribing to ROBOTIC INDIA updates!');
        } catch (Throwable $e) {
            Log::error('Newsletter subscription failed', ['error' => $e->getMessage()]);

            return back()
                ->withInput()
                ->withErrors(['newsletter_error' => 'Unable to process your subscription right now. Please try again.']);
        }
    }

    private function dispatchEnquiryEmails(Enquiry $enquiry): void
    {
        try {
            $notifyAdmin = WebsiteSetting::getValue('email_notify_admin_enabled', '1') === '1';
            $adminEmail = WebsiteSetting::getValue('email_admin_notification') ?: config('robotic.brand.email');

            if ($notifyAdmin && $adminEmail) {
                Mail::to($adminEmail)->queue(new AdminEnquiryNotificationMail($enquiry));
            }

            $ackCustomer = WebsiteSetting::getValue('email_ack_customer_enabled', '1') === '1';
            if ($ackCustomer && $enquiry->email) {
                Mail::to($enquiry->email)->queue(new CustomerEnquiryAcknowledgementMail($enquiry));
            }
        } catch (Throwable $e) {
            Log::error('Enquiry email dispatch failed', [
                'enquiry_code' => $enquiry->enquiry_code,
                'message' => $e->getMessage(),
            ]);
        }
    }
}
