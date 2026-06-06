<?php

namespace App\Livewire\Quiz;

use App\Actions\Quiz\StartAttemptAction;
use App\DTOs\Quiz\StartAttemptData;
use App\Models\Quiz;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

#[Layout('layouts.app')]
#[Title('Sebelum Ujian')]
class PreExam extends Component
{
    use Toast;

    public Quiz $quiz;

    public function mount(Quiz $quiz): void
    {
        $this->quiz = $quiz;
    }

    public function startAttempt(): void
    {
        $attempt = app(StartAttemptAction::class)->execute(
            new StartAttemptData(
                user_id: auth()->id(),
                quiz_id: $this->quiz->id,
            )
        );

        $this->redirect(route('user.quiz.exam', $attempt), navigate: true);
    }

    public function render(): View
    {
        $subTestCounts = $this->quiz->questions()
            ->whereNotNull('sub_test')
            ->get()
            ->groupBy(fn ($q) => $q->sub_test?->value)
            ->map->count();

        return view('livewire.quiz.pre-exam', [
            'quiz' => $this->quiz,
            'subTestCounts' => $subTestCounts,
            'totalQuestions' => $this->quiz->questions()->count(),
        ]);
    }
}
