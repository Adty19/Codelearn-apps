<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk membuat role dasar.
     */
    public function run(): void
    {
        $roles = [
            'Super Admin',
            'Teacher',
            'Teacher Assistant',
            'Student',
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(
                ['name' => $role, 'guard_name' => 'web']
            );
        }
    }
}
