<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run()
    {
        // پاک کردن کش Permissionها
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // گرفتن نقش‌ها (فرض می‌کنیم قبلاً در RolesAndPermissionsSeeder ساخته شده)
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $managerRole = Role::firstOrCreate(['name' => 'manager']);
        $userRole = Role::firstOrCreate(['name' => 'user']);

        // ------------------------------
        // دو کاربر با دسترسی فول (admin)
        // ------------------------------
        $user1 = User::firstOrCreate(
            ['email' => 'admin1@example.com'],
            ['name' => 'Admin One', 'password' => Hash::make('password123')]
        );
        $user1->assignRole($adminRole);

        $user2 = User::firstOrCreate(
            ['email' => 'admin2@example.com'],
            ['name' => 'Admin Two', 'password' => Hash::make('password123')]
        );
        $user2->assignRole($adminRole);

        // ------------------------------
        // دو کاربر با دسترسی محدود (manager یا user)
        // ------------------------------
        $user3 = User::firstOrCreate(
            ['email' => 'manager1@example.com'],
            ['name' => 'Manager One', 'password' => Hash::make('password123')]
        );
        $user3->assignRole($managerRole);

        $user4 = User::firstOrCreate(
            ['email' => 'user1@example.com'],
            ['name' => 'User One', 'password' => Hash::make('password123')]
        );
        $user4->assignRole($userRole);

        $this->command->info('4 users have been created with roles assigned!');
    }
}
