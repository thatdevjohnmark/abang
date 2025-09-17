<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\DriverProfile;

class FixDriverProfiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:driver-profiles';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix missing DriverProfile records for existing drivers';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔧 Fixing missing DriverProfile records...');

        // Get all drivers that don't have a DriverProfile
        $driversWithoutProfile = User::where('user_type', 'driver')
            ->whereDoesntHave('driverProfile')
            ->get();

        if ($driversWithoutProfile->isEmpty()) {
            $this->info('✅ All drivers already have DriverProfile records!');
            return;
        }

        $this->info("Found {$driversWithoutProfile->count()} drivers without DriverProfile records.");

        $bar = $this->output->createProgressBar($driversWithoutProfile->count());
        $bar->start();

        $fixed = 0;
        foreach ($driversWithoutProfile as $driver) {
            try {
                // Create DriverProfile record
                DriverProfile::create([
                    'user_id' => $driver->id,
                    'operator_id' => $driver->operator_id ?? null, // Use operator_id from User if it exists
                    'is_online' => false,
                    'rating' => 0,
                ]);
                $fixed++;
            } catch (\Exception $e) {
                $this->error("Failed to create profile for driver {$driver->name}: " . $e->getMessage());
            }
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("✅ Successfully created {$fixed} DriverProfile records!");

        // Show summary
        $totalDrivers = User::where('user_type', 'driver')->count();
        $driversWithProfiles = User::where('user_type', 'driver')
            ->whereHas('driverProfile')
            ->count();

        $this->info("📊 Summary:");
        $this->info("   Total drivers: {$totalDrivers}");
        $this->info("   Drivers with profiles: {$driversWithProfiles}");
        $this->info("   Drivers without profiles: " . ($totalDrivers - $driversWithProfiles));
    }
}