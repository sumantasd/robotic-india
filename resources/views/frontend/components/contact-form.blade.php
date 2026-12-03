@props([
    'productInterest' => null,
    'productId' => null,
    'enquiryType' => null,
])

<form method="POST" action="{{ route('forms.contact') }}" class="space-y-4">
    @csrf

    @if (session('contact_success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
            {{ session('contact_success') }}
        </div>
    @endif

    @if ($errors->any() && old('_form') === 'contact')
        <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <input type="hidden" name="_form" value="contact">
    @if ($productId)
        <input type="hidden" name="product_id" value="{{ $productId }}">
    @endif
    @if ($productInterest)
        <input type="hidden" name="product_reference" value="{{ $productInterest }}">
    @endif
    @if ($enquiryType)
        <input type="hidden" name="enquiry_type" value="{{ $enquiryType }}">
    @endif
    <div class="hidden" aria-hidden="true">
        <input type="text" name="website" value="" tabindex="-1" autocomplete="off">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="contact_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Full Name *</label>
            <input id="contact_name" name="name" type="text" value="{{ old('name') }}" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-[#111318] focus:border-[#0757A6] focus:outline-none focus:ring-2 focus:ring-[#0757A6]/20" placeholder="Your name">
        </div>
        <div>
            <label for="contact_mobile" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Mobile Number *</label>
            <input id="contact_mobile" name="mobile" type="tel" value="{{ old('mobile') }}" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-[#111318] focus:border-[#0757A6] focus:outline-none focus:ring-2 focus:ring-[#0757A6]/20" placeholder="10-digit mobile number">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="contact_email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Email Address</label>
            <input id="contact_email" name="email" type="email" value="{{ old('email') }}" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-[#111318] focus:border-[#0757A6] focus:outline-none focus:ring-2 focus:ring-[#0757A6]/20" placeholder="you@example.com">
        </div>
        <div>
            <label for="contact_city" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">City</label>
            <input id="contact_city" name="city" type="text" value="{{ old('city') }}" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-[#111318] focus:border-[#0757A6] focus:outline-none focus:ring-2 focus:ring-[#0757A6]/20" placeholder="Your city">
        </div>
    </div>

    <div>
        <label for="contact_subject" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Subject / Product Interest *</label>
        <input id="contact_subject" name="subject" type="text" value="{{ old('subject', $productInterest ? 'Enquiry regarding '.$productInterest : request('product')) }}" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-[#111318] focus:border-[#0757A6] focus:outline-none focus:ring-2 focus:ring-[#0757A6]/20" placeholder="Product enquiry, service, or general question">
    </div>

    <div>
        <label for="contact_message" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Message *</label>
        <textarea id="contact_message" name="message" rows="4" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-[#111318] focus:border-[#0757A6] focus:outline-none focus:ring-2 focus:ring-[#0757A6]/20" placeholder="Tell us how we can help you...">{{ old('message') }}</textarea>
    </div>

    <label class="flex items-start gap-2.5 text-xs text-slate-600 cursor-pointer">
        <input type="checkbox" name="consent" value="1" required class="mt-0.5 rounded border-slate-300 text-[#062B59] focus:ring-[#0757A6]">
        <span>I consent to ROBOTIC INDIA contacting me regarding this enquiry in accordance with the <a href="{{ route('privacy-policy') }}" class="text-[#0757A6] underline">Privacy Policy</a>.</span>
    </label>

    <x-frontend::button type="submit" variant="primary" class="w-full sm:w-auto">
        <span>Send Enquiry</span>
        <i data-lucide="send" class="w-4 h-4"></i>
    </x-frontend::button>
</form>
