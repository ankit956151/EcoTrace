<?php

namespace App\Notifications;

use App\Models\PickupRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PartnerAssignedNotification extends Notification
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
            'title' => 'New collection job offered',
            'message' => 'Job '.$this->pickupRequest->reference_no.' is waiting for your response.',
            'reference_no' => $this->pickupRequest->reference_no,
            'status' => 'offered',
            'url' => route('seller.requests.index'),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('EcoTrace: New Collection Job Offered [' . $this->pickupRequest->reference_no . ']')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('A new e-waste collection job in your territory has been assigned to your fleet.')
            ->line('Reference No: ' . $this->pickupRequest->reference_no)
            ->line('Location: ' . $this->pickupRequest->pickup_city . ' (' . $this->pickupRequest->pickup_postal_code . ')')
            ->line('Customer Preferred Date: ' . $this->pickupRequest->preferred_date->format('M d, Y'))
            ->action('Review & Accept Assignment', route('seller.requests.index'))
            ->line('Please accept or respond within 24 hours to maintain SLA compliance.');
    }
}
