<?php

namespace App\Actions\Admin;

use App\Models\LearningPath;
use App\Models\UserLearningProgress;

class DeleteLearningPath
{
    public function execute(LearningPath $path, bool $force = false): array
    {
        $field = $path->type->value === 'materi' ? 'content_id' : 'quiz_id';
        $value = $path->type->value === 'materi' ? $path->content_id : $path->quiz_id;

        if ($value) {
            $completedCount = UserLearningProgress::where('type', $path->type->value)
                ->where($field, $value)
                ->where('status', 'completed')
                ->count();

            if ($completedCount > 0 && ! $force) {
                return [
                    'blocked' => true,
                    'message' => "{$completedCount} user sudah menyelesaikan langkah ini. Arsipkan saja?",
                    'count' => $completedCount,
                ];
            }
        }

        $path->delete();

        return ['blocked' => false];
    }
}
