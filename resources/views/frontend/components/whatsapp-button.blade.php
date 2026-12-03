@php
    // Configurable in Phase 5 Admin WhatsApp Settings; uses verified phone structure without assuming WhatsApp status until Admin enables.
    $rawPhone = preg_replace('/\D+/', '', config('robotic.brand.phone'));
    $waNumber = strlen($rawPhone) === 10 ? '91'.$rawPhone : $rawPhone;
    $waMessage = urlencode('Hello ROBOTIC INDIA, I would like to enquire about your home appliances.');
@endphp

<a
    href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}"
    target="_blank"
    rel="noopener noreferrer"
    aria-label="Enquire via WhatsApp"
    title="Enquire via WhatsApp (Configurable in Admin Settings)"
    class="fixed bottom-20 md:bottom-5 right-4 md:right-5 z-40 inline-flex items-center gap-2 rounded-full bg-[#062B59] hover:bg-[#0757A6] text-white border border-[#D6A529]/60 px-3.5 md:px-4 py-3 shadow-xl transition-all duration-200 hover:scale-105"
>
    <x-frontend::whatsapp-icon class="w-5 h-5" />
    <span class="hidden sm:inline text-xs font-semibold">WhatsApp Enquiry</span>
</a>
