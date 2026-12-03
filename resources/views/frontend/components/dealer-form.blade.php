@props(['categories' => []])

<form method="POST" action="{{ route('forms.dealer') }}" class="space-y-4">
    @csrf

    @if (session('dealer_success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
            {{ session('dealer_success') }}
        </div>
    @endif

    @if ($errors->any() && old('_form') === 'dealer')
        <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <input type="hidden" name="_form" value="dealer">
    <div class="hidden" aria-hidden="true">
        <input type="text" name="website" value="" tabindex="-1" autocomplete="off">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="dealer_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Full Name *</label>
            <input id="dealer_name" name="full_name" type="text" value="{{ old('full_name') }}" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-[#111318] focus:border-[#0757A6] focus:outline-none focus:ring-2 focus:ring-[#0757A6]/20" placeholder="Applicant full name">
        </div>
        <div>
            <label for="dealer_mobile" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Mobile Number *</label>
            <input id="dealer_mobile" name="mobile" type="tel" value="{{ old('mobile') }}" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-[#111318] focus:border-[#0757A6] focus:outline-none focus:ring-2 focus:ring-[#0757A6]/20" placeholder="10-digit mobile">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="dealer_email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Email Address *</label>
            <input id="dealer_email" name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-[#111318] focus:border-[#0757A6] focus:outline-none focus:ring-2 focus:ring-[#0757A6]/20" placeholder="business@example.com">
        </div>
        <div>
            <label for="dealer_business_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Business / Firm Name *</label>
            <input id="dealer_business_name" name="business_name" type="text" value="{{ old('business_name') }}" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-[#111318] focus:border-[#0757A6] focus:outline-none focus:ring-2 focus:ring-[#0757A6]/20" placeholder="Your enterprise name">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label for="dealer_type" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Business Type *</label>
            <select id="dealer_type" name="business_type" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-[#111318] focus:border-[#0757A6] focus:outline-none focus:ring-2 focus:ring-[#0757A6]/20">
                <option value="">Select type</option>
                <option value="Retailer" @selected(old('business_type') === 'Retailer')>Retailer</option>
                <option value="Distributor" @selected(old('business_type') === 'Distributor')>Distributor</option>
                <option value="Wholesaler" @selected(old('business_type') === 'Wholesaler')>Wholesaler</option>
                <option value="Modular Kitchen Partner" @selected(old('business_type') === 'Modular Kitchen Partner')>Modular Kitchen Partner</option>
            </select>
        </div>
        <div>
            <label for="dealer_city" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">City *</label>
            <input id="dealer_city" name="city" type="text" value="{{ old('city') }}" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-[#111318] focus:border-[#0757A6] focus:outline-none focus:ring-2 focus:ring-[#0757A6]/20" placeholder="City">
        </div>
        <div>
            <label for="dealer_state" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">State *</label>
            <input id="dealer_state" name="state" type="text" value="{{ old('state') }}" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-[#111318] focus:border-[#0757A6] focus:outline-none focus:ring-2 focus:ring-[#0757A6]/20" placeholder="State">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="dealer_pin" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">PIN Code *</label>
            <input id="dealer_pin" name="pin_code" type="text" value="{{ old('pin_code') }}" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-[#111318] focus:border-[#0757A6] focus:outline-none focus:ring-2 focus:ring-[#0757A6]/20" placeholder="6-digit PIN">
        </div>
        <div>
            <label for="dealer_address" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Business Address</label>
            <input id="dealer_address" name="address" type="text" value="{{ old('address') }}" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-[#111318] focus:border-[#0757A6] focus:outline-none focus:ring-2 focus:ring-[#0757A6]/20" placeholder="Shop / Showroom address">
        </div>
    </div>

    @if (!empty($categories))
        <div>
            <span class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-2">Interested Product Categories</span>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                @foreach ($categories as $cat)
                    <label class="flex items-center gap-2 rounded-lg border border-slate-200 bg-[#F7F8FA] px-3 py-2 text-xs text-[#252B35] cursor-pointer hover:border-[#0757A6]/40">
                        <input type="checkbox" name="interested_categories[]" value="{{ $cat['name'] }}" class="rounded border-slate-300 text-[#062B59]">
                        <span class="truncate">{{ $cat['short_name'] }}</span>
                    </label>
                @endforeach
            </div>
        </div>
    @endif

    <div>
        <label for="dealer_message" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Additional Details</label>
        <textarea id="dealer_message" name="message" rows="3" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-[#111318] focus:border-[#0757A6] focus:outline-none focus:ring-2 focus:ring-[#0757A6]/20" placeholder="Share your current business experience, territory, or monthly volume expectations...">{{ old('message') }}</textarea>
    </div>

    <label class="flex items-start gap-2.5 text-xs text-slate-600 cursor-pointer">
        <input type="checkbox" name="consent" value="1" required class="mt-0.5 rounded border-slate-300 text-[#062B59] focus:ring-[#0757A6]">
        <span>I confirm the above details are accurate and consent to ROBOTIC INDIA contacting me regarding dealership opportunities.</span>
    </label>

    <x-frontend::button type="submit" variant="gold" size="lg" class="w-full sm:w-auto">
        <span>Submit Dealer Application</span>
        <i data-lucide="arrow-right" class="w-4 h-4"></i>
    </x-frontend::button>
</form>
