<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'manage_dashboard',
            'manage_users',
            'manage_roles',
            'manage_events',
            'manage_cities',
            'manage_venues',
            'manage_artists',
            'manage_genres',
            'manage_tickets',
            'manage_bookings',
            'manage_payments',
            'manage_coupons',
            'manage_reports',
            'scan_tickets',
            'manage_settings',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $roles = [

            'Super Admin' => $permissions,

            'Admin' => $permissions,

            'Manager' => [
                'manage_dashboard',
                'manage_users',
                'manage_events',
                'manage_cities',
                'manage_venues',
                'manage_artists',
                'manage_genres',
                'manage_tickets',
                'manage_bookings',
                'manage_coupons',
                'manage_reports',
            ],

            'Event Manager' => [
                'manage_dashboard',
                'manage_events',
                'manage_cities',
                'manage_venues',
                'manage_artists',
                'manage_genres',
                'manage_reports',
            ],

            'Ticket Manager' => [
                'manage_dashboard',
                'manage_tickets',
                'manage_bookings',
                'manage_payments',
                'manage_reports',
            ],

            'Ticket Scanner' => [
                'scan_tickets',
            ],

            'Customer' => [],
        ];

        foreach ($roles as $roleName => $rolePermissions) {

            $role = Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);

            $role->syncPermissions($rolePermissions);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
