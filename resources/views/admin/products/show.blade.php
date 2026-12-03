@component('admin.layouts.app', [
    'title' => $product->name.' — ROBOTIC INDIA Admin',
    'heading' => $product->name,
    'breadcrumbs' => [['label' => 'Products', 'url' => route('admin.products.index')], ['label' => $product->name]],
])
    <div class="bg-white rounded-[4px] border border-slate-200 p-6 space-y-6 max-w-4xl">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#D6A529]">Model: {{ $product->model_number ?: 'Pending Verification' }}</p>
                <h2 class="text-xl font-bold text-[#111318]">{{ $product->name }}</h2>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.products.edit', $product) }}" class="rounded-[4px] bg-[#062B59] text-white px-4 py-2 text-xs font-semibold">Edit Product</a>
                <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="rounded-[4px] border border-slate-300 px-4 py-2 text-xs font-semibold text-[#062B59]">View Public Page</a>
            </div>
        </div>

        @if ($product->main_image)
            <img src="{{ asset($product->main_image) }}" alt="{{ $product->name }}" class="w-full max-w-sm rounded-[4px] border border-slate-200">
        @endif

        <p class="text-sm text-slate-700">{{ $product->full_description ?: $product->short_description }}</p>

        @if ($product->features->count())
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Features</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach ($product->features as $feat)
                        <span class="rounded-[2px] bg-[#F7F8FA] border border-slate-200 px-3 py-1 text-xs font-semibold text-[#062B59]">{{ $feat->name }}</span>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($product->specifications->count())
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Specifications</h3>
                <dl class="divide-y divide-slate-100 border border-slate-200 rounded-[4px]">
                    @foreach ($product->specifications as $spec)
                        <div class="grid grid-cols-3 px-4 py-2.5 text-xs">
                            <dt class="font-semibold text-slate-600">{{ $spec->spec_key }}</dt>
                            <dd class="col-span-2 text-[#111318]">{{ $spec->spec_value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        @endif
    </div>
@endcomponent
