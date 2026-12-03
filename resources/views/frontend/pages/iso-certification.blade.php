@php
    $certPdfExists = file_exists(public_path('documents/iso-9001-2015-qms0261971.pdf'));
    $certImgExists = file_exists(public_path('images/iso/iso-9001-2015-qms0261971.webp')) || file_exists(public_path('images/iso/iso-9001-2015-qms0261971.png'));
@endphp

<x-frontend::layout
    title="ISO 9001:2015 Certification — ROBOTIC INDIA"
    description="ROBOTIC INDIA ISO 9001:2015 Quality Management System Certification (Certificate No. QMS0261971)."
>
    <section class="bg-[#031C3D] text-white py-14 sm:py-18">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-frontend::breadcrumb :items="[['label' => 'ISO Certification']]" />
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight">ISO 9001:2015 Certification</h1>
            <p class="text-sm sm:text-base text-slate-300 max-w-2xl">
                {{ config('robotic.iso.standard') }} — Certificate Number {{ config('robotic.iso.certificate_number') }}.
            </p>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-6 space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-[#F7F8FA] p-6 space-y-4">
                    <h2 class="text-xl font-extrabold text-[#111318]">Certificate Details</h2>
                    <dl class="divide-y divide-slate-200 text-sm">
                        <div class="py-3 flex justify-between gap-4">
                            <dt class="font-semibold text-slate-600">Standard</dt>
                            <dd class="font-bold text-[#111318] text-right">{{ config('robotic.iso.standard') }}</dd>
                        </div>
                        <div class="py-3 flex justify-between gap-4">
                            <dt class="font-semibold text-slate-600">Certificate Number</dt>
                            <dd class="font-bold text-[#062B59]">{{ config('robotic.iso.certificate_number') }}</dd>
                        </div>
                        <div class="py-3 flex justify-between gap-4">
                            <dt class="font-semibold text-slate-600">Initial Registration</dt>
                            <dd class="text-[#111318]">26 September 2026</dd>
                        </div>
                        <div class="py-3 flex justify-between gap-4">
                            <dt class="font-semibold text-slate-600">First Surveillance Audit</dt>
                            <dd class="text-[#111318]">27 September 2027</dd>
                        </div>
                        <div class="py-3 flex justify-between gap-4">
                            <dt class="font-semibold text-slate-600">Second Surveillance Audit</dt>
                            <dd class="text-[#111318]">27 September 2028</dd>
                        </div>
                        <div class="py-3 flex justify-between gap-4">
                            <dt class="font-semibold text-slate-600">Re-certification Due</dt>
                            <dd class="text-[#111318]">27 September 2029</dd>
                        </div>
                        <div class="py-3 flex justify-between gap-4">
                            <dt class="font-semibold text-slate-600">Verification Website</dt>
                            <dd><a href="{{ config('robotic.iso.verification_url') }}" target="_blank" rel="noopener noreferrer" class="text-[#0757A6] font-semibold hover:underline">www.qmscertificate.in</a></dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 space-y-3">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-[#062B59]">Owner-Supplied Business Scope</h3>
                    <p class="text-xs leading-relaxed text-slate-600">
                        {{ config('robotic.brand.business_scope') }}
                    </p>
                </div>

                <div class="rounded-2xl border border-amber-300 bg-amber-50 p-5 space-y-2">
                    <p class="text-xs font-bold uppercase tracking-wider text-amber-900">Verification Note for Owner</p>
                    <p class="text-xs leading-relaxed text-amber-900">
                        The original uploaded ISO certificate contains additional manufacturing activities and wording that differ from the owner-supplied wholesale/trading scope above. Both scopes are kept separately identifiable and flagged for owner verification prior to final publication.
                    </p>
                </div>
            </div>

            <div class="lg:col-span-6 space-y-5">
                <div class="rounded-2xl border border-slate-200 bg-[#F7F8FA] p-6 sm:p-8 text-center space-y-4">
                    <span class="inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-[#062B59]/10 text-[#062B59]">
                        <i data-lucide="file-badge" class="w-8 h-8"></i>
                    </span>
                    <h2 class="text-lg font-bold text-[#111318]">Original Certificate Preview</h2>
                    @if ($certImgExists)
                        <p class="text-xs text-slate-600">Original unedited ISO 9001:2015 certificate preview loaded.</p>
                    @else
                        <p class="text-xs text-slate-600 max-w-md mx-auto">
                            Original certificate PDF/scan has not been uploaded to <code>public/documents/iso-9001-2015-qms0261971.pdf</code> yet. Once uploaded via Admin in Phase 6, the unmodified original certificate preview and download will appear here.
                        </p>
                    @endif

                    @if ($certPdfExists)
                        <x-frontend::button :href="asset('documents/iso-9001-2015-qms0261971.pdf')" target="_blank" variant="primary">
                            <i data-lucide="download" class="w-4 h-4"></i>
                            <span>Download Original Certificate PDF</span>
                        </x-frontend::button>
                    @else
                        <x-frontend::button :href="config('robotic.iso.verification_url')" target="_blank" rel="noopener noreferrer" variant="outline">
                            <i data-lucide="external-link" class="w-4 h-4"></i>
                            <span>Verify on qmscertificate.in</span>
                        </x-frontend::button>
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-frontend::layout>
