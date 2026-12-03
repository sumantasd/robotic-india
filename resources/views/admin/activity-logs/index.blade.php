@component('admin.layouts.app', [
    'title' => 'Activity Logs — ROBOTIC INDIA Admin',
    'heading' => 'Security & Activity Logs',
    'breadcrumbs' => [['label' => 'Activity Logs']],
])
    <div class="bg-white rounded-[4px] border border-slate-200 p-4">
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search action or description..." class="w-full sm:w-72 rounded-[4px] border border-slate-300 px-3 py-2 text-xs">
            <button type="submit" class="rounded-[4px] bg-slate-100 px-3.5 py-2 text-xs font-semibold cursor-pointer">Filter</button>
        </form>
    </div>

    <div class="bg-white rounded-[4px] border border-slate-200 overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[640px]">
            <thead>
                <tr class="bg-[#F7F8FA] border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <th class="px-5 py-3">Action</th>
                    <th class="px-5 py-3">Description</th>
                    <th class="px-5 py-3">User</th>
                    <th class="px-5 py-3">IP Address</th>
                    <th class="px-5 py-3">Time</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
                @foreach ($logs as $log)
                    <tr>
                        <td class="px-5 py-3 font-bold text-[#062B59]">{{ $log->action }}</td>
                        <td class="px-5 py-3 text-slate-700">{{ $log->description }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ $log->user?->name ?? 'System' }}</td>
                        <td class="px-5 py-3 text-slate-500">{{ $log->ip_address }}</td>
                        <td class="px-5 py-3 text-slate-500">{{ $log->created_at?->format('d M Y, H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $logs->links() }}
@endcomponent
