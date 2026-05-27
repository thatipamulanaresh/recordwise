<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Admin (school_admin) – full access
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('secret'),
            'role' => 'admin',
            'school_id' => 1,
            'district_id' => 1,
            'is_active' => 1,
        ]);

        // Teacher – academic access
        User::create([
            'name' => 'Teacher User',
            'email' => 'teacher@example.com',
            'password' => Hash::make('secret'),
            'role' => 'teacher',
            'school_id' => 1,
            'district_id' => 1,
            'is_active' => 1,
        ]);

        // Health Partner – health records access
        User::create([
            'name' => 'Health Partner',
            'email' => 'health@example.com',
            'password' => Hash::make('secret'),
            'role' => 'health_partner',
            'school_id' => 1,
            'district_id' => 1,
            'is_active' => 1,
        ]);
    }
}
?>
