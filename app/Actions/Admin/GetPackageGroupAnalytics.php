<?php

namespace App\Actions\Admin;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\UserLearningProgress;

class GetPackageGroupAnalytics
{
    public function execute(?int $planId = null): array
    {
        $plansQuery = Plan::withCount(['categories', 'subscriptions'])
            ->with(['categories.learningPaths'])
            ->ordered();

        if ($planId) {
            $plansQuery->where('id', $planId);
        }

        $plans = $plansQuery->get();

        $perPlan = $plans->map(function (Plan $plan): array {
            $activeSubscribers = $plan->activeSubscriptionsCount();
            $totalSteps = $plan->categories->sum('total_steps');
            $categoryCount = $plan->categories->count();

            $completionRates = [];
            $quizScoresByCategory = [];

            foreach ($plan->categories as $category) {
                $progressRows = UserLearningProgress::whereIn(
                    'content_id',
                    $category->contents()->pluck('id')
                )->orWhereIn(
                    'quiz_id',
                    $category->quizzes()->pluck('id')
                )->get();

                $categorySteps = $category->total_steps;
                if ($categorySteps > 0) {
                    $completedCount = $progressRows->where('status', 'completed')->count();
                    $completionRates[$category->id] = [
                        'category' => $category,
                        'rate' => $completedCount > 0
                            ? round(($completedCount / $categorySteps) * 100, 1)
                            : 0,
                    ];
                }

                $scores = $progressRows
                    ->whereIn('type', ['quiz', 'tryout'])
                    ->whereNotNull('score')
                    ->pluck('score')
                    ->map(fn ($s) => (float) $s)
                    ->toArray();

                $quizScoresByCategory[$category->id] = [
                    'category' => $category,
                    'avg' => count($scores) > 0 ? round(array_sum($scores) / count($scores), 1) : null,
                ];
            }

            $avgCompletion = count($completionRates) > 0
                ? round(array_sum(array_column($completionRates, 'rate')) / count($completionRates), 1)
                : 0;

            $topCategory = ! empty($completionRates)
                ? collect($completionRates)->sortByDesc('rate')->first()
                : null;

            $weakestCategory = collect($quizScoresByCategory)
                ->filter(fn ($r) => $r['avg'] !== null)
                ->sortBy('avg')
                ->first();

            return [
                'plan' => $plan,
                'active_subscribers' => $activeSubscribers,
                'category_count' => $categoryCount,
                'total_steps' => $totalSteps,
                'avg_completion' => $avgCompletion,
                'top_category' => $topCategory,
                'weakest_category' => $weakestCategory,
            ];
        });

        $totalActiveSubscribers = Subscription::where('status', 'active')
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->count();

        return [
            'per_plan' => $perPlan,
            'total_plans' => Plan::active()->count(),
            'total_subscribers' => $totalActiveSubscribers,
            'total_steps' => Plan::active()->with('categories')->get()
                ->sum(fn ($p) => $p->categories->sum('total_steps')),
            'avg_completion' => $perPlan->avg('avg_completion') ?? 0,
        ];
    }
}
