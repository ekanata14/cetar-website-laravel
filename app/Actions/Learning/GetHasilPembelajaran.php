<?php

namespace App\Actions\Learning;

use App\Enums\LearningProgressStatus;
use App\Models\Category;
use App\Models\User;

class GetHasilPembelajaran
{
    public function execute(int $categoryId, User $user): array
    {
        $category = Category::with([
            'learningPaths.content',
            'learningPaths.quiz',
        ])->findOrFail($categoryId);

        $steps = $category->learningPaths;

        $materiSteps = $steps->where('type.value', 'materi');
        $quizSteps = $steps->whereIn('type.value', ['quiz']);
        $tryoutSteps = $steps->where('type.value', 'tryout');

        $totalMateri = $materiSteps->count();
        $totalQuiz = $quizSteps->count();
        $totalTryout = $tryoutSteps->count();
        $totalSteps = $steps->count();

        $completedMateri = 0;
        $completedQuiz = 0;
        $completedTryout = 0;
        $quizScores = [];
        $tryoutScores = [];
        $weakAreas = [];

        foreach ($steps as $path) {
            $typeValue = $path->type->value;

            if ($typeValue === 'materi' && $path->content_id) {
                $progress = $user->learningProgress()
                    ->where('type', 'materi')
                    ->where('content_id', $path->content_id)
                    ->first();

                if ($progress && $progress->status === LearningProgressStatus::Completed) {
                    $completedMateri++;
                }
            } elseif (in_array($typeValue, ['quiz', 'tryout']) && $path->quiz_id) {
                $progress = $user->learningProgress()
                    ->where('type', $typeValue)
                    ->where('quiz_id', $path->quiz_id)
                    ->first();

                if ($progress && $progress->status === LearningProgressStatus::Completed) {
                    if ($typeValue === 'quiz') {
                        $completedQuiz++;
                        $quizScores[] = (float) $progress->score;
                    } else {
                        $completedTryout++;
                        $tryoutScores[] = (float) $progress->score;
                    }
                }

                if ($progress && $progress->score !== null && $progress->score < 60) {
                    $weakAreas[] = [
                        'path' => $path,
                        'score' => $progress->score,
                    ];
                }
            }
        }

        $avgQuizScore = count($quizScores) > 0 ? round(array_sum($quizScores) / count($quizScores), 1) : null;
        $avgTryoutScore = count($tryoutScores) > 0 ? round(array_sum($tryoutScores) / count($tryoutScores), 1) : null;
        $bestTryoutScore = count($tryoutScores) > 0 ? max($tryoutScores) : null;

        $completedTotal = $completedMateri + $completedQuiz + $completedTryout;
        $overallPct = $totalSteps > 0
            ? min(100, (int) round(($completedTotal / $totalSteps) * 100))
            : 0;

        $completionStatus = match (true) {
            $completedTotal === 0 => 'not_started',
            $completedTotal >= $totalSteps => 'completed',
            default => 'in_progress',
        };

        return [
            'category' => $category,
            'total_materi' => $totalMateri,
            'completed_materi' => $completedMateri,
            'total_quiz' => $totalQuiz,
            'completed_quiz' => $completedQuiz,
            'avg_quiz_score' => $avgQuizScore,
            'total_tryout' => $totalTryout,
            'completed_tryout' => $completedTryout,
            'avg_tryout_score' => $avgTryoutScore,
            'best_tryout_score' => $bestTryoutScore,
            'overall_progress_pct' => $overallPct,
            'weak_areas' => $weakAreas,
            'completion_status' => $completionStatus,
        ];
    }
}
