<?php

namespace App\Actions\Learning;

use App\Enums\LearningProgressStatus;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Collection;

class GetAvailablePackages
{
    public function execute(User $user): Collection
    {
        $hasSubscription = (bool) $user->activeSubscription();

        $categories = Category::published()
            ->whereNull('parent_id')
            ->withCount('learningPaths')
            ->orderBy('order')
            ->get();

        return $categories->map(function (Category $category) use ($user, $hasSubscription) {
            $totalSteps = $category->learning_paths_count;

            $completedSteps = 0;
            if ($totalSteps > 0) {
                $pathIds = $category->learningPaths()->pluck('id')->toArray();

                // Count completed materi steps
                $completedMateri = $user->learningProgress()
                    ->where('status', LearningProgressStatus::Completed)
                    ->where('type', 'materi')
                    ->whereHas('content', fn ($q) => $q->whereHas(
                        'category',
                        fn ($c) => $c->where('id', $category->id)
                    ))
                    ->count();

                // Count completed quiz/tryout steps
                $completedQuiz = $user->learningProgress()
                    ->where('status', LearningProgressStatus::Completed)
                    ->whereIn('type', ['quiz', 'tryout'])
                    ->whereHas('quiz', fn ($q) => $q->whereHas(
                        'category',
                        fn ($c) => $c->where('id', $category->id)
                    ))
                    ->count();

                $completedSteps = $completedMateri + $completedQuiz;
            }

            $progressPercentage = $totalSteps > 0
                ? min(100, (int) round(($completedSteps / $totalSteps) * 100))
                : 0;

            $hasFreeTrialStep = $category->learningPaths()->where('is_free_trial', true)->exists();

            $category->progress_percentage = $progressPercentage;
            $category->completed_steps = $completedSteps;
            $category->is_accessible = $hasSubscription || $hasFreeTrialStep;
            $category->has_free_trial = $hasFreeTrialStep;

            return $category;
        });
    }
}
