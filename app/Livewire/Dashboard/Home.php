<?php

namespace App\Livewire\Dashboard;

use App\Enums\QuizAttemptStatus;
use App\Models\Quiz;
use App\Models\UserLearningProgress;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard')]
class Home extends Component
{
    public function render(): View
    {
        $quizzes = Quiz::with('category')->withCount('questions')->orderBy('id')->get();

        $completedAttempts = auth()->user()
            ->quizAttempts()
            ->where('status', QuizAttemptStatus::Completed)
            ->orderByDesc('completed_at')
            ->get()
            ->keyBy('quiz_id');

        $recentProgress = UserLearningProgress::with(['content.category', 'quiz.category'])
            ->where('user_id', auth()->id())
            ->whereIn('status', ['in_progress', 'completed'])
            ->orderByDesc('last_accessed_at')
            ->limit(2)
            ->get();

        return view('livewire.dashboard.home', [
            'quizzes' => $quizzes,
            'completedAttempts' => $completedAttempts,
            'recentProgress' => $recentProgress,
        ]);
    }
}
