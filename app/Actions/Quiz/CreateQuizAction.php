<?php

namespace App\Actions\Quiz;

use App\DTOs\Quiz\QuizData;
use App\Models\Quiz;

class CreateQuizAction
{
    public function execute(QuizData $data): Quiz
    {
        return Quiz::create([
            'title' => $data->title,
            'category_id' => $data->category_id,
            'duration_minutes' => $data->duration_minutes,
            'is_free_trial' => $data->is_free_trial,
        ]);
    }
}
