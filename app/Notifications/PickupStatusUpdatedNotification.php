<?php

namespace App\Notifications;

use App\Models\PickupRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PickupStatusUpdatedNotification extends Notification
{
    use Queueable;

    public function __construct(public PickupRequest $pickupRequest, public string $status)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Pickup status updated',
            'message' => 'Request '.$this->pickupRequest->reference_no.' is now '.strtoupper($this->status).'.',
            'reference_no' => $this->pickupRequest->reference_no,
            'status' => $this->status,
            'url' => route('customer.requests.show', $this->pickupRequest->uuid),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('EcoTrace: Request Status Update [' . $this->pickupRequest->reference_no . ']')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('Your collection request ' . $this->pickupRequest->reference_no . ' status has been updated to: ' . strtoupper($this->status))
            ->action('View Live Timeline', route('customer.requests.show', $this->pickupRequest->uuid))
            ->line('Thank you for choosing certified e-waste recycling.');
    }
}
