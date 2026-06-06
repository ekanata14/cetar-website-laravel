<?php

namespace App\Actions\Quiz;

use App\Models\Quiz;

class DeleteQuizAction
{
    public function execute(Quiz $quiz): void
    {
        $quiz->questions()->delete();
        $quiz->delete();
    }
}
