<?php

namespace App\Notifications;

use App\Models\PickupRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CollectionCompletedNotification extends Notification
{
    use Queueable;

    public function __construct(public PickupRequest $pickupRequest)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Certificate available',
            'message' => 'Recycling certificate for '.$this->pickupRequest->reference_no.' is ready.',
            'reference_no' => $this->pickupRequest->reference_no,
            'status' => $this->pickupRequest->current_status,
            'url' => route('customer.history.certificate', $this->pickupRequest->uuid),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('EcoTrace: Green Recycling Certificate Available [' . $this->pickupRequest->reference_no . ']')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('Your electronic hardware has been verified, recycled, and processed at our accredited dismantling facility.')
            ->line('Reference No: ' . $this->pickupRequest->reference_no)
            ->action('Download Green Certificate', route('customer.history.certificate', $this->pickupRequest->uuid))
            ->line('Congratulations on preventing hazardous e-waste from entering local landfills!');
    }
}
