<?php

namespace App\Livewire\Learning;

use App\Actions\Learning\GetLearningRoadmap;
use App\Actions\Learning\StartLearningItem;
use App\Enums\LearningPathType;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Roadmap Pembelajaran')]
class LearningRoadmap extends Component
{
    public int $categoryId;

    public array $roadmap = [];

    public function mount(int $categoryId): void
    {
        $this->categoryId = $categoryId;
        $this->roadmap = app(GetLearningRoadmap::class)->execute($categoryId, auth()->user());
    }

    public function openMateri(int $contentId): void
    {
        app(StartLearningItem::class)->execute(
            user: auth()->user(),
            type: LearningPathType::Materi,
            contentId: $contentId,
        );

        $this->redirect(route('learning.materi', $contentId), navigate: true);
    }

    public function openQuiz(int $quizId): void
    {
        app(StartLearningItem::class)->execute(
            user: auth()->user(),
            type: LearningPathType::Quiz,
            quizId: $quizId,
        );

        $this->redirect(route('user.quiz.pre-exam', $quizId), navigate: true);
    }

    public function openTryOut(int $quizId): void
    {
        app(StartLearningItem::class)->execute(
            user: auth()->user(),
            type: LearningPathType::TryOut,
            quizId: $quizId,
        );

        $this->redirect(route('user.quiz.pre-exam', $quizId), navigate: true);
    }

    public function goToHasil(): void
    {
        $this->redirect(route('learning.hasil', $this->categoryId), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.learning.learning-roadmap', [
            'roadmap' => $this->roadmap,
        ]);
    }
}
