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
#[Title('Hasil & Pembahasan')]
class Result extends Component
{
    use Toast;

    public UserQuizAttempt $attempt;

    public function mount(UserQuizAttempt $attempt): void
    {
        abort_if($attempt->user_id !== auth()->id(), 403);

        if ($attempt->status !== QuizAttemptStatus::Completed) {
            $this->redirect(route('user.quiz.exam', $attempt));

            return;
        }

        $this->attempt = $attempt;
    }

    public function render(): View
    {
        $questions = $this->attempt->quiz->questions()->orderBy('id')->get();

        // Key by question_id for O(1) lookup in the blade loop
        $answersMap = $this->attempt->answers()->get()->keyBy('question_id');

        $correctCount = $answersMap->filter(fn ($a) => $a->is_correct)->count();
        $incorrectCount = $answersMap->filter(fn ($a) => ! $a->is_correct)->count();
        $unansweredCount = $questions->count() - $answersMap->count();

        return view('livewire.quiz.result', [
            'attempt' => $this->attempt,
            'questions' => $questions,
            'answersMap' => $answersMap,
            'correctCount' => $correctCount,
            'incorrectCount' => $incorrectCount,
            'unansweredCount' => $unansweredCount,
        ]);
    }
}
