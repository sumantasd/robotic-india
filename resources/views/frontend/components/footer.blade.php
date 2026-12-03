@props(['categories' => [], 'products' => []])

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
                    @foreach (($products ?: ($navProducts ?? [])) as $prod)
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
                            <a href="tel:{{ preg_replace('/\s+/', '', config('robotic.brand.phone')) }}" class="font-semibold text-white hover:text-[#F1D477] transition-colors">{{ config('robotic.brand.phone') }}</a>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-[4px] bg-[#062B59] border border-white/10 text-[#D6A529] shrink-0">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </span>
                        <div class="min-w-0">
                            <span class="block text-[10px] uppercase tracking-wider text-slate-400">Email</span>
                            <a href="mailto:{{ config('robotic.brand.email') }}" class="font-semibold text-white hover:text-[#F1D477] transition-colors break-all">{{ config('robotic.brand.email') }}</a>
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
