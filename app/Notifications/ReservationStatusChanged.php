<?php

namespace App\Notifications;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReservationStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    public $reservation;
    public $oldStatus;
    public $newStatus;
    public $userType;

    /**
     * Create a new notification instance.
     */
    public function __construct(Reservation $reservation, string $oldStatus, string $newStatus, string $userType)
    {
        $this->reservation = $reservation;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
        $this->userType = $userType;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        $subject = $this->getSubject();
        $greeting = $this->getGreeting();
        $message = $this->getMessage();

        return (new MailMessage)
            ->subject($subject)
            ->greeting($greeting)
            ->line($message)
            ->line("Reservation ID: #{$this->reservation->id}")
            ->line("Status: {$this->oldStatus} → {$this->newStatus}")
            ->line("Fare: ₱{$this->reservation->fare}")
            ->when($this->reservation->eta, function ($mail) {
                return $mail->line("ETA: {$this->reservation->eta}");
            })
            ->action('View Details', url("/reservations/{$this->reservation->id}"));
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable): array
    {
        return [
            'type' => 'reservation_status_changed',
            'reservation_id' => $this->reservation->id,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
            'user_type' => $this->userType,
            'fare' => $this->reservation->fare,
            'eta' => $this->reservation->eta,
            'pickup_location' => [
                'latitude' => $this->reservation->pickup_latitude,
                'longitude' => $this->reservation->pickup_longitude,
            ],
            'dropoff_location' => [
                'latitude' => $this->reservation->dropoff_latitude,
                'longitude' => $this->reservation->dropoff_longitude,
            ],
            'timestamp' => now()->toISOString(),
        ];
    }

    /**
     * Get the notification subject.
     */
    private function getSubject(): string
    {
        $statusMessages = [
            'pending' => 'Reservation Pending',
            'accepted' => 'Reservation Accepted',
            'completed' => 'Ride Completed',
            'cancelled' => 'Reservation Cancelled',
        ];

        return $statusMessages[$this->newStatus] ?? 'Reservation Update';
    }

    /**
     * Get the greeting message.
     */
    private function getGreeting(): string
    {
        if ($this->userType === 'passenger') {
            return "Hello {$this->reservation->passenger->name}!";
        } else {
            return "Hello {$this->reservation->driver->name}!";
        }
    }

    /**
     * Get the main message.
     */
    private function getMessage(): string
    {
        $messages = [
            'pending' => 'Your reservation is being processed.',
            'accepted' => 'Your reservation has been accepted! Your driver is on the way.',
            'completed' => 'Your ride has been completed. Thank you for using ABANG!',
            'cancelled' => 'Your reservation has been cancelled.',
        ];

        return $messages[$this->newStatus] ?? 'Your reservation status has been updated.';
    }
}
