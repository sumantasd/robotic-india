@props(['categories' => [], 'products' => []])

@php
    $footerPhone = ($siteSettings['contact_phone'] ?? null) ?: config('robotic.brand.phone');
    $footerTelHref = 'tel:'.preg_replace('/(?!^\+)[^\d]/', '', $footerPhone);
    $footerPhone2 = ($siteSettings['contact_phone_secondary'] ?? null) ?: config('robotic.brand.phone_secondary');
    $footerTelHref2 = 'tel:'.preg_replace('/(?!^\+)[^\d]/', '', $footerPhone2);
    $footerEmail = ($siteSettings['contact_email'] ?? null) ?: config('robotic.brand.email');
    $facebookUrl = ($siteSettings['social_facebook'] ?? null) ?: config('robotic.brand.social.facebook');
    $instagramUrl = ($siteSettings['social_instagram'] ?? null) ?: config('robotic.brand.social.instagram');
@endphp

<footer class="bg-[#031C3D] text-slate-300 border-t-2 border-[#D6A529]/40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[1.4fr_0.95fr_0.95fr_1.35fr] gap-8 lg:gap-10 items-start">
            {{-- Column 1: Brand Identity --}}
            <div class="space-y-4">
                <x-frontend::brand-logo variant="dark" size="md" />
                <p class="text-sm leading-relaxed text-slate-300 max-w-sm">
                    Thoughtful design meets modern technology. ROBOTIC INDIA brings innovative kitchen chimney solutions designed for modern Indian homes.
                </p>
                <div class="inline-flex items-center gap-2 rounded-[4px] bg-[#062B59] border border-[#D6A529]/40 px-3.5 py-2 text-xs text-[#F1D477]">
                    <i data-lucide="shield-check" class="w-4 h-4 shrink-0 text-[#D6A529]"></i>
                    <span>ISO 9001:2015 Certified ({{ config('robotic.iso.certificate_number') }})</span>
                </div>
                @if ($facebookUrl || $instagramUrl)
                    <div class="flex items-center gap-2.5 pt-1">
                        <span class="text-xs font-semibold text-slate-400">Follow Us:</span>
                        @if ($facebookUrl)
                            <a
                                href="{{ $facebookUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="ROBOTIC INDIA on Facebook"
                                class="inline-flex h-8 w-8 items-center justify-center rounded-[4px] bg-[#062B59] border border-white/10 text-white hover:bg-[#D6A529] hover:text-[#031C3D] transition-colors"
                            >
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/>
                                </svg>
                            </a>
                        @endif
                        @if ($instagramUrl)
                            <a
                                href="{{ $instagramUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="ROBOTIC INDIA on Instagram"
                                class="inline-flex h-8 w-8 items-center justify-center rounded-[4px] bg-[#062B59] border border-white/10 text-white hover:bg-[#D6A529] hover:text-[#031C3D] transition-colors"
                            >
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                </svg>
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Column 2: Kitchen Chimneys --}}
            <div>
                <h3 class="text-xs font-bold uppercase tracking-[0.18em] text-white mb-5 pb-2.5 border-b border-white/15 leading-none">Kitchen Chimneys</h3>
                <ul class="space-y-2.5 text-sm leading-6">
                    <li>
                        <a href="{{ route('products.index') }}" class="text-[#F1D477] font-semibold hover:underline">
                            All Kitchen Chimneys
                        </a>
                    </li>
                    @foreach (collect($products ?: ($navProducts ?? []))->where('category_slug', 'kitchen-chimneys') as $prod)
                        <li>
                            <a href="{{ route('products.show', $prod['slug']) }}" class="hover:text-[#F1D477] transition-colors">
                                {{ $prod['name'] }}
                            </a>
                        </li>
                    @endforeach
                    <li>
                        <a href="{{ route('contact') }}" class="hover:text-[#F1D477] transition-colors">
                            Product Enquiry
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Column 3: Company --}}
            <div>
                <h3 class="text-xs font-bold uppercase tracking-[0.18em] text-white mb-5 pb-2.5 border-b border-white/15 leading-none">Company</h3>
                <ul class="space-y-2.5 text-sm leading-6">
                    <li><a href="{{ route('about') }}" class="hover:text-[#F1D477] transition-colors">About Us</a></li>
                    <li><a href="{{ route('technology') }}" class="hover:text-[#F1D477] transition-colors">Technology</a></li>
                    <li><a href="{{ route('why-robotic') }}" class="hover:text-[#F1D477] transition-colors">Why Robotic</a></li>
                    <li><a href="{{ route('warranty-service') }}" class="hover:text-[#F1D477] transition-colors">Warranty &amp; Service</a></li>
                    <li><a href="{{ route('dealer-enquiry') }}" class="hover:text-[#F1D477] transition-colors">Dealer Enquiry</a></li>
                    <li><a href="{{ route('customer-stories') }}" class="hover:text-[#F1D477] transition-colors">Customer Stories</a></li>
                </ul>
            </div>

            {{-- Column 4: Get In Touch --}}
            <div>
                <h3 class="text-xs font-bold uppercase tracking-[0.18em] text-white mb-5 pb-2.5 border-b border-white/15 leading-none">Get In Touch</h3>
                <ul class="space-y-3.5 text-sm">
                    <li class="flex items-start gap-3">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-[4px] bg-[#062B59] border border-white/10 text-[#D6A529] shrink-0">
                            <i data-lucide="phone" class="w-4 h-4"></i>
                        </span>
                        <div>
                            <span class="block text-[10px] uppercase tracking-wider text-slate-400">Phone</span>
                            <a href="{{ $footerTelHref }}" class="block font-semibold text-white hover:text-[#F1D477] transition-colors">{{ $footerPhone }}</a>
                            @if ($footerPhone2)
                                <a href="{{ $footerTelHref2 }}" class="block font-semibold text-white hover:text-[#F1D477] transition-colors mt-0.5">{{ $footerPhone2 }}</a>
                            @endif
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-[4px] bg-[#062B59] border border-white/10 text-[#D6A529] shrink-0">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </span>
                        <div class="min-w-0">
                            <span class="block text-[10px] uppercase tracking-wider text-slate-400">Email</span>
                            <a href="mailto:{{ $footerEmail }}" class="font-semibold text-white hover:text-[#F1D477] transition-colors break-all">{{ $footerEmail }}</a>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-[4px] bg-[#062B59] border border-white/10 text-[#D6A529] shrink-0">
                            <i data-lucide="map-pin" class="w-4 h-4"></i>
                        </span>
                        <div class="min-w-0">
                            <span class="block text-[10px] uppercase tracking-wider text-slate-400">Address</span>
                            <span class="block text-xs leading-relaxed text-slate-300">{{ config('robotic.brand.address') }}</span>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Bottom Copyright & Developer Credit Bar (Clearance for floating WhatsApp & mobile bottom bar) --}}
    <div class="border-t border-white/10 bg-[#02142D]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-5 pb-24 md:py-6 md:pr-48 lg:pr-52 flex flex-col md:flex-row items-center justify-between gap-3 md:gap-6 text-xs text-slate-400 text-center md:text-left">
            <p class="shrink-0">&copy; 2026 ROBOTIC INDIA. All Rights Reserved.</p>
            <div class="flex flex-wrap items-center justify-center md:justify-end gap-x-5 gap-y-2">
                <a href="{{ route('privacy-policy') }}" class="hover:text-white transition-colors">Privacy Policy</a>
                <a href="{{ route('terms-conditions') }}" class="hover:text-white transition-colors">Terms &amp; Conditions</a>
                <span class="text-slate-300 whitespace-nowrap">
                    Developed By
                    <a href="https://techgoogly.com" target="_blank" rel="noopener noreferrer" class="font-bold text-[#D6A529] hover:text-[#F1D477] transition-colors">Tech Googly</a>
                </span>
            </div>
        </div>
    </div>
</footer>
