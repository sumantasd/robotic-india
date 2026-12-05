@php
    $phone1 = ($siteSettings['contact_phone'] ?? null) ?: config('robotic.brand.phone');
    $telHref1 = 'tel:'.preg_replace('/(?!^\+)[^\d]/', '', $phone1);
    $phone2 = ($siteSettings['contact_phone_secondary'] ?? null) ?: config('robotic.brand.phone_secondary');
    $telHref2 = 'tel:'.preg_replace('/(?!^\+)[^\d]/', '', $phone2);
    $email = ($siteSettings['contact_email'] ?? null) ?: config('robotic.brand.email');
    $facebookUrl = ($siteSettings['social_facebook'] ?? null) ?: config('robotic.brand.social.facebook');
    $instagramUrl = ($siteSettings['social_instagram'] ?? null) ?: config('robotic.brand.social.instagram');
@endphp

<div class="bg-[#031C3D] text-white border-b border-[#D6A529]/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-1.5 sm:py-0 sm:min-h-9 flex flex-wrap items-center justify-between gap-x-4 gap-y-1 text-[11px] sm:text-xs font-medium">
        {{-- Left: Phone 1, Phone 2 & Email --}}
        <div class="flex flex-wrap items-center gap-x-3 sm:gap-x-5 gap-y-1 min-w-0">
            <a
                href="{{ $telHref1 }}"
                class="inline-flex items-center gap-1.5 text-slate-200 hover:text-[#D6A529] transition-colors whitespace-nowrap"
            >
                <i data-lucide="phone" class="w-3.5 h-3.5 text-[#D6A529] shrink-0"></i>
                <span>{{ $phone1 }}</span>
            </a>

            @if ($phone2)
                <a
                    href="{{ $telHref2 }}"
                    class="inline-flex items-center gap-1.5 text-slate-200 hover:text-[#D6A529] transition-colors whitespace-nowrap"
                >
                    <i data-lucide="phone" class="w-3.5 h-3.5 text-[#D6A529] shrink-0"></i>
                    <span>{{ $phone2 }}</span>
                </a>
            @endif

            <a
                href="mailto:{{ $email }}"
                class="inline-flex items-center gap-1.5 text-slate-200 hover:text-[#D6A529] transition-colors min-w-0 truncate"
            >
                <i data-lucide="mail" class="w-3.5 h-3.5 text-[#D6A529] shrink-0"></i>
                <span class="truncate">{{ $email }}</span>
            </a>
        </div>

        {{-- Right: Social Media Links --}}
        <div class="flex items-center gap-2 shrink-0 ml-auto">
            <span class="hidden md:inline text-[11px] text-slate-300 font-medium">Follow Us:</span>

            @if ($facebookUrl)
                <a
                    href="{{ $facebookUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="Follow ROBOTIC INDIA on Facebook"
                    class="inline-flex h-6 w-6 items-center justify-center rounded-[3px] bg-white/10 text-white hover:bg-[#D6A529] hover:text-[#031C3D] transition-colors"
                >
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/>
                    </svg>
                </a>
            @endif

            @if ($instagramUrl)
                <a
                    href="{{ $instagramUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="Follow ROBOTIC INDIA on Instagram"
                    class="inline-flex h-6 w-6 items-center justify-center rounded-[3px] bg-white/10 text-white hover:bg-[#D6A529] hover:text-[#031C3D] transition-colors"
                >
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                </a>
            @endif
        </div>
    </div>
</div>
