<?php

namespace App\Livewire\Admin;

use App\Actions\Admin\CreateLearningPath;
use App\Actions\Admin\DeleteLearningPath;
use App\Actions\Admin\ReorderLearningPaths;
use App\Actions\Admin\UpdateLearningPath;
use App\DTOs\Admin\LearningPathData;
use App\Models\Category;
use App\Models\Content;
use App\Models\LearningPath;
use App\Models\Plan;
use App\Models\Quiz;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

#[Layout('layouts.app')]
#[Title('Roadmap Builder')]
class RoadmapBuilder extends Component
{
    use Toast;

    public int $planId;

    public ?Plan $plan = null;

    public ?Category $selectedCategory = null;

    public array $roadmapSteps = [];

    public bool $showStepModal = false;

    public ?int $editingStepId = null;

    public bool $showDeleteConfirm = false;

    public ?int $deletingStepId = null;

    public string $deleteWarning = '';

    public array $stepForm = [
        'title' => '',
        'description' => '',
        'type' => 'materi',
        'content_id' => null,
        'quiz_id' => null,
        'order' => 0,
        'is_free_trial' => false,
    ];

    public array $availableContents = [];

    public array $availableQuizzes = [];

    public function mount(int $planId): void
    {
        $this->planId = $planId;
        $this->plan = Plan::with('categories')->findOrFail($planId);
    }

    public function selectCategory(int $categoryId): void
    {
        $this->selectedCategory = Category::findOrFail($categoryId);
        $this->loadSteps();
    }

    private function loadSteps(): void
    {
        $this->roadmapSteps = LearningPath::with(['content', 'quiz.questions'])
            ->where('category_id', $this->selectedCategory->id)
            ->orderBy('order')
            ->get()
            ->toArray();
    }

    public function openAddStep(string $type = 'materi'): void
    {
        $this->editingStepId = null;
        $this->stepForm = [
            'title' => '',
            'description' => '',
            'type' => $type,
            'content_id' => null,
            'quiz_id' => null,
            'order' => count($this->roadmapSteps) + 1,
            'is_free_trial' => false,
        ];
        $this->loadDropdowns($type);
        $this->showStepModal = true;
    }

    public function openEditStep(int $stepId): void
    {
        $step = LearningPath::findOrFail($stepId);
        $this->editingStepId = $stepId;
        $this->stepForm = [
            'title' => $step->title,
            'description' => $step->description ?? '',
            'type' => $step->type->value,
            'content_id' => $step->content_id,
            'quiz_id' => $step->quiz_id,
            'order' => $step->order,
            'is_free_trial' => $step->is_free_trial,
        ];
        $this->loadDropdowns($step->type->value);
        $this->showStepModal = true;
    }

    private function loadDropdowns(string $type): void
    {
        if ($type === 'materi') {
            $this->availableContents = Content::orderBy('title')
                ->get(['id', 'title', 'type'])
                ->map(fn ($c) => ['id' => $c->id, 'name' => $c->title.' ('.$c->type->value.')'])
                ->toArray();
        } else {
            $this->availableQuizzes = Quiz::withCount('questions')
                ->orderBy('title')
                ->get()
                ->map(fn ($q) => [
                    'id' => $q->id,
                    'name' => $q->title.' — '.$q->questions_count.' soal, '.$q->duration_minutes.' mnt',
                ])
                ->toArray();
        }
    }

    public function updatedStepFormType(string $type): void
    {
        $this->stepForm['content_id'] = null;
        $this->stepForm['quiz_id'] = null;
        $this->loadDropdowns($type);
    }

    public function saveStep(): void
    {
        if (! $this->selectedCategory) {
            return;
        }

        $this->validate([
            'stepForm.title' => 'required|string|min:2|max:255',
            'stepForm.type' => 'required|in:materi,quiz,tryout',
        ], ['stepForm.title.required' => 'Judul langkah wajib diisi.']);

        try {
            $data = new LearningPathData(
                category_id: $this->selectedCategory->id,
                title: $this->stepForm['title'],
                type: $this->stepForm['type'],
                description: $this->stepForm['description'] ?: null,
                content_id: $this->stepForm['content_id'] ? (int) $this->stepForm['content_id'] : null,
                quiz_id: $this->stepForm['quiz_id'] ? (int) $this->stepForm['quiz_id'] : null,
                order: (int) $this->stepForm['order'],
                is_free_trial: (bool) $this->stepForm['is_free_trial'],
            );

            if ($this->editingStepId) {
                $path = LearningPath::findOrFail($this->editingStepId);
                app(UpdateLearningPath::class)->execute($path, $data);
                $this->success('Langkah berhasil diperbarui.');
            } else {
                app(CreateLearningPath::class)->execute($data);
                $this->success('Langkah berhasil ditambahkan.');
            }

            $this->showStepModal = false;
            $this->loadSteps();
        } catch (ValidationException $e) {
            $this->addError('stepForm', collect($e->errors())->flatten()->first());
        }
    }

    public function deleteStep(int $stepId, bool $force = false): void
    {
        $path = LearningPath::findOrFail($stepId);
        $result = app(DeleteLearningPath::class)->execute($path, $force);

        if ($result['blocked']) {
            $this->deletingStepId = $stepId;
            $this->deleteWarning = $result['message'];
            $this->showDeleteConfirm = true;

            return;
        }

        $this->showDeleteConfirm = false;
        $this->loadSteps();
        $this->success('Langkah berhasil dihapus.');
    }

    public function forceDeleteStep(): void
    {
        if ($this->deletingStepId) {
            $this->deleteStep($this->deletingStepId, force: true);
        }
    }

    public function toggleFreeTrial(int $stepId): void
    {
        $path = LearningPath::findOrFail($stepId);
        $path->update(['is_free_trial' => ! $path->is_free_trial]);
        $this->loadSteps();
    }

    public function reorderSteps(array $orderedIds): void
    {
        app(ReorderLearningPaths::class)->execute($orderedIds);
        $this->loadSteps();
    }

    public function render(): View
    {
        $categories = $this->plan
            ? Category::where('plan_id', $this->planId)
                ->withCount('learningPaths')
                ->orderBy('order')
                ->get()
            : collect();

        return view('livewire.admin.roadmap-builder', [
            'categories' => $categories,
        ]);
    }
}
