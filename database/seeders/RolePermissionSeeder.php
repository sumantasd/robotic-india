<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['name' => 'View Dashboard', 'slug' => 'dashboard.view', 'module' => 'dashboard'],
            ['name' => 'Manage Homepage', 'slug' => 'homepage.manage', 'module' => 'cms'],
            ['name' => 'Manage Pages', 'slug' => 'pages.manage', 'module' => 'cms'],
            ['name' => 'Manage Product Categories', 'slug' => 'categories.manage', 'module' => 'catalogue'],
            ['name' => 'Manage Products', 'slug' => 'products.manage', 'module' => 'catalogue'],
            ['name' => 'Manage Product Specifications', 'slug' => 'specifications.manage', 'module' => 'catalogue'],
            ['name' => 'Manage Media Library', 'slug' => 'media.manage', 'module' => 'media'],
            ['name' => 'Manage Dealer CRM', 'slug' => 'dealer_crm.manage', 'module' => 'crm'],
            ['name' => 'Manage General Enquiries', 'slug' => 'enquiries.manage', 'module' => 'crm'],
            ['name' => 'Manage Testimonials', 'slug' => 'testimonials.manage', 'module' => 'cms'],
            ['name' => 'Manage FAQs', 'slug' => 'faqs.manage', 'module' => 'cms'],
            ['name' => 'Manage Blog & Categories', 'slug' => 'blogs.manage', 'module' => 'blog'],
            ['name' => 'Manage SEO Settings', 'slug' => 'seo.manage', 'module' => 'seo'],
            ['name' => 'Manage ISO Certification', 'slug' => 'iso.manage', 'module' => 'compliance'],
            ['name' => 'Manage Website & Contact Settings', 'slug' => 'settings.manage', 'module' => 'settings'],
            ['name' => 'Manage Users', 'slug' => 'users.manage', 'module' => 'users'],
            ['name' => 'Manage Roles & Permissions', 'slug' => 'roles.manage', 'module' => 'users'],
            ['name' => 'View Activity Logs', 'slug' => 'activity_logs.view', 'module' => 'security'],
        ];

        $permissionModels = [];
        foreach ($permissions as $item) {
            $permissionModels[$item['slug']] = Permission::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'module' => $item['module'],
                    'description' => $item['name'],
                ]
            );
        }

        $roles = [
            [
                'slug' => 'super-admin',
                'name' => 'Super Admin',
                'description' => 'Unrestricted access to all ROBOTIC INDIA modules and security settings.',
                'is_system' => true,
                'permissions' => array_keys($permissionModels),
            ],
            [
                'slug' => 'admin',
                'name' => 'Administrator',
                'description' => 'Full operational access to catalogue, CRM, CMS, blog, and settings.',
                'is_system' => true,
                'permissions' => array_values(array_diff(array_keys($permissionModels), ['roles.manage'])),
            ],
            [
                'slug' => 'editor',
                'name' => 'Content Editor',
                'description' => 'Manages pages, blogs, FAQs, testimonials, media, and SEO metadata.',
                'is_system' => false,
                'permissions' => [
                    'dashboard.view',
                    'homepage.manage',
                    'pages.manage',
                    'media.manage',
                    'testimonials.manage',
                    'faqs.manage',
                    'blogs.manage',
                    'seo.manage',
                ],
            ],
            [
                'slug' => 'sales-manager',
                'name' => 'Sales & CRM Manager',
                'description' => 'Manages dealer partnership leads and general customer enquiries.',
                'is_system' => false,
                'permissions' => [
                    'dashboard.view',
                    'dealer_crm.manage',
                    'enquiries.manage',
                ],
            ],
        ];

        foreach ($roles as $roleData) {
            $role = Role::updateOrCreate(
                ['slug' => $roleData['slug']],
                [
                    'name' => $roleData['name'],
                    'description' => $roleData['description'],
                    'is_system' => $roleData['is_system'],
                ]
            );

            $ids = collect($roleData['permissions'])
                ->map(fn (string $slug) => $permissionModels[$slug]->id)
                ->all();

            $role->permissions()->sync($ids);
        }
    }
}
