<?php

namespace App\Livewire\Quiz;

use App\Enums\QuizAttemptStatus;
use App\Models\UserQuizAttempt;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

#[Layout('layouts.app')]
#[Title('Hasil Ujian')]
class ResultPage extends Component
{
    use Toast;

    public UserQuizAttempt $attempt;

    public function mount(UserQuizAttempt $attempt): void
    {
        abort_if($attempt->user_id !== auth()->id(), 403);

        // Safety net: if exam wasn't completed (e.g. direct URL visit), return to exam
        if ($attempt->status !== QuizAttemptStatus::Completed) {
            $this->redirect(route('user.quiz.exam', $attempt));

            return;
        }

        $this->attempt = $attempt;
    }

    public function render(): View
    {
        $totalQuestions = $this->attempt->quiz->questions()->count();
        $answers = $this->attempt->answers()->with('question')->get();
        $correctCount = $answers->where('is_correct', true)->count();
        $incorrectCount = $answers->where('is_correct', false)->count();
        $unansweredCount = $totalQuestions - $answers->count();

        return view('livewire.quiz.result-page', [
            'attempt' => $this->attempt,
            'correctCount' => $correctCount,
            'incorrectCount' => $incorrectCount,
            'unansweredCount' => $unansweredCount,
            'totalQuestions' => $totalQuestions,
        ]);
    }
}
