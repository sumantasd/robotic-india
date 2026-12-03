@component('admin.layouts.app', [
    'title' => 'Users & Roles — ROBOTIC INDIA Admin',
    'heading' => 'Admin Users & RBAC',
    'breadcrumbs' => [['label' => 'Users & Roles']],
])
    <div class="flex justify-end">
        <a href="{{ route('admin.users.create') }}" class="rounded-[4px] bg-[#062B59] hover:bg-[#0757A6] text-white px-4 py-2 text-xs font-semibold">+ Add Admin User</a>
    </div>

    <div class="bg-white rounded-[4px] border border-slate-200 overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[640px]">
            <thead>
                <tr class="bg-[#F7F8FA] border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <th class="px-5 py-3">User</th>
                    <th class="px-5 py-3">Role</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3">Last Login</th>
                    <th class="px-5 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
                @foreach ($users as $u)
                    <tr>
                        <td class="px-5 py-3.5">
                            <p class="font-bold text-[#111318]">{{ $u->name }}</p>
                            <p class="text-slate-500">{{ $u->email }}</p>
                        </td>
                        <td class="px-5 py-3.5 font-semibold text-[#062B59]">{{ $u->roles->pluck('name')->join(', ') ?: 'None' }}</td>
                        <td class="px-5 py-3.5">
                            <span class="rounded-[2px] px-2 py-0.5 text-[10px] font-bold uppercase {{ $u->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                {{ $u->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-slate-500">{{ $u->last_login_at?->diffForHumans() ?? 'Never' }}</td>
                        <td class="px-5 py-3.5 text-right">
                            <a href="{{ route('admin.users.edit', $u) }}" class="font-semibold text-[#0757A6] hover:underline">Edit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
@endcomponent
