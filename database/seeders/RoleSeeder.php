<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'super_admin',
                'display_name' => 'Super Administrator',
                'description' => 'Full access to all features and data management'
            ],
            [
                'name' => 'admin',
                'display_name' => 'Administrator',
                'description' => 'Can manage students, create tasks, and report behaviors'
            ],
            [
                'name' => 'student',
                'display_name' => 'Student',
                'description' => 'PKL student with limited access to own data'
            ]
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}