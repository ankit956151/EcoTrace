<?php

namespace App\Notifications;

use App\Models\PickupRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RequestSubmittedNotification extends Notification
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
            'title' => 'Pickup request submitted',
            'message' => 'Your request '.$this->pickupRequest->reference_no.' has been submitted.',
            'reference_no' => $this->pickupRequest->reference_no,
            'status' => $this->pickupRequest->current_status,
            'url' => route('customer.requests.show', $this->pickupRequest->uuid),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('EcoTrace: Pickup Request Confirmation [' . $this->pickupRequest->reference_no . ']')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('Your e-waste collection request has been submitted successfully!')
            ->line('Reference No: ' . $this->pickupRequest->reference_no)
            ->line('Scheduled Date: ' . $this->pickupRequest->preferred_date->format('M d, Y') . ' (' . $this->pickupRequest->preferred_time_slot . ')')
            ->line('Items: ' . $this->pickupRequest->items()->count() . ' item(s) logged')
            ->action('Track Pickup Status', route('customer.requests.show', $this->pickupRequest->uuid))
            ->line('Thank you for contributing to responsible circular electronics recycling.');
    }
}
