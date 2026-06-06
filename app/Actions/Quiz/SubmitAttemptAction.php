<?php

namespace App\Actions\Quiz;

use App\Enums\QuizAttemptStatus;
use App\Models\UserQuizAnswer;
use App\Models\UserQuizAttempt;
use Illuminate\Support\Facades\DB;

class SubmitAttemptAction
{
    public function execute(UserQuizAttempt $attempt): void
    {
        DB::transaction(function () use ($attempt): void {
            $fresh = UserQuizAttempt::with(['quiz', 'quiz.questions'])
                ->lockForUpdate()
                ->findOrFail($attempt->id);

            // Idempotency: prevent double-submit recalculation
            if ($fresh->status === QuizAttemptStatus::Completed) {
                return;
            }

            // Server-authoritative time check (10-second network grace).
            // Even when elapsed > allowedSeconds (timeout), we still score whatever exists.
            // The client timer is display-only; the server always determines finality.
            $elapsed = (int) $fresh->started_at->diffInSeconds(now());
            $allowedSeconds = ($fresh->quiz->duration_minutes * 60) + 10;
            // $isTimeout = $elapsed > $allowedSeconds; — reserved for future audit logging

            // Load answers with their parent questions for comparison
            $answers = $fresh->answers()->with('question')->get();

            // Partition into correct/incorrect for two batch UPDATEs (avoids N individual saves)
            $correctIds = $answers->filter(
                fn ($a) => $a->selected_opt !== null
                    && $a->selected_opt === $a->question->correct_opt
            )->pluck('id');

            $incorrectIds = $answers->pluck('id')->diff($correctIds);

            if ($correctIds->isNotEmpty()) {
                UserQuizAnswer::whereIn('id', $correctIds)->update(['is_correct' => true]);
            }

            if ($incorrectIds->isNotEmpty()) {
                UserQuizAnswer::whereIn('id', $incorrectIds)->update(['is_correct' => false]);
            }

            // Score = (correct / total questions in quiz) × 100, rounded to 2 decimal places
            $totalQuestions = $fresh->quiz->questions->count();
            $correctCount = $correctIds->count();
            $score = $totalQuestions > 0
                ? round(($correctCount / $totalQuestions) * 100, 2)
                : 0.00;

            $fresh->update([
                'status' => QuizAttemptStatus::Completed,
                'score' => $score,
                'completed_at' => now(),
            ]);
        });
    }
}
