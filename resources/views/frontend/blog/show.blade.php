<x-frontend::layout
    :title="$blog['title'].' — ROBOTIC INDIA Journal'"
    :description="$blog['excerpt']"
>
    <section class="bg-[#F7F8FA] border-b border-slate-200 py-5">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-frontend::breadcrumb :items="[['label' => 'Journal', 'url' => route('blog.index')], ['label' => $blog['title']]]" />
        </div>
    </section>

    <article class="py-12 sm:py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-wrap items-center gap-3 text-xs">
                <span class="rounded-full bg-[#062B59] text-white px-3 py-1 font-semibold">{{ $blog['category'] }}</span>
                <span class="text-slate-500">{{ $blog['published_at'] }}</span>
                <span class="text-slate-500">By {{ $blog['author'] }}</span>
            </div>

            <h1 class="font-display text-2xl sm:text-4xl font-bold text-[#111318] tracking-tight">{{ $blog['title'] }}</h1>

            @if (!empty($blog['image']))
                <div class="aspect-[16/10] rounded-[4px] overflow-hidden border border-[#E2E6EE]">
                    <img
                        src="{{ asset($blog['image']) }}"
                        alt="{{ $blog['image_alt'] ?? $blog['title'] }}"
                        class="w-full h-full object-cover"
                    >
                </div>
            @endif

            <div class="space-y-4 text-base leading-relaxed text-[#252B35] pt-4 border-t border-slate-200">
                @foreach ($blog['content'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            <div class="pt-8 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4">
                <div class="text-xs text-slate-500">Author: <strong class="text-[#111318]">{{ $blog['author'] }}</strong></div>
                <div class="flex items-center gap-2 text-xs">
                    <span class="text-slate-500">Share:</span>
                    <a href="https://wa.me/?text={{ urlencode($blog['title'].' '.url()->current()) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 font-semibold text-[#062B59] hover:bg-[#F7F8FA]">
                        <x-frontend::whatsapp-icon class="w-3.5 h-3.5" />
                        <span>WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
    </article>

    @if (!empty($related))
        <section class="py-12 bg-[#F7F8FA] border-t border-slate-200">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-xl font-extrabold text-[#111318] mb-6">Related Articles</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @foreach ($related as $item)
                        <a href="{{ route('blog.show', $item['slug']) }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-[#0757A6] transition-colors">
                            <p class="text-xs font-semibold text-[#0757A6]">{{ $item['category'] }}</p>
                            <h3 class="mt-1.5 text-base font-bold text-[#111318]">{{ $item['title'] }}</h3>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-frontend::layout>
