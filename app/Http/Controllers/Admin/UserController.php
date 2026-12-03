<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::with('roles')->latest()->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        $roles = $this->assignableRoles();

        return view('admin.users.form', [
            'editUser' => new User(['is_active' => true]),
            'roles' => $roles,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:25'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
        ]);

        $role = Role::findOrFail($validated['role_id']);
        $this->authorizeRoleAssignment($request->user(), $role);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'is_active' => $request->boolean('is_active', true),
            'email_verified_at' => now(),
        ]);

        $user->roles()->sync([$role->id]);

        ActivityLog::record('user.created', 'Created admin user: '.$user->email, $user);

        return redirect()->route('admin.users.index')->with('success', 'Admin user created successfully.');
    }

    public function edit(User $user): View
    {
        if ($user->hasRole('super-admin') && ! auth()->user()->hasRole('super-admin')) {
            abort(403, 'Only a Super Admin can modify a Super Admin account.');
        }

        return view('admin.users.form', [
            'editUser' => $user->load('roles'),
            'roles' => $this->assignableRoles(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        if ($user->hasRole('super-admin') && ! $request->user()->hasRole('super-admin')) {
            abort(403, 'Only a Super Admin can modify a Super Admin account.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:25'],
            'password' => ['nullable', 'confirmed', Password::min(8)->mixedCase()->numbers()],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
        ]);

        $role = Role::findOrFail($validated['role_id']);
        $this->authorizeRoleAssignment($request->user(), $role);

        $isActive = $request->boolean('is_active');
        if ($user->id === $request->user()->id && ! $isActive) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'is_active' => $isActive,
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);
        $user->roles()->sync([$role->id]);

        ActivityLog::record('user.updated', 'Updated admin user: '.$user->email, $user);

        return redirect()->route('admin.users.index')->with('success', 'Admin user updated successfully.');
    }

    private function assignableRoles()
    {
        $query = Role::orderBy('id');

        if (! auth()->user()->hasRole('super-admin')) {
            $query->where('slug', '!=', 'super-admin');
        }

        return $query->get();
    }

    private function authorizeRoleAssignment(User $actor, Role $targetRole): void
    {
        if ($targetRole->slug === 'super-admin' && ! $actor->hasRole('super-admin')) {
            abort(403, 'You cannot assign the Super Admin role.');
        }
    }
}
