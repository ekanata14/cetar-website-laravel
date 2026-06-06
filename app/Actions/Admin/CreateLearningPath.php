<?php

namespace App\Actions\Admin;

use App\DTOs\Admin\LearningPathData;
use App\Models\LearningPath;
use Illuminate\Validation\ValidationException;

class CreateLearningPath
{
    public function execute(LearningPathData $data): LearningPath
    {
        $this->validate($data);

        return LearningPath::create([
            'category_id' => $data->category_id,
            'title' => $data->title,
            'description' => $data->description,
            'type' => $data->type,
            'content_id' => $data->content_id,
            'quiz_id' => $data->quiz_id,
            'order' => $data->order,
            'is_free_trial' => $data->is_free_trial,
        ]);
    }

    private function validate(LearningPathData $data): void
    {
        if ($data->type === 'materi' && ! $data->content_id) {
            throw ValidationException::withMessages([
                'content_id' => 'Langkah bertipe Materi harus memiliki konten.',
            ]);
        }

        if (in_array($data->type, ['quiz', 'tryout']) && ! $data->quiz_id) {
            throw ValidationException::withMessages([
                'quiz_id' => 'Langkah bertipe Quiz/Try Out harus memiliki quiz.',
            ]);
        }
    }
}
