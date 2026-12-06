<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'admin@platinumexperience.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make(
                    env('SUPER_ADMIN_PASSWORD', 'ChangeThisPassword123!')
                ),
            ]
        );

        $role = Role::findByName('Super Admin', 'web');

        $user->syncRoles([$role]);
    }
}
