<?php

namespace App\DTOs\Quiz;

class StartAttemptData
{
    public function __construct(
        public int $user_id,
        public int $quiz_id,
    ) {}
}
