<?php

namespace App\Actions\Quiz;

use App\DTOs\Quiz\StartAttemptData;
use App\Enums\QuizAttemptStatus;
use App\Models\UserQuizAttempt;

class StartAttemptAction
{
    public function execute(StartAttemptData $data): UserQuizAttempt
    {
        return UserQuizAttempt::create([
            'user_id' => $data->user_id,
            'quiz_id' => $data->quiz_id,
            'started_at' => now(),
            'status' => QuizAttemptStatus::InProgress,
        ]);
    }
}
