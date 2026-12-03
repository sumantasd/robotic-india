@php
    $isEdit = $editUser->exists;
    $action = $isEdit ? route('admin.users.update', $editUser) : route('admin.users.store');
    $currentRoleId = $editUser->roles->first()?->id;
@endphp

@component('admin.layouts.app', [
    'title' => ($isEdit ? 'Edit Admin User' : 'Add Admin User').' — ROBOTIC INDIA Admin',
    'heading' => $isEdit ? 'Edit User: '.$editUser->name : 'Add Admin User',
    'breadcrumbs' => [['label' => 'Users & Roles', 'url' => route('admin.users.index')], ['label' => $isEdit ? 'Edit' : 'Create']],
])
    <form method="POST" action="{{ $action }}" class="bg-white rounded-[4px] border border-slate-200 p-6 space-y-4 max-w-2xl">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Full Name *</label>
                <input type="text" name="name" value="{{ old('name', $editUser->name) }}" required class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Email Address *</label>
                <input type="email" name="email" value="{{ old('email', $editUser->email) }}" required class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $editUser->phone) }}" class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Role *</label>
                <select name="role_id" required class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}" @selected(old('role_id', $currentRoleId) == $role->id)>{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ $isEdit ? 'New Password (leave blank to keep)' : 'Password *' }}</label>
                <input type="password" name="password" {{ $isEdit ? '' : 'required' }} class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" {{ $isEdit ? '' : 'required' }} class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $editUser->is_active)) class="rounded border-slate-300 text-[#062B59]">
            <span>Active Account</span>
        </label>

        <div class="pt-2 flex gap-3">
            <button type="submit" class="rounded-[4px] bg-[#062B59] hover:bg-[#0757A6] text-white px-5 py-2 text-sm font-semibold cursor-pointer">Save User</button>
            <a href="{{ route('admin.users.index') }}" class="text-sm text-slate-600 py-2">Cancel</a>
        </div>
    </form>
@endcomponent
