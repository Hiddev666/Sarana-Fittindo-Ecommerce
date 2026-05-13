<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $roles = [
        ['name' => 'pelanggan', 'display_name' => 'Pelanggan', 'description' => 'Customer/Buyer'],
        ['name' => 'admin', 'display_name' => 'Admin', 'description' => 'System Administrator'],
        ['name' => 'marketing', 'display_name' => 'Marketing', 'description' => 'Marketing Staff'],
        ['name' => 'gm', 'display_name' => 'General Manager', 'description' => 'Operations Supervisor'],
        ['name' => 'direktur', 'display_name' => 'Direktur', 'description' => 'Owner/Director'],
    ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
