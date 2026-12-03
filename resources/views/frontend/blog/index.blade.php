<x-frontend::layout
    title="Journal &amp; Buying Guides — ROBOTIC INDIA"
    description="Explore kitchen appliance guides, maintenance tips, and quality insights from ROBOTIC INDIA."
>
    <section class="bg-[#031C3D] text-white py-14 sm:py-18">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-frontend::breadcrumb :items="[['label' => 'Journal']]" />
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">ROBOTIC INDIA Journal</h1>
            <p class="text-sm sm:text-base text-slate-300 max-w-2xl">
                Guides and insights for modern Indian kitchens. (Articles below are demonstration content for Phase 2 and will be CMS-managed in Phase 6.)
            </p>
        </div>
    </section>

    <section class="py-14 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('blog.index') }}" class="rounded-full px-4 py-2 text-xs font-semibold border {{ !$selectedCategory ? 'bg-[#062B59] text-white border-[#062B59]' : 'bg-white text-slate-700 border-slate-200 hover:border-[#062B59]' }}">
                    All Articles
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('blog.index', ['category' => $cat]) }}" class="rounded-full px-4 py-2 text-xs font-semibold border {{ $selectedCategory === $cat ? 'bg-[#062B59] text-white border-[#062B59]' : 'bg-white text-slate-700 border-slate-200 hover:border-[#062B59]' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($blogs as $post)
                    <article class="group bg-white rounded-[4px] border border-[#E2E6EE] overflow-hidden shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col">
                        <a href="{{ route('blog.show', $post['slug']) }}" class="relative aspect-[16/10] bg-[#031C3D] overflow-hidden block">
                            <img
                                src="{{ asset($post['image']) }}"
                                alt="{{ $post['image_alt'] ?? $post['title'] }}"
                                loading="lazy"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                            >
                            <span class="absolute top-3 left-3 rounded-[2px] bg-white/95 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-[#062B59]">
                                {{ $post['category'] }}
                            </span>
                        </a>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-[#D6A529]">{{ $post['published_at'] }}</p>
                                <h2 class="font-display mt-2 text-lg font-bold text-[#111318]">
                                    <a href="{{ route('blog.show', $post['slug']) }}" class="hover:text-[#0757A6]">{{ $post['title'] }}</a>
                                </h2>
                                <p class="mt-2 text-sm text-slate-600">{{ $post['excerpt'] }}</p>
                            </div>
                            <a href="{{ route('blog.show', $post['slug']) }}" class="mt-5 inline-flex items-center gap-1.5 text-xs font-bold text-[#062B59] hover:text-[#0757A6]">
                                <span>Read Article</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-frontend::layout>
