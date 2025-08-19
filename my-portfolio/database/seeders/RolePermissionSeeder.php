<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()['cache']->forget('spatie.permission.cache');

        // Create permissions
        Permission::create(['name' => 'manage users']);
        Permission::create(['name' => 'edit personal information']);
        Permission::create(['name' => 'edit experiences']);
        Permission::create(['name' => 'edit educations']);
        Permission::create(['name' => 'edit skills']);
        Permission::create(['name' => 'edit portfolios']);
        Permission::create(['name' => 'edit services']);
        Permission::create(['name' => 'edit site settings']);

        // Create roles and assign existing permissions
        $adminRole = Role::create(['name' => 'Admin']);
        $adminRole->givePermissionTo(Permission::all());

        $editorRole = Role::create(['name' => 'Editor']);
        $editorRole->givePermissionTo([
            'edit personal information',
            'edit experiences',
            'edit educations',
            'edit skills',
            'edit portfolios',
            'edit services',
            'edit site settings',
        ]);

        // Create a default admin user
        $user = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'), // You should change this in production
            ]
        );
        $user->assignRole('Admin');
    }
}
