<?php

namespace App\Actions\Quiz;

use App\DTOs\Quiz\SaveAnswerData;
use App\Models\UserQuizAnswer;

class SaveAnswerAction
{
    public function execute(SaveAnswerData $data): void
    {
        UserQuizAnswer::updateOrCreate(
            [
                'attempt_id' => $data->attempt_id,
                'question_id' => $data->question_id,
            ],
            [
                'selected_opt' => $data->selected_opt,
                // is_correct intentionally left null — computed at submission time
            ]
        );
    }
}
