<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\AdminSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\RouteSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Remove the faulty factory call with 'name' (your users table uses first_name and last_name)
        // User::factory(10)->create();

        // If you want a test user, use the correct columns:
        /*
        \App\Models\User::factory()->create([
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
            'user_type' => 'driver',
            'status' => 'active',
        ]);
        */

        $this->call([
            AdminSeeder::class,
            RouteSeeder::class,
            UserSeeder::class,
        ]);
    }
}