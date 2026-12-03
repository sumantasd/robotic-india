@component('admin.layouts.app', [
    'title' => 'Email Settings — ROBOTIC INDIA Admin',
    'heading' => 'Email & SMTP Settings',
    'breadcrumbs' => [['label' => 'Email Settings']],
])
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white rounded-[4px] border border-slate-200 p-6 space-y-4">
                <h2 class="text-sm font-bold uppercase tracking-wider text-[#062B59] pb-2 border-b border-slate-100">Environment SMTP Status</h2>
                <p class="text-xs text-slate-600">SMTP host, port, username, and password are stored securely in <code>.env</code> and never exposed in responses.</p>
                <dl class="divide-y divide-slate-100 text-xs">
                    <div class="py-2 flex justify-between"><dt class="font-semibold text-slate-500">Mailer Driver</dt><dd class="font-bold text-[#111318]">{{ $smtpConfig['mailer'] }}</dd></div>
                    <div class="py-2 flex justify-between"><dt class="font-semibold text-slate-500">SMTP Host</dt><dd class="text-[#111318]">{{ $smtpConfig['host'] }}</dd></div>
                    <div class="py-2 flex justify-between"><dt class="font-semibold text-slate-500">SMTP Port</dt><dd class="text-[#111318]">{{ $smtpConfig['port'] }}</dd></div>
                    <div class="py-2 flex justify-between"><dt class="font-semibold text-slate-500">SMTP Encryption</dt><dd class="text-[#111318]">{{ $smtpConfig['scheme'] }}</dd></div>
                    <div class="py-2 flex justify-between"><dt class="font-semibold text-slate-500">SMTP Username</dt><dd class="text-[#111318]">{{ $smtpConfig['username'] }}</dd></div>
                    <div class="py-2 flex justify-between"><dt class="font-semibold text-slate-500">SMTP Password</dt><dd class="text-[#111318]">{{ $smtpConfig['password_status'] }}</dd></div>
                </dl>
            </div>

            <form method="POST" action="{{ route('admin.email-settings.test') }}" class="bg-white rounded-[4px] border border-slate-200 p-6 space-y-4">
                @csrf
                <h2 class="text-sm font-bold uppercase tracking-wider text-[#062B59]">Send Test Email</h2>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Recipient Email *</label>
                    <input type="email" name="test_recipient" value="{{ $settings['email_admin_notification'] ?? config('robotic.brand.email') }}" required class="w-full rounded-[4px] border border-slate-300 px-3 py-2 text-sm">
                </div>
                <button type="submit" class="rounded-[4px] bg-[#D6A529] hover:bg-[#F1D477] text-[#031C3D] px-5 py-2 text-xs font-bold uppercase tracking-wider cursor-pointer">Send Test Email</button>
            </form>
        </div>

        <form method="POST" action="{{ route('admin.email-settings.update') }}" class="lg:col-span-7 bg-white rounded-[4px] border border-slate-200 p-6 space-y-5">
            @csrf @method('PUT')
            <h2 class="text-sm font-bold uppercase tracking-wider text-[#062B59] pb-2 border-b border-slate-100">Notification Preferences</h2>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Admin Notification Email *</label>
                <input type="email" name="email_admin_notification" value="{{ old('email_admin_notification', $settings['email_admin_notification'] ?? config('robotic.brand.email')) }}" required class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">From Email Address *</label>
                    <input type="email" name="email_from_address" value="{{ old('email_from_address', $settings['email_from_address'] ?? config('mail.from.address')) }}" required class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">From Name *</label>
                    <input type="text" name="email_from_name" value="{{ old('email_from_name', $settings['email_from_name'] ?? 'ROBOTIC INDIA') }}" required class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>

            <div class="space-y-3 pt-2">
                <label class="flex items-center gap-2 text-sm cursor-pointer">
                    <input type="checkbox" name="email_notify_admin_enabled" value="1" @checked(($settings['email_notify_admin_enabled'] ?? '1') === '1') class="rounded border-slate-300 text-[#062B59]">
                    <span>Send admin notification email on new enquiry</span>
                </label>
                <label class="flex items-center gap-2 text-sm cursor-pointer">
                    <input type="checkbox" name="email_ack_customer_enabled" value="1" @checked(($settings['email_ack_customer_enabled'] ?? '1') === '1') class="rounded border-slate-300 text-[#062B59]">
                    <span>Send acknowledgement email to customer (when email is provided)</span>
                </label>
            </div>

            <button type="submit" class="rounded-[4px] bg-[#062B59] hover:bg-[#0757A6] text-white px-6 py-2.5 text-sm font-semibold cursor-pointer">Save Email Preferences</button>
        </form>
    </div>
@endcomponent
