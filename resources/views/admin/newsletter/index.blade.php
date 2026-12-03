@component('admin.layouts.app', [
    'title' => 'Newsletter Subscribers — ROBOTIC INDIA Admin',
    'heading' => 'Newsletter Subscribers',
    'breadcrumbs' => [['label' => 'Newsletter']],
])
    <div class="bg-white rounded-[4px] border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search email or name..." class="rounded-[4px] border border-slate-300 px-3 py-2 text-xs">
            <button type="submit" class="rounded-[4px] bg-slate-100 px-3.5 py-2 text-xs font-semibold cursor-pointer">Search</button>
        </form>
        <a href="{{ route('admin.newsletter.export') }}" class="rounded-[4px] bg-[#D6A529] hover:bg-[#F1D477] text-[#031C3D] px-4 py-2 text-xs font-bold">Export CSV</a>
    </div>

    <div class="bg-white rounded-[4px] border border-slate-200 overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[540px]">
            <thead>
                <tr class="bg-[#F7F8FA] border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <th class="px-5 py-3">Email</th>
                    <th class="px-5 py-3">Subscribed Date</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
                @forelse ($subscribers as $sub)
                    <tr>
                        <td class="px-5 py-3.5 font-semibold text-[#111318]">{{ $sub->email }}</td>
                        <td class="px-5 py-3.5 text-slate-500">{{ $sub->subscribed_at?->format('d M Y, h:i A') }}</td>
                        <td class="px-5 py-3.5">
                            <span class="rounded-[2px] px-2.5 py-1 text-[10px] font-bold uppercase {{ $sub->status === 'subscribed' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $sub->status }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <form method="POST" action="{{ route('admin.newsletter.toggle', $sub) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="font-semibold text-[#0757A6] hover:underline cursor-pointer">
                                    {{ $sub->status === 'subscribed' ? 'Unsubscribe' : 'Reactivate' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-8 text-center text-sm text-slate-500">No subscribers yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $subscribers->links() }}
@endcomponent
