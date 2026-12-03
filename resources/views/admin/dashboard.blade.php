@component('admin.layouts.app', ['title' => 'Dashboard — ROBOTIC INDIA Admin', 'heading' => 'Dashboard'])
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-7 gap-4">
        @foreach ([
            ['label' => 'Total Products', 'value' => $stats['total_products'], 'accent' => 'text-[#062B59]'],
            ['label' => 'Active Products', 'value' => $stats['active_products'], 'accent' => 'text-emerald-700'],
            ['label' => 'Total Enquiries', 'value' => $stats['total_enquiries'], 'accent' => 'text-[#062B59]'],
            ['label' => 'New Enquiries', 'value' => $stats['new_enquiries'], 'accent' => 'text-[#0757A6]'],
            ['label' => 'In Progress', 'value' => $stats['in_progress_enquiries'], 'accent' => 'text-amber-700'],
            ['label' => 'Converted', 'value' => $stats['converted_enquiries'], 'accent' => 'text-emerald-700'],
            ['label' => 'Subscribers', 'value' => $stats['subscribers'], 'accent' => 'text-[#062B59]'],
        ] as $card)
            <div class="bg-white rounded-[4px] border border-slate-200 p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">{{ $card['label'] }}</p>
                <p class="mt-2 text-2xl font-extrabold {{ $card['accent'] }}">{{ $card['value'] }}</p>
            </div>
        @endforeach
    </div>

    {{-- Quick Actions --}}
    <div class="bg-white rounded-[4px] border border-slate-200 p-5 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-sm font-bold text-[#111318]">Quick Actions</h2>
            <p class="text-xs text-slate-500">Jump directly to common administrative tasks.</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            @if (auth()->user()->hasPermission('products.manage'))
                <a href="{{ route('admin.products.create') }}" class="rounded-[4px] bg-[#062B59] hover:bg-[#0757A6] text-white px-4 py-2 text-xs font-semibold transition-colors">+ Add Chimney</a>
            @endif
            @if (auth()->user()->hasPermission('enquiries.manage') || auth()->user()->hasPermission('dealer_crm.manage'))
                <a href="{{ route('admin.enquiries.index') }}" class="rounded-[4px] bg-[#D6A529] hover:bg-[#F1D477] text-[#031C3D] px-4 py-2 text-xs font-bold transition-colors">View Enquiries</a>
            @endif
            @if (auth()->user()->hasPermission('media.manage'))
                <a href="{{ route('admin.media.index') }}" class="rounded-[4px] border border-slate-300 hover:border-[#062B59] text-[#062B59] px-4 py-2 text-xs font-semibold transition-colors">Media Library</a>
            @endif
            @if (auth()->user()->hasPermission('homepage.manage'))
                <a href="{{ route('admin.cms.index') }}" class="rounded-[4px] border border-slate-300 hover:border-[#062B59] text-[#062B59] px-4 py-2 text-xs font-semibold transition-colors">Edit Homepage CMS</a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Recent Enquiries --}}
        <div class="lg:col-span-7 bg-white rounded-[4px] border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-sm font-bold text-[#111318]">Recent Enquiries</h2>
                @if (auth()->user()->hasPermission('enquiries.manage') || auth()->user()->hasPermission('dealer_crm.manage'))
                    <a href="{{ route('admin.enquiries.index') }}" class="text-xs font-semibold text-[#0757A6] hover:underline">View All →</a>
                @endif
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentEnquiries as $enq)
                    <div class="px-5 py-3.5 flex items-center justify-between gap-4 text-sm">
                        <div class="min-w-0">
                            <p class="font-semibold text-[#111318] truncate">{{ $enq->customer_name }} <span class="text-xs font-normal text-slate-500">({{ $enq->enquiry_code }})</span></p>
                            <p class="text-xs text-slate-500 truncate">{{ \App\Models\Enquiry::TYPES[$enq->enquiry_type] ?? $enq->enquiry_type }} · {{ $enq->phone }}</p>
                        </div>
                        <span class="rounded-[2px] bg-slate-100 px-2.5 py-1 text-[11px] font-bold uppercase text-[#062B59] shrink-0">
                            {{ \App\Models\Enquiry::STATUSES[$enq->status] ?? $enq->status }}
                        </span>
                    </div>
                @empty
                    <div class="px-5 py-6 text-sm text-slate-500">No enquiries recorded yet.</div>
                @endforelse
            </div>
        </div>

        {{-- Enquiry Status Overview & Activity --}}
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white rounded-[4px] border border-slate-200 p-5">
                <h2 class="text-sm font-bold text-[#111318] mb-4">Enquiry Status Overview</h2>
                <div class="space-y-2.5 text-xs">
                    @foreach (\App\Models\Enquiry::STATUSES as $key => $label)
                        <div class="flex items-center justify-between">
                            <span class="font-medium text-slate-600">{{ $label }}</span>
                            <span class="font-bold text-[#062B59]">{{ $statusCounts[$key] ?? 0 }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-[4px] border border-slate-200 overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200">
                    <h2 class="text-sm font-bold text-[#111318]">Recent Activity</h2>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($recentLogs as $log)
                        <div class="px-5 py-3 flex items-center justify-between gap-2 text-xs">
                            <div class="min-w-0">
                                <span class="font-semibold text-[#111318]">{{ $log->action }}</span>
                                <span class="text-slate-600 ml-1 truncate">{{ $log->description }}</span>
                            </div>
                            <span class="text-slate-400 shrink-0">{{ $log->created_at?->diffForHumans() }}</span>
                        </div>
                    @empty
                        <div class="px-5 py-4 text-xs text-slate-500">No activity recorded yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endcomponent
