<?php

namespace App\Actions\Learning;

use App\Enums\LearningPathType;
use App\Enums\LearningProgressStatus;
use App\Models\User;
use App\Models\UserLearningProgress;

class MarkMateriAsComplete
{
    public function execute(User $user, int $contentId): void
    {
        UserLearningProgress::updateOrCreate(
            [
                'user_id' => $user->id,
                'content_id' => $contentId,
                'type' => LearningPathType::Materi->value,
                'quiz_id' => null,
            ],
            [
                'status' => LearningProgressStatus::Completed->value,
                'completed_at' => now(),
                'last_accessed_at' => now(),
            ]
        );
    }
}
