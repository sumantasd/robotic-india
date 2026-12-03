@component('admin.layouts.app', [
    'title' => 'Categories — ROBOTIC INDIA Admin',
    'heading' => 'Product Categories',
    'breadcrumbs' => [['label' => 'Categories']],
])
    <div class="flex justify-end">
        <a href="{{ route('admin.categories.create') }}" class="rounded-[4px] bg-[#062B59] hover:bg-[#0757A6] text-white px-4 py-2 text-xs font-semibold">+ Add Category</a>
    </div>

    <div class="bg-white rounded-[4px] border border-slate-200 overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[560px]">
            <thead>
                <tr class="bg-[#F7F8FA] border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <th class="px-5 py-3.5">Category</th>
                    <th class="px-5 py-3.5">Slug</th>
                    <th class="px-5 py-3.5">Products</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @foreach ($categories as $category)
                    <tr>
                        <td class="px-5 py-3.5 font-bold text-[#111318]">{{ $category->name }}</td>
                        <td class="px-5 py-3.5 text-xs text-slate-500">{{ $category->slug }}</td>
                        <td class="px-5 py-3.5 text-xs font-semibold">{{ $category->products_count }}</td>
                        <td class="px-5 py-3.5">
                            <span class="rounded-[2px] px-2.5 py-1 text-[11px] font-bold uppercase {{ $category->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $category->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-2">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="text-xs font-semibold text-[#0757A6] hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline" onsubmit="return confirm('Delete this category?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endcomponent
