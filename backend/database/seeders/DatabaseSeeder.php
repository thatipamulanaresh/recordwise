<?php

namespace Database\Seeders;

use App\Models\User;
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
        // User::factory(10)->create();

        // Disable foreign key checks while truncating and seeding tables with relationships
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Call individual seeders for comprehensive data
        $this->call([
            \Database\Seeders\DistrictSeeder::class,
            \Database\Seeders\SchoolSeeder::class,
            \Database\Seeders\UserSeeder::class,
            \Database\Seeders\StudentSeeder::class,
            \Database\Seeders\HealthRecordsSeeder::class,
        ]);

        // Re‑enable foreign key checks after all seeders have run
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1');
        // Removed duplicate test user creation
    }
}
