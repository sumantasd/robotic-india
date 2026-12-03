@component('admin.layouts.app', [
    'title' => 'Products — ROBOTIC INDIA Admin',
    'heading' => 'Kitchen Chimneys Management',
    'breadcrumbs' => [['label' => 'Products']],
])
    <div class="bg-white rounded-[4px] border border-slate-200 p-4 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap items-center gap-2.5 flex-1">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, model, or slug..." class="w-full sm:w-64 rounded-[4px] border border-slate-300 px-3 py-2 text-xs">
            <select name="status" class="rounded-[4px] border border-slate-300 px-3 py-2 text-xs">
                <option value="">All Statuses</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
            <button type="submit" class="rounded-[4px] bg-slate-100 hover:bg-slate-200 px-3.5 py-2 text-xs font-semibold text-[#111318] cursor-pointer">Filter</button>
        </form>
        <a href="{{ route('admin.products.create') }}" class="rounded-[4px] bg-[#062B59] hover:bg-[#0757A6] text-white px-4 py-2 text-xs font-semibold text-center shrink-0">+ Add Product</a>
    </div>

    <div class="bg-white rounded-[4px] border border-slate-200 overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[680px]">
            <thead>
                <tr class="bg-[#F7F8FA] border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <th class="px-5 py-3.5">Product</th>
                    <th class="px-5 py-3.5">Model</th>
                    <th class="px-5 py-3.5">Category</th>
                    <th class="px-5 py-3.5">Order</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse ($products as $product)
                    <tr class="hover:bg-[#F7F8FA]/60">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                @if ($product->main_image)
                                    <img src="{{ asset($product->main_image) }}" alt="{{ $product->name }}" class="h-10 w-10 rounded-[4px] object-cover border border-slate-200">
                                @endif
                                <div>
                                    <p class="font-bold text-[#111318]">{{ $product->name }}</p>
                                    <p class="text-xs text-slate-400">/{{ $product->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-xs font-semibold text-[#062B59]">{{ $product->model_number ?: 'Pending Verification' }}</td>
                        <td class="px-5 py-3.5 text-xs text-slate-600">{{ $product->category?->name }}</td>
                        <td class="px-5 py-3.5 text-xs text-slate-600">{{ $product->display_order }}</td>
                        <td class="px-5 py-3.5">
                            <span class="rounded-[2px] px-2.5 py-1 text-[11px] font-bold uppercase {{ $product->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $product->is_active ? 'Active' : 'Inactive' }}
                            </span>
                            @if ($product->is_featured)
                                <span class="ml-1 rounded-[2px] bg-[#F1D477]/30 px-2 py-1 text-[10px] font-bold uppercase text-[#062B59]">Featured</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.products.show', $product) }}" class="text-xs font-semibold text-slate-600 hover:text-[#062B59]">View</a>
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-xs font-semibold text-[#0757A6] hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline" onsubmit="return confirm('Delete this product?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-sm text-slate-500">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $products->links() }}
@endcomponent
