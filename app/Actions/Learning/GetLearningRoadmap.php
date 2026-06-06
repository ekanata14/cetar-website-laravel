<?php

namespace App\Actions\Learning;

use App\Enums\LearningPathType;
use App\Models\Category;
use App\Models\LearningPath;
use App\Models\User;

class GetLearningRoadmap
{
    public function execute(int $categoryId, User $user): array
    {
        $category = Category::with([
            'learningPaths.content',
            'learningPaths.quiz',
        ])->findOrFail($categoryId);

        $hasSubscription = (bool) $user->activeSubscription();

        $steps = $category->learningPaths->map(function (LearningPath $path) use ($user, $hasSubscription) {
            $progress = null;

            if ($path->type === LearningPathType::Materi && $path->content_id) {
                $progress = $user->learningProgress()
                    ->where('type', 'materi')
                    ->where('content_id', $path->content_id)
                    ->first();
            } elseif (in_array($path->type->value, ['quiz', 'tryout']) && $path->quiz_id) {
                $progress = $user->learningProgress()
                    ->where('type', $path->type->value)
                    ->where('quiz_id', $path->quiz_id)
                    ->first();
            }

            $path->progress_status = $progress?->status?->value ?? 'not_started';
            $path->progress_score = $progress?->score;
            $path->is_accessible = $hasSubscription || $path->is_free_trial;

            return $path;
        });

        $totalSteps = $steps->count();
        $completedSteps = $steps->where('progress_status', 'completed')->count();
        $progressPct = $totalSteps > 0
            ? min(100, (int) round(($completedSteps / $totalSteps) * 100))
            : 0;

        return [
            'category' => $category,
            'steps' => $steps,
            'total_steps' => $totalSteps,
            'completed_steps' => $completedSteps,
            'progress_percentage' => $progressPct,
        ];
    }
}
