<?php

namespace App\Actions\Quiz;

use App\DTOs\Quiz\QuizData;
use App\Models\Quiz;

class UpdateQuizAction
{
    public function execute(Quiz $quiz, QuizData $data): Quiz
    {
        $quiz->update([
            'title' => $data->title,
            'category_id' => $data->category_id,
            'duration_minutes' => $data->duration_minutes,
            'is_free_trial' => $data->is_free_trial,
        ]);

        return $quiz->fresh();
    }
}
