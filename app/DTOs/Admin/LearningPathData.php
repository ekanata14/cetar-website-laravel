<?php

namespace App\DTOs\Admin;

class LearningPathData
{
    public function __construct(
        public int $category_id,
        public string $title,
        public string $type,
        public ?string $description = null,
        public ?int $content_id = null,
        public ?int $quiz_id = null,
        public int $order = 0,
        public bool $is_free_trial = false,
    ) {}
}
