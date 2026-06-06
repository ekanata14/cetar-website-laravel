<?php

namespace App\DTOs\Subscription;

class InitiatePaymentData
{
    public function __construct(
        public int $user_id,
        public int $plan_id,
    ) {}
}
