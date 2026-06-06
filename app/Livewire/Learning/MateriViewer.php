<?php

namespace App\Livewire\Learning;

use App\Actions\Learning\MarkMateriAsComplete;
use App\Actions\Learning\StartLearningItem;
use App\Enums\LearningPathType;
use App\Models\Content;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

#[Layout('layouts.app')]
#[Title('Materi')]
class MateriViewer extends Component
{
    use Toast;

    public Content $content;

    public bool $isCompleted = false;

    public function mount(int $contentId): void
    {
        $this->content = Content::with('category')->findOrFail($contentId);

        app(StartLearningItem::class)->execute(
            user: auth()->user(),
            type: LearningPathType::Materi,
            contentId: $contentId,
        );

        $progress = auth()->user()
            ->learningProgress()
            ->where('type', 'materi')
            ->where('content_id', $contentId)
            ->first();

        $this->isCompleted = $progress?->status?->value === 'completed';
    }

    public function markComplete(): void
    {
        app(MarkMateriAsComplete::class)->execute(auth()->user(), $this->content->id);

        $this->isCompleted = true;
        $this->success('Materi berhasil diselesaikan!');
    }

    public function goBack(): void
    {
        $categoryId = $this->content->category_id;
        $this->redirect(route('learning.roadmap', $categoryId), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.learning.materi-viewer');
    }
}
