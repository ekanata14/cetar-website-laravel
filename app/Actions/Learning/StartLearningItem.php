<?php

namespace App\Actions\Learning;

use App\Enums\LearningPathType;
use App\Enums\LearningProgressStatus;
use App\Models\User;
use App\Models\UserLearningProgress;

class StartLearningItem
{
    public function execute(User $user, LearningPathType $type, ?int $contentId = null, ?int $quizId = null): void
    {
        $attributes = ['user_id' => $user->id, 'type' => $type->value];
        $values = ['last_accessed_at' => now()];

        if ($type === LearningPathType::Materi && $contentId) {
            $attributes['content_id'] = $contentId;
            $attributes['quiz_id'] = null;
        } else {
            $attributes['quiz_id'] = $quizId;
            $attributes['content_id'] = null;
        }

        $existing = UserLearningProgress::where($attributes)->first();

        if ($existing && $existing->status === LearningProgressStatus::Completed) {
            // Only update last_accessed_at on already-completed items
            $existing->update(['last_accessed_at' => now()]);

            return;
        }

        UserLearningProgress::updateOrCreate(
            $attributes,
            array_merge($values, ['status' => LearningProgressStatus::InProgress->value])
        );
    }
}
