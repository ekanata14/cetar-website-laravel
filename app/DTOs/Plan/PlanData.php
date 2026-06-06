<?php

namespace App\DTOs\Plan;

class PlanData
{
    public function __construct(
        public string $name,
        public string $type,
        public int $price,
        public ?string $description = null,
        public array $features = [],
        public int $trial_days = 0,
        public ?string $highlight_label = null,
        public bool $is_highlighted = false,
        public int $order = 0,
        public ?int $max_users = null,
    ) {}
}
