<?php

namespace App\DTOs\Quiz;

class SaveAnswerData
{
    public function __construct(
        public int $attempt_id,
        public int $question_id,
        public string $selected_opt,
    ) {}
}
