<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminRole = Role::where('slug', 'super-admin')->first();

        $user = User::updateOrCreate(
            ['email' => env('ADMIN_DEFAULT_EMAIL', 'admin@roboticindia29.com')],
            [
                'name' => env('ADMIN_DEFAULT_NAME', 'ROBOTIC INDIA Admin'),
                'phone' => '9932908036',
                'password' => Hash::make(env('ADMIN_DEFAULT_PASSWORD', 'Robotic@2026!')),
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        if ($superAdminRole) {
            $user->roles()->syncWithoutDetaching([$superAdminRole->id]);
        }
    }
}
