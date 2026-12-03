@component('admin.layouts.app', [
    'title' => 'Enquiry CRM — ROBOTIC INDIA Admin',
    'heading' => 'Enquiry CRM',
    'breadcrumbs' => [['label' => 'Enquiry CRM']],
])
    <div class="bg-white rounded-[4px] border border-slate-200 p-4 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" class="flex flex-wrap items-center gap-2.5 flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search code, name, phone, email..." class="w-full sm:w-56 rounded-[4px] border border-slate-300 px-3 py-2 text-xs">
                <select name="type" class="rounded-[4px] border border-slate-300 px-3 py-2 text-xs">
                    <option value="">All Types</option>
                    @foreach (\App\Models\Enquiry::TYPES as $key => $label)
                        <option value="{{ $key }}" @selected(request('type') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <select name="status" class="rounded-[4px] border border-slate-300 px-3 py-2 text-xs">
                    <option value="">All Statuses</option>
                    @foreach (\App\Models\Enquiry::STATUSES as $key => $label)
                        <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <select name="product_id" class="rounded-[4px] border border-slate-300 px-3 py-2 text-xs">
                    <option value="">All Products</option>
                    @foreach ($products as $prod)
                        <option value="{{ $prod->id }}" @selected(request('product_id') == $prod->id)>{{ $prod->name }}</option>
                    @endforeach
                </select>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="rounded-[4px] border border-slate-300 px-2.5 py-2 text-xs" title="From Date">
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="rounded-[4px] border border-slate-300 px-2.5 py-2 text-xs" title="To Date">
                <button type="submit" class="rounded-[4px] bg-[#062B59] text-white px-4 py-2 text-xs font-semibold cursor-pointer">Filter</button>
                <a href="{{ route('admin.enquiries.index') }}" class="text-xs text-slate-500 hover:underline px-2">Reset</a>
            </form>
            <a href="{{ route('admin.enquiries.export', request()->query()) }}" class="rounded-[4px] bg-[#D6A529] hover:bg-[#F1D477] text-[#031C3D] px-4 py-2 text-xs font-bold shrink-0">Export CSV</a>
        </div>
    </div>

    <div class="bg-white rounded-[4px] border border-slate-200 overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[780px]">
            <thead>
                <tr class="bg-[#F7F8FA] border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <th class="px-4 py-3">Code</th>
                    <th class="px-4 py-3">Customer</th>
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3">Product / Subject</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Assigned</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
                @forelse ($enquiries as $enq)
                    <tr class="hover:bg-[#F7F8FA]/60">
                        <td class="px-4 py-3 font-bold text-[#062B59]">{{ $enq->enquiry_code }}</td>
                        <td class="px-4 py-3">
                            <p class="font-bold text-[#111318]">{{ $enq->customer_name }}</p>
                            <p class="text-slate-500">{{ $enq->phone }} @if($enq->email) · {{ $enq->email }} @endif</p>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ \App\Models\Enquiry::TYPES[$enq->enquiry_type] ?? $enq->enquiry_type }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $enq->product?->name ?? $enq->product_reference ?? $enq->subject }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-[2px] bg-slate-100 px-2.5 py-1 text-[10px] font-bold uppercase text-[#062B59]">
                                {{ \App\Models\Enquiry::STATUSES[$enq->status] ?? $enq->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $enq->assignedUser?->name ?? 'Unassigned' }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $enq->created_at?->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.enquiries.show', $enq) }}" class="font-bold text-[#0757A6] hover:underline">Manage →</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-4 py-8 text-center text-sm text-slate-500">No enquiries match your filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $enquiries->links() }}
@endcomponent
