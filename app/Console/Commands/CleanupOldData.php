<?php

namespace App\Console\Commands;

use App\Services\DriverLocationService;
use App\Services\ReservationService;
use Illuminate\Console\Command;

class CleanupOldData extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'abang:cleanup 
                            {--locations : Clean up old location data}
                            {--reservations : Clean up old reservations}
                            {--all : Clean up all old data}
                            {--days=30 : Number of days to keep data}';

    /**
     * The console command description.
     */
    protected $description = 'Clean up old location and reservation data to optimize database performance';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = $this->option('days');
        $cleanupLocations = $this->option('locations') || $this->option('all');
        $cleanupReservations = $this->option('reservations') || $this->option('all');

        if (!$cleanupLocations && !$cleanupReservations) {
            $this->error('Please specify what to clean up: --locations, --reservations, or --all');
            return 1;
        }

        $this->info("Starting cleanup of data older than {$days} days...");

        if ($cleanupLocations) {
            $this->cleanupLocations($days);
        }

        if ($cleanupReservations) {
            $this->cleanupReservations($days);
        }

        $this->info('Cleanup completed successfully!');
        return 0;
    }

    /**
     * Clean up old location data
     */
    private function cleanupLocations(int $days): void
    {
        $this->info('Cleaning up old location data...');
        
        $driverLocationService = app(DriverLocationService::class);
        $deletedCount = $driverLocationService->cleanupOldLocations($days);
        
        $this->info("Deleted {$deletedCount} old location records");
    }

    /**
     * Clean up old reservations
     */
    private function cleanupReservations(int $days): void
    {
        $this->info('Cleaning up old reservations...');
        
        $reservationService = app(ReservationService::class);
        $deletedCount = $reservationService->cleanupOldReservations($days);
        
        $this->info("Deleted {$deletedCount} old reservation records");
    }
}
