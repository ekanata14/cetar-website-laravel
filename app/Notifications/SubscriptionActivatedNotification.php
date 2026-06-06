<?php

namespace App\Notifications;

use App\Models\Subscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class SubscriptionActivatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Subscription $subscription) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'Selamat! Paket '.$this->subscription->plan->name.' kamu sudah aktif.',
            'plan_name' => $this->subscription->plan->name,
            'expires_at' => $this->subscription->expires_at?->format('d M Y'),
            'url' => route('user.dashboard'),
        ];
    }
}
