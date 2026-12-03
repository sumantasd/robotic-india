@props(['items' => []])

<nav class="flex items-center gap-2 text-xs sm:text-sm text-slate-500 flex-wrap" aria-label="Breadcrumb">
    <a href="{{ route('home') }}" class="hover:text-[#062B59] transition-colors">Home</a>
    @foreach ($items as $item)
        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400 shrink-0"></i>
        @if (!empty($item['url']))
            <a href="{{ $item['url'] }}" class="hover:text-[#062B59] transition-colors">{{ $item['label'] }}</a>
        @else
            <span class="font-semibold text-[#062B59]">{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
