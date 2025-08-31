<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles/permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define permissions
        $permissions = [
            'manage users',
            'manage devices',
            'manage billing',
            'manage sms',
            'view reports',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // Create roles and assign permissions
        $admin = Role::firstOrCreate(['name' => 'Admin']);
        $admin->givePermissionTo(Permission::all());

        $manager = Role::firstOrCreate(['name' => 'Manager']);
        $manager->givePermissionTo(['manage devices','manage billing','manage sms','view reports']);

        $technician = Role::firstOrCreate(['name' => 'Technician']);
        $technician->givePermissionTo(['manage devices','view reports']);

        $client = Role::firstOrCreate(['name' => 'Client']);
        $client->givePermissionTo(['view reports']);

        // Optionally assign admin role to first user
        if ($user = \App\Models\User::first()) {
            $user->assignRole('Admin');
        }
    }
}
