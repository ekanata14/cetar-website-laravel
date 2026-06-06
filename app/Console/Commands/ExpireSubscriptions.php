<?php

namespace App\Console\Commands;

use App\Enums\SubscriptionStatus;
use App\Models\Subscription;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ExpireSubscriptions extends Command
{
    protected $signature = 'subscriptions:expire';

    protected $description = 'Mark active subscriptions with expires_at in the past as expired';

    public function handle(): int
    {
        $count = Subscription::where('status', SubscriptionStatus::Active)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->update(['status' => SubscriptionStatus::Expired]);

        $this->info("Marked {$count} subscription(s) as expired.");
        Log::info("subscriptions:expire: {$count} subscriptions marked expired.");

        return Command::SUCCESS;
    }
}
