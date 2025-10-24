<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // پاک کردن کش Permissionها
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ------------------------------
        // ایجاد یا گرفتن نقش‌ها (امن)
        // ------------------------------
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $manager = Role::firstOrCreate(['name' => 'manager']);
        $user = Role::firstOrCreate(['name' => 'user']);

        // ------------------------------
        // ماژول‌ها
        // ------------------------------
        $modules = [
            'products',
            'orders',
            'customers',
            'suppliers',
            'users',
            'expenses',
            'inventory'
        ];

        // ------------------------------
        // ایجاد یا گرفتن Permissionها
        // ------------------------------
        foreach ($modules as $module) {
            Permission::firstOrCreate(['name' => "view $module"]);
            Permission::firstOrCreate(['name' => "create $module"]);
            Permission::firstOrCreate(['name' => "edit $module"]);
            Permission::firstOrCreate(['name' => "delete $module"]);
        }

        // ------------------------------
        // اختصاص دسترسی‌ها به نقش‌ها
        // ------------------------------

        // Admin همه دسترسی‌ها را دارد
        $admin->syncPermissions(Permission::all());

        // Manager فقط می‌تواند view, create, edit روی همه ماژول‌ها داشته باشد
        $managerPermissions = [];
        foreach ($modules as $module) {
            $managerPermissions[] = "view $module";
            $managerPermissions[] = "create $module";
            $managerPermissions[] = "edit $module";
        }
        $manager->syncPermissions($managerPermissions);

        // User فقط می‌تواند view داشته باشد
        $userPermissions = [];
        foreach ($modules as $module) {
            $userPermissions[] = "view $module";
        }
        $user->syncPermissions($userPermissions);

        // ✅ پیغام موفقیت (اختیاری)
        $this->command->info('Roles and Permissions have been successfully seeded!');
    }
}
