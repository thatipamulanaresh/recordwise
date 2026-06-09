<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Truncate table to avoid duplicate email entries
        // Disable foreign key checks to safely truncate tables with relations
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('users')->truncate();
        // Re‑enable foreign key checks after truncation (will be re‑enabled later after inserts)
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        DB::table('users')->insert([
            [
                'name' => 'Rohan Sharma',
                'email' => 'rohan.sharma@example.com',
                'email_verified_at' => now(),
                'password' => bcrypt('password'),
                'role' => 'school_admin',
                'school_id' => 1,
                'district_id' => null,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Added default staff login credentials for quick testing
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'email_verified_at' => now(),
                'password' => bcrypt('password'),
                'role' => 'admin',
                'school_id' => null,
                'district_id' => null,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Additional super admin for testing
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@example.com',
                'email_verified_at' => now(),
                'password' => bcrypt('secret'),
                'role' => 'super_admin',
                'school_id' => null,
                'district_id' => null,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Priya Patel',
                'email' => 'priya.patel@example.com',
                'email_verified_at' => now(),
                'password' => bcrypt('password'),
                'role' => 'district_officer',
                'school_id' => null,
                'district_id' => 1,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Amit Kumar',
                'email' => 'amit.kumar@example.com',
                'email_verified_at' => now(),
                'password' => bcrypt('password'),
                'role' => 'super_admin',
                'school_id' => null,
                'district_id' => null,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sneha Singh',
                'email' => 'sneha.singh@example.com',
                'email_verified_at' => now(),
                'password' => bcrypt('password'),
                'role' => 'school_admin',
                'school_id' => 2,
                'district_id' => null,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Vikram Rao',
                'email' => 'vikram.rao@example.com',
                'email_verified_at' => now(),
                'password' => bcrypt('password'),
                'role' => 'school_admin',
                'school_id' => 3,
                'district_id' => null,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dr. Sarah Connor',
                'email' => 'health@example.com',
                'email_verified_at' => now(),
                'password' => bcrypt('password'),
                'role' => 'health_partner',
                'school_id' => 1,
                'district_id' => null,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mrs. Clara Oswald',
                'email' => 'teacher@example.com',
                'email_verified_at' => now(),
                'password' => bcrypt('password'),
                'role' => 'teacher',
                'school_id' => 1,
                'district_id' => null,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
?>
