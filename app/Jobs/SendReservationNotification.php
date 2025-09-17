<?php

namespace App\Jobs;

use App\Models\Reservation;
use App\Models\User;
use App\Notifications\ReservationStatusChanged as ReservationStatusChangedNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendReservationNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $reservation;
    public $oldStatus;
    public $newStatus;
    public $tries = 3;
    public $timeout = 60;

    /**
     * Create a new job instance.
     */
    public function __construct(Reservation $reservation, string $oldStatus, string $newStatus)
    {
        $this->reservation = $reservation;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Load relationships
            $this->reservation->load(['passenger', 'driver', 'route']);

            // Send notification to passenger
            if ($this->reservation->passenger) {
                $this->reservation->passenger->notify(
                    new ReservationStatusChangedNotification(
                        $this->reservation,
                        $this->oldStatus,
                        $this->newStatus,
                        'passenger'
                    )
                );
            }

            // Send notification to driver
            if ($this->reservation->driver) {
                $this->reservation->driver->notify(
                    new ReservationStatusChangedNotification(
                        $this->reservation,
                        $this->oldStatus,
                        $this->newStatus,
                        'driver'
                    )
                );
            }

            Log::info("Reservation notifications sent successfully", [
                'reservation_id' => $this->reservation->id,
                'old_status' => $this->oldStatus,
                'new_status' => $this->newStatus,
                'passenger_id' => $this->reservation->passenger_id,
                'driver_id' => $this->reservation->driver_id,
            ]);

        } catch (\Exception $e) {
            Log::error("Failed to send reservation notifications", [
                'reservation_id' => $this->reservation->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("Reservation notification job failed permanently", [
            'reservation_id' => $this->reservation->id,
            'error' => $exception->getMessage(),
            'attempts' => $this->attempts()
        ]);
    }
}
