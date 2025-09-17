<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;


class ReportTestingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create users over the last 30 days
        for ($i = 0; $i < 30; $i++) {
            User::factory()->create([
                'user_type' => 'passenger',
                'created_at' => Carbon::now()->subDays($i),
            ]);
        }

        // Create a few drivers and operators as well
        User::factory()->count(5)->create([
            'user_type' => 'driver',
            'created_at' => Carbon::now()->subDays(rand(1, 30)),
        ]);

        User::factory()->count(2)->create([
            'user_type' => 'operator',
            'created_at' => Carbon::now()->subDays(rand(1, 30)),
        ]);
    }
}
