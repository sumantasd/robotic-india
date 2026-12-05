@php
    $rawPhone = preg_replace('/\D+/', '', config('robotic.brand.phone'));
    $waNumber = strlen($rawPhone) === 10 ? '91'.$rawPhone : $rawPhone;
    $waText = urlencode('Hello ROBOTIC INDIA, I would like to enquire about the '.$product['name'].' Kitchen Chimney (Model: '.$product['model'].').');
@endphp

<x-frontend::layout
    :title="$product['seo_title'] ?? ($product['name'].' Kitchen Chimney | ROBOTIC INDIA')"
    :description="$product['seo_description'] ?? $product['summary']"
    :canonical="$product['canonical_url'] ?? null"
    :ogImage="$product['og_image'] ?? null"
>
    <section class="bg-[#F7F8FA] border-b border-slate-200 py-5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-frontend::breadcrumb :items="[
                ['label' => 'Kitchen Chimneys', 'url' => route('products.index')],
                ['label' => $product['name']],
            ]" />
        </div>
    </section>

    {{-- Product Hero + Gallery --}}
    <section class="py-12 sm:py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12">
            <div class="lg:col-span-5">
                <x-frontend::product-gallery :product="$product" />
            </div>

            <div class="lg:col-span-7 space-y-6" x-data="{ selectedIdx: 0, variants: @js($product['variants'] ?? []) }">
                <div>
                    <span class="inline-flex items-center rounded-[2px] bg-[#F1D477]/25 border border-[#D6A529]/40 px-3 py-1 text-xs font-bold text-[#062B59]">
                        {{ $product['category_name'] }}
                    </span>
                    <h1 class="font-display mt-3 text-2xl sm:text-4xl font-bold text-[#111318] tracking-tight">{{ $product['name'] }}</h1>
                    <p class="mt-1 text-sm font-semibold text-[#0757A6]">Model: {{ $product['model'] }}</p>
                </div>

                {{-- Interactive Size & 25% OFF Pricing Block --}}
                @if (!empty($product['variants']))
                    <div class="rounded-[4px] bg-[#F7F8FA] border border-[#E2E6EE] p-5 space-y-4">
                        <div class="flex flex-wrap items-baseline gap-3">
                            <span class="font-display text-2xl sm:text-3xl font-extrabold text-[#062B59]" x-text="variants[selectedIdx]?.sale_price_formatted">
                                {{ $product['variants'][0]['sale_price_formatted'] }}
                            </span>
                            <span class="text-base text-slate-400 line-through" x-text="variants[selectedIdx]?.mrp_formatted">
                                {{ $product['variants'][0]['mrp_formatted'] }}
                            </span>
                            <span class="inline-flex items-center rounded-[2px] bg-[#D6A529] text-[#031C3D] px-2.5 py-0.5 text-xs font-extrabold uppercase tracking-wider">
                                <span x-text="(variants[selectedIdx]?.discount_percent ?? 25) + '% OFF'">{{ $product['variants'][0]['discount_percent'] }}% OFF</span>
                            </span>
                        </div>

                        <div class="space-y-2">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-600">
                                Select Size: <span class="text-[#062B59]" x-text="variants[selectedIdx]?.variant_name">{{ $product['variants'][0]['variant_name'] }}</span>
                            </p>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($product['variants'] as $vIdx => $variant)
                                    <button
                                        type="button"
                                        @click="selectedIdx = {{ $vIdx }}"
                                        :class="selectedIdx === {{ $vIdx }} ? 'bg-[#062B59] text-white border-[#062B59]' : 'bg-white text-[#111318] border-slate-300 hover:border-[#0757A6]'"
                                        class="rounded-[4px] border px-4 py-2 text-xs font-bold transition-colors cursor-pointer"
                                    >
                                        {{ $variant['size_label'] }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="pt-2 border-t border-slate-200 overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead>
                                    <tr class="text-slate-500 uppercase tracking-wider">
                                        <th class="py-1.5 pr-3 font-semibold">Size</th>
                                        <th class="py-1.5 pr-3 font-semibold">Variant</th>
                                        <th class="py-1.5 pr-3 font-semibold">MRP</th>
                                        <th class="py-1.5 font-semibold text-[#062B59]">Sale Price (25% OFF)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200">
                                    @foreach ($product['variants'] as $variant)
                                        <tr>
                                            <td class="py-1.5 pr-3 font-semibold text-[#111318]">{{ $variant['size_label'] }}</td>
                                            <td class="py-1.5 pr-3 text-slate-600">{{ $variant['variant_name'] }}</td>
                                            <td class="py-1.5 pr-3 text-slate-400 line-through">{{ $variant['mrp_formatted'] }}</td>
                                            <td class="py-1.5 font-bold text-[#062B59]">{{ $variant['sale_price_formatted'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @elseif (!empty($product['sale_price_formatted']) && !empty($product['mrp_formatted']))
                    <div class="rounded-[4px] bg-[#F7F8FA] border border-[#E2E6EE] p-5 flex flex-wrap items-baseline gap-3">
                        <span class="font-display text-2xl sm:text-3xl font-extrabold text-[#062B59]">{{ $product['sale_price_formatted'] }}</span>
                        <span class="text-base text-slate-400 line-through">{{ $product['mrp_formatted'] }}</span>
                        @if (!empty($product['discount_percent']))
                            <span class="rounded-[2px] bg-[#D6A529] text-[#031C3D] px-2.5 py-0.5 text-xs font-extrabold uppercase tracking-wider">{{ $product['discount_percent'] }}% OFF</span>
                        @endif
                    </div>
                @elseif (!empty($product['mrp_formatted']))
                    <div class="rounded-[4px] bg-[#F7F8FA] border border-[#E2E6EE] p-5 flex flex-wrap items-baseline gap-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500">MRP</span>
                        <span class="font-display text-2xl sm:text-3xl font-extrabold text-[#062B59]">{{ $product['mrp_formatted'] }}</span>
                        <span class="text-xs text-slate-500">(Incl. of all taxes)</span>
                    </div>
                @endif

                {{-- Product Overview --}}
                <div class="space-y-3">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500">Product Overview</h2>
                    <p class="text-sm sm:text-base leading-relaxed text-slate-600">{{ $product['full_description'] ?: $product['summary'] }}</p>
                </div>

                @if (!empty($product['reference_note']))
                    <div class="rounded-[4px] bg-amber-50 border border-amber-200 px-4 py-3 text-xs text-amber-900">
                        {{ $product['reference_note'] }}
                    </div>
                @endif

                {{-- Key Features --}}
                @if (!empty($product['features']))
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Key Features (Verified)</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($product['features'] as $feature)
                                <span class="inline-flex items-center gap-1.5 rounded-[2px] bg-[#F7F8FA] border border-slate-200 px-3 py-1.5 text-xs font-semibold text-[#062B59]">
                                    <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-[#D6A529]"></i>
                                    {{ $feature }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="pt-2 flex flex-wrap gap-3">
                    <x-frontend::button href="#product-enquiry-form" variant="primary">
                        <span>Enquire About This Chimney</span>
                        <i data-lucide="arrow-down" class="w-4 h-4"></i>
                    </x-frontend::button>
                    <x-frontend::button :href="'https://wa.me/'.$waNumber.'?text='.$waText" target="_blank" rel="noopener noreferrer" variant="gold">
                        <x-frontend::whatsapp-icon color="currentColor" class="w-4 h-4" />
                        <span>WhatsApp Enquiry</span>
                    </x-frontend::button>
                    <x-frontend::button :href="route('dealer-enquiry')" variant="outline">
                        <span>Dealer Enquiry</span>
                    </x-frontend::button>
                </div>

                {{-- Product Specifications --}}
                @if (!empty($product['specifications']))
                    <div class="pt-6 border-t border-slate-200 space-y-4">
                        <h2 class="text-sm font-bold uppercase tracking-wider text-[#111318]">Product Specifications</h2>
                        <dl class="divide-y divide-slate-100 rounded-[4px] border border-slate-200 overflow-hidden">
                            @foreach ($product['specifications'] as $specKey => $specVal)
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-1 px-4 py-3 bg-white text-sm">
                                    <dt class="font-semibold text-slate-600">{{ $specKey }}</dt>
                                    <dd class="sm:col-span-2 text-[#111318]">{{ $specVal }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="rounded-[4px] bg-[#F7F8FA] border border-slate-200 p-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#062B59]">Available Sizes</p>
                        <p class="mt-1 text-xs text-slate-600">{{ $product['available_sizes'] }}</p>
                    </div>
                    <div class="rounded-[4px] bg-[#F7F8FA] border border-slate-200 p-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#062B59]">Warranty Information</p>
                        <p class="mt-1 text-xs text-slate-600">{{ $product['warranty'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Design & Kitchen Compatibility + Things to Consider Before Purchase --}}
    <section class="py-14 bg-[#F7F8FA] border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="rounded-[4px] bg-white border border-slate-200 p-6 sm:p-8 space-y-3">
                <h2 class="font-display text-xl font-bold text-[#111318]">Design &amp; Kitchen Compatibility</h2>
                <p class="text-sm leading-relaxed text-slate-600">
                    {{ $product['name'] }} is styled to pair cleanly with contemporary modular kitchens and everyday Indian cooking zones. Before installation, ensure your wall space, overhead cabinetry clearance, electrical point, and ducting path align with the model's mounting requirements.
                </p>
                <p class="text-xs text-slate-500">
                    {{ $product['installation'] }}
                </p>
            </div>

            <div class="rounded-[4px] bg-white border border-slate-200 p-6 sm:p-8 space-y-3">
                <h2 class="font-display text-xl font-bold text-[#111318]">Things to Consider Before Purchase</h2>
                <ul class="space-y-2 text-sm text-slate-600">
                    <li class="flex items-start gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-[#D6A529] shrink-0 mt-0.5"></i><span>Confirm the exact width and mounting clearance above your cooktop.</span></li>
                    <li class="flex items-start gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-[#D6A529] shrink-0 mt-0.5"></i><span>Request verified suction, noise, and dimensional details if marked pending.</span></li>
                    <li class="flex items-start gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-[#D6A529] shrink-0 mt-0.5"></i><span>Ask our team about applicable warranty documentation and service terms.</span></li>
                </ul>
            </div>
        </div>
    </section>

    {{-- Product Enquiry CTA & Form + Contact Information --}}
    <section id="product-enquiry-form" class="py-14 bg-[#EEF1F5] border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-4 space-y-4">
                <div class="bg-white rounded-[4px] border border-slate-200 p-6 space-y-3">
                    <h2 class="font-display text-lg font-bold text-[#111318]">Direct Contact Information</h2>
                    <p class="text-xs text-slate-600 leading-relaxed">Prefer to speak with us directly about {{ $product['name'] }}?</p>
                    <div class="space-y-2 text-sm">
                        <p><strong>Phone:</strong> <a href="tel:{{ preg_replace('/\s+/', '', config('robotic.brand.phone')) }}" class="text-[#0757A6] font-semibold">{{ config('robotic.brand.phone') }}</a></p>
                        <p><strong>Email:</strong> <a href="mailto:{{ config('robotic.brand.email') }}" class="text-[#0757A6] font-semibold">{{ config('robotic.brand.email') }}</a></p>
                        <p class="text-xs text-slate-500 leading-relaxed">{{ config('robotic.brand.address') }}</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-8 bg-white rounded-[4px] border border-slate-200 p-6 sm:p-8">
                <h2 class="font-display text-2xl font-bold text-[#111318] mb-2">Enquire About {{ $product['name'] }}</h2>
                <p class="text-sm text-slate-600 mb-6">Submit your details to receive verified specifications, available sizes, and purchase assistance.</p>
                <x-frontend::contact-form
                    :productInterest="$product['name']"
                    :productId="$product['id'] ?? null"
                    :enquiryType="\App\Models\Enquiry::TYPE_INDIVIDUAL_PRODUCT"
                />
            </div>
        </div>
    </section>

    {{-- Related Kitchen Chimneys --}}
    @if (!empty($relatedProducts))
        <section class="py-16 bg-white border-t border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="font-display text-2xl font-bold text-[#111318] mb-8">Related Kitchen Chimneys</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($relatedProducts as $rel)
                        <x-frontend::product-card :product="$rel" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @push('structured-data')
        @php
            $productSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'Product',
                'name' => $product['name'],
                'model' => $product['model'],
                'category' => $product['category_name'],
                'description' => $product['summary'],
                'image' => asset($product['image_fallback'] ?? $product['image']),
                'brand' => [
                    '@type' => 'Brand',
                    'name' => 'ROBOTIC INDIA',
                ],
            ];
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Kitchen Chimneys', 'item' => route('products.index')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $product['name'], 'item' => route('products.show', $product['slug'])],
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($productSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endpush
</x-frontend::layout>
