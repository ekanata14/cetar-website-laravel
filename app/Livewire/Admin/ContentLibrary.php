<?php

namespace App\Livewire\Admin;

use App\Actions\Category\CreateCategoryAction;
use App\Actions\Category\DeleteCategoryAction;
use App\Actions\Category\UpdateCategoryAction;
use App\Actions\Content\CreateContentAction;
use App\Actions\Content\DeleteContentAction;
use App\Actions\Content\UpdateContentAction;
use App\Actions\Quiz\CreateQuizAction;
use App\Actions\Quiz\DeleteQuizAction;
use App\Actions\Quiz\UpdateQuizAction;
use App\DTOs\Category\CategoryData;
use App\DTOs\Content\ContentData;
use App\DTOs\Quiz\QuizData;
use App\Models\Category;
use App\Models\Content;
use App\Models\Plan;
use App\Models\Quiz;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Mary\Traits\Toast;

#[Layout('layouts.app')]
#[Title('Library Konten')]
class ContentLibrary extends Component
{
    use Toast, WithFileUploads, WithPagination;

    #[Url(history: true)]
    public string $activeTab = 'categories';

    #[Url(history: true)]
    public string $search = '';

    public string $typeFilter = 'all';

    public string $planFilter = 'all';

    public bool $showModal = false;

    public bool $showDeleteModal = false;

    public ?int $editingItemId = null;

    public ?int $deletingItemId = null;

    public string $deletingType = '';

    // Category form
    public string $catName = '';

    public string $catSlug = '';

    public ?int $catParentId = null;

    public ?int $catPlanId = null;

    public string $catDescription = '';

    public string $catIcon = '';

    public bool $catIsPublished = false;

    // Content form
    public string $contentTitle = '';

    public int|string $contentCategoryId = '';

    public string $contentType = 'video_url';

    public string $contentSourceUrl = '';

    public mixed $contentFile = null;

    public bool $contentIsFreeTrial = false;

    // Quiz form
    public string $quizTitle = '';

    public int|string $quizCategoryId = '';

    public int $quizDuration = 60;

    public bool $quizIsFreeTrial = false;

