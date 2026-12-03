<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdminTestMail;
use App\Models\ActivityLog;
use App\Models\WebsiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class EmailSettingsController extends Controller
{
    public function index(): View
    {
        $smtpConfig = [
            'mailer' => config('mail.default'),
            'host' => config('mail.mailers.smtp.host'),
            'port' => config('mail.mailers.smtp.port'),
            'username' => config('mail.mailers.smtp.username') ? 'Configured' : 'Not set',
            'password_status' => config('mail.mailers.smtp.password') ? 'Configured (hidden)' : 'Not set',
            'scheme' => config('mail.mailers.smtp.scheme') ?: 'default',
        ];

        $settings = WebsiteSetting::where('group', 'email')->pluck('value', 'key')->all();

        return view('admin.email-settings.index', compact('smtpConfig', 'settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email_admin_notification' => ['required', 'email', 'max:120'],
            'email_from_address' => ['required', 'email', 'max:120'],
            'email_from_name' => ['required', 'string', 'max:120'],
        ]);

        WebsiteSetting::setValue('email_admin_notification', $validated['email_admin_notification']);
        WebsiteSetting::setValue('email_from_address', $validated['email_from_address']);
        WebsiteSetting::setValue('email_from_name', trim(strip_tags($validated['email_from_name'])));
        WebsiteSetting::setValue('email_notify_admin_enabled', $request->boolean('email_notify_admin_enabled') ? '1' : '0');
        WebsiteSetting::setValue('email_ack_customer_enabled', $request->boolean('email_ack_customer_enabled') ? '1' : '0');

        ActivityLog::record('email.settings_updated', 'Updated email notification settings');

        return redirect()->route('admin.email-settings.index')->with('success', 'Email notification settings updated.');
    }

    public function sendTest(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'test_recipient' => ['required', 'email', 'max:120'],
        ]);

        try {
            Mail::to($validated['test_recipient'])->send(new AdminTestMail($request->user()->name));

            ActivityLog::record('email.test_sent', 'Sent SMTP test email to '.$validated['test_recipient']);

            return redirect()->route('admin.email-settings.index')
                ->with('success', 'Test email dispatched successfully to '.$validated['test_recipient'].'.');
        } catch (Throwable $e) {
            Log::error('Admin SMTP test email failed', ['error' => $e->getMessage()]);

            return redirect()->route('admin.email-settings.index')
                ->with('error', 'Failed to send test email. Please verify your .env SMTP configuration and logs.');
        }
    }
}
