@component('admin.layouts.app', [
    'title' => 'Testimonials — ROBOTIC INDIA Admin',
    'heading' => 'Customer Testimonials',
    'breadcrumbs' => [['label' => 'Testimonials']],
])
    <div class="flex justify-end">
        <a href="{{ route('admin.testimonials.create') }}" class="rounded-[4px] bg-[#062B59] hover:bg-[#0757A6] text-white px-4 py-2 text-xs font-semibold">+ Add Testimonial</a>
    </div>

    <div class="bg-white rounded-[4px] border border-slate-200 overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[600px]">
            <thead>
                <tr class="bg-[#F7F8FA] border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <th class="px-5 py-3">Customer</th>
                    <th class="px-5 py-3">Testimonial</th>
                    <th class="px-5 py-3">Type</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
                @forelse ($testimonials as $item)
                    <tr>
                        <td class="px-5 py-3.5">
                            <p class="font-bold text-[#111318]">{{ $item->customer_name }}</p>
                            <p class="text-slate-500">{{ $item->location }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-slate-600 max-w-md">{{ \Illuminate\Support\Str::limit($item->content, 110) }}</td>
                        <td class="px-5 py-3.5">
                            <span class="rounded-[2px] px-2 py-0.5 text-[10px] font-bold uppercase {{ $item->is_demonstration ? 'bg-amber-50 text-amber-800' : 'bg-blue-50 text-blue-800' }}">
                                {{ $item->is_demonstration ? 'Demo' : 'Verified' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="rounded-[2px] px-2 py-0.5 text-[10px] font-bold uppercase {{ $item->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $item->is_active ? 'Published' : 'Draft' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-2">
                            <a href="{{ route('admin.testimonials.edit', $item) }}" class="font-semibold text-[#0757A6] hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.testimonials.destroy', $item) }}" class="inline" onsubmit="return confirm('Delete this testimonial?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="font-semibold text-red-600 hover:underline cursor-pointer">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-sm text-slate-500">No testimonials yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $testimonials->links() }}
@endcomponent
