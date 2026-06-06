<?php

namespace App\Livewire\Quiz;

use App\Actions\Quiz\SaveAnswerAction;
use App\Actions\Quiz\SubmitAttemptAction;
use App\DTOs\Quiz\SaveAnswerData;
use App\Enums\QuizAttemptStatus;
use App\Models\UserQuizAttempt;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

#[Layout('layouts.app')]
#[Title('Ujian')]
class ExamEngine extends Component
{
    use Toast;

    public UserQuizAttempt $attempt;

    public int $currentQuestionId = 0;

    public string $activeTab = '';

    /** @var int[] Doubt-marked question IDs — in-memory, cleared on refresh */
    public array $doubtQuestionIds = [];

    public bool $isSubmitting = false;

    public function mount(UserQuizAttempt $attempt): void
    {
        abort_if($attempt->user_id !== auth()->id(), 403);

        if ($attempt->status === QuizAttemptStatus::Completed) {
            $this->redirect(route('user.quiz.result', $attempt));

            return;
        }

        $this->attempt = $attempt;

        $first = $attempt->quiz->questions()->orderBy('id')->first();
        $this->currentQuestionId = $first?->id ?? 0;

        $firstSubTest = $attempt->quiz->questions()
            ->whereNotNull('sub_test')
            ->value('sub_test');
        $this->activeTab = $firstSubTest ?? 'all';
    }

    public function saveAnswer(int $questionId, string $selectedOpt): void
    {
        app(SaveAnswerAction::class)->execute(
            new SaveAnswerData(
                attempt_id: $this->attempt->id,
                question_id: $questionId,
                selected_opt: $selectedOpt,
            )
        );

        $this->currentQuestionId = $questionId;
    }

    public function goToQuestion(int $questionId): void
    {
        $this->currentQuestionId = $questionId;
    }

    public function toggleDoubt(int $questionId): void
    {
        if (in_array($questionId, $this->doubtQuestionIds, true)) {
            $this->doubtQuestionIds = array_values(
                array_filter($this->doubtQuestionIds, fn ($id) => $id !== $questionId)
            );
        } else {
            $this->doubtQuestionIds[] = $questionId;
        }
    }

    public function submit(): void
    {
        $this->isSubmitting = true;

        app(SubmitAttemptAction::class)->execute($this->attempt);

        $this->redirect(route('user.quiz.result', $this->attempt), navigate: true);
    }

    public function render(): View
    {
        $questions = $this->attempt->quiz->questions()->orderBy('id')->get();

        $answers = $this->attempt->answers()->pluck('selected_opt', 'question_id');

        $currentQuestion = $questions->firstWhere('id', $this->currentQuestionId)
            ?? $questions->first();

        $endTime = $this->attempt->started_at
            ->addMinutes($this->attempt->quiz->duration_minutes);
        $remainingSeconds = max(0, (int) ($endTime->timestamp - now()->timestamp));

        $tabs = $questions->groupBy(fn ($q) => $q->sub_test?->value ?? 'all');

        return view('livewire.quiz.exam-engine', [
            'questions' => $questions,
            'answers' => $answers,
            'currentQuestion' => $currentQuestion,
            'remainingSeconds' => $remainingSeconds,
            'tabs' => $tabs,
        ]);
    }
}
