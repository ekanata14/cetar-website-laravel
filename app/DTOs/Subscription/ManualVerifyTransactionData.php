<?php

namespace App\DTOs\Subscription;

class ManualVerifyTransactionData
{
    public function __construct(
        public int $userId,
        public int $planId,
        public string $paymentMethod,
        public int $adminId,
        public string $notes = '',
    ) {}
}