    public function updatedActiveTab(): void
    {
        $this->search = '';
        $this->typeFilter = 'all';
        $this->planFilter = 'all';
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCatName(): void
    {
        if (! $this->editingItemId) {
            $this->catSlug = Str::slug($this->catName);
        }
    }

    public function openCreateModal(): void
    {
        $this->editingItemId = null;
        $this->resetFormFields();
        $this->showModal = true;
    }

    public function openEditModal(int $id): void
    {
        $this->editingItemId = $id;
        $this->loadForEdit($id);
        $this->showModal = true;
    }

    private function loadForEdit(int $id): void
    {
        if ($this->activeTab === 'categories') {
            $item = Category::findOrFail($id);
            $this->catName = $item->name;
            $this->catSlug = $item->slug;
            $this->catParentId = $item->parent_id;
            $this->catPlanId = $item->plan_id;
            $this->catDescription = $item->description ?? '';
            $this->catIcon = $item->icon ?? '';
            $this->catIsPublished = $item->is_published;
        } elseif ($this->activeTab === 'contents') {
            $item = Content::findOrFail($id);
            $this->contentTitle = $item->title;
            $this->contentCategoryId = $item->category_id;
            $this->contentType = $item->type->value;
            $this->contentSourceUrl = $item->source_url ?? '';
            $this->contentIsFreeTrial = $item->is_free_trial;
        } else {
            $item = Quiz::findOrFail($id);
            $this->quizTitle = $item->title;
            $this->quizCategoryId = $item->category_id;
            $this->quizDuration = $item->duration_minutes;
            $this->quizIsFreeTrial = $item->is_free_trial;
        }
    }

    public function saveItem(): void
    {
        match ($this->activeTab) {
            'categories' => $this->saveCategory(),
            'contents' => $this->saveContent(),
            'quizzes' => $this->saveQuiz(),
        };
    }

    private function saveCategory(): void
    {
        $this->validate([
            'catName' => 'required|string|min:2|max:255',
            'catSlug' => 'required|string|max:255|unique:categories,slug,'.($this->editingItemId ?? 'NULL'),
        ]);

        $data = new CategoryData(
            name: $this->catName,
            slug: $this->catSlug,
            parent_id: $this->catParentId,
        );

        $extraAttrs = [
            'plan_id' => $this->catPlanId ?: null,
            'description' => $this->catDescription ?: null,
            'icon' => $this->catIcon ?: null,
            'is_published' => $this->catIsPublished,
        ];

        if ($this->editingItemId) {
            $cat = Category::findOrFail($this->editingItemId);
            app(UpdateCategoryAction::class)->execute($cat, $data);
            $cat->update($extraAttrs);
            $this->success('Kategori berhasil diperbarui.');
        } else {
            $cat = app(CreateCategoryAction::class)->execute($data);
            $cat->update($extraAttrs);
            $this->success('Kategori berhasil ditambahkan.');
        }

        $this->showModal = false;
        $this->resetFormFields();
    }

    private function saveContent(): void
    {
        $this->validate([
            'contentTitle' => 'required|string|min:3|max:255',
            'contentCategoryId' => 'required|integer|exists:categories,id',
            'contentType' => 'required|in:video_url,pdf,word',
            'contentSourceUrl' => $this->contentType === 'video_url' ? 'required|url' : 'nullable',
            'contentFile' => in_array($this->contentType, ['pdf', 'word'])
                ? ($this->editingItemId ? 'nullable|file|mimes:pdf,doc,docx|max:10240' : 'required|file|mimes:pdf,doc,docx|max:10240')
                : 'nullable',
        ]);

        $data = new ContentData(
            title: $this->contentTitle,
            category_id: (int) $this->contentCategoryId,
            type: $this->contentType,
            source_url: $this->contentSourceUrl ?: null,
            file_upload: $this->contentFile,
            is_free_trial: $this->contentIsFreeTrial,
        );

        if ($this->editingItemId) {
            $content = Content::findOrFail($this->editingItemId);
            app(UpdateContentAction::class)->execute($content, $data);
            $this->success('Konten berhasil diperbarui.');
        } else {
            app(CreateContentAction::class)->execute($data);
            $this->success('Konten berhasil ditambahkan.');
        }

        $this->showModal = false;
        $this->resetFormFields();
    }

    private function saveQuiz(): void
    {
        $this->validate([
            'quizTitle' => 'required|string|min:3|max:255',
            'quizCategoryId' => 'required|integer|exists:categories,id',
            'quizDuration' => 'required|integer|min:1|max:300',
        ]);

        $data = new QuizData(
            title: $this->quizTitle,
            category_id: (int) $this->quizCategoryId,
            duration_minutes: $this->quizDuration,
            is_free_trial: $this->quizIsFreeTrial,
        );

        if ($this->editingItemId) {
            $quiz = Quiz::findOrFail($this->editingItemId);
            app(UpdateQuizAction::class)->execute($quiz, $data);
            $this->success('Quiz berhasil diperbarui.');
        } else {
            app(CreateQuizAction::class)->execute($data);
            $this->success('Quiz berhasil ditambahkan.');
        }

        $this->showModal = false;
        $this->resetFormFields();
    }

    public function confirmDelete(string $type, int $id): void
    {
        $this->deletingType = $type;
        $this->deletingItemId = $id;
        $this->showDeleteModal = true;
    }

    public function deleteItem(): void
    {
        try {
            match ($this->deletingType) {
                'category' => app(DeleteCategoryAction::class)->execute(Category::findOrFail($this->deletingItemId)),
                'content' => app(DeleteContentAction::class)->execute(Content::findOrFail($this->deletingItemId)),
                'quiz' => app(DeleteQuizAction::class)->execute(Quiz::findOrFail($this->deletingItemId)),
            };
            $this->success('Item berhasil dihapus.');
        } catch (\Exception $e) {
            $this->error($e->getMessage());
        }

        $this->showDeleteModal = false;
        $this->deletingItemId = null;
    }

    public function togglePublished(int $categoryId): void
    {
        $cat = Category::findOrFail($categoryId);
        $cat->update(['is_published' => ! $cat->is_published]);
    }

    private function resetFormFields(): void
    {
        $this->catName = '';
        $this->catSlug = '';
        $this->catParentId = null;
        $this->catPlanId = null;
        $this->catDescription = '';
        $this->catIcon = '';
        $this->catIsPublished = false;

        $this->contentTitle = '';
        $this->contentCategoryId = '';
        $this->contentType = 'video_url';
        $this->contentSourceUrl = '';
        $this->contentFile = null;
        $this->contentIsFreeTrial = false;

        $this->quizTitle = '';
        $this->quizCategoryId = '';
        $this->quizDuration = 60;
        $this->quizIsFreeTrial = false;
    }

    public function render(): View
    {
        $data = match ($this->activeTab) {
            'categories' => $this->loadCategories(),
            'contents' => $this->loadContents(),
            'quizzes' => $this->loadQuizzes(),
            default => collect(),
        };

        $allCategories = Category::orderBy('name')->get(['id', 'name', 'parent_id']);
        $allPlans = Plan::active()->ordered()->get(['id', 'name']);

        return view('livewire.admin.content-library', [
            'items' => $data,
            'allCategories' => $allCategories,
            'allPlans' => $allPlans,
        ]);
    }

    private function loadCategories()
    {
        return Category::with(['parent', 'plan'])
            ->withCount('learningPaths')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->when($this->planFilter !== 'all', fn ($q) => $q->where('plan_id', $this->planFilter))
            ->orderBy('parent_id')->orderBy('order')->orderBy('name')
            ->paginate(15);
    }

    private function loadContents()
    {
        return Content::with('category')
            ->when($this->search, fn ($q) => $q->where('title', 'like', "%{$this->search}%"))
            ->when($this->typeFilter !== 'all', fn ($q) => $q->where('type', $this->typeFilter))
            ->latest()->paginate(15);
    }

    private function loadQuizzes()
    {
        return Quiz::with('category')->withCount('questions')
            ->when($this->search, fn ($q) => $q->where('title', 'like', "%{$this->search}%"))
            ->latest()->paginate(15);
    }
}
