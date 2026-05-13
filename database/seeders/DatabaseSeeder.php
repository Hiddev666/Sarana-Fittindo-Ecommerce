<?php

namespace Database\Seeders;

use App\Models\User;    
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Jalankan RoleSeeder
        $this->call([
            RoleSeeder::class,
        ]);

        // 2. Ambil ID Admin secara dinamis dari tabel roles yang baru diisi
        $adminRole = \App\Models\Role::where('name', 'admin')->first();

        // // 3. Buat user menggunakan ID tersebut
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        //     'role_id' => $adminRole->id, // Menggunakan ID hasil pencarian di atas
        // ]);
    }
}
