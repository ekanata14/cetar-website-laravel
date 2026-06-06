<?php

namespace App\DTOs\Quiz;

class QuizData
{
    public function __construct(
        public string $title,
        public int $category_id,
        public int $duration_minutes = 60,
        public bool $is_free_trial = false,
    ) {}
}
