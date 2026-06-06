<?php

namespace App\Livewire\Admin;

use App\Actions\Content\CreateContentAction;
use App\Actions\Content\DeleteContentAction;
use App\Actions\Content\UpdateContentAction;
use App\DTOs\Content\ContentData;
use App\Enums\ContentType;
use App\Models\Category;
use App\Models\Content;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Mary\Traits\Toast;

#[Layout('layouts.app')]
#[Title('Content Management')]
class ContentManager extends Component
{
    use Toast, WithFileUploads, WithPagination;

    #[Url(history: true)]
    public string $search = '';

    #[Url(history: true)]
    public string $filterType = '';

    public bool $modalOpen = false;

    public bool $deleteModalOpen = false;

    public ?int $editingContentId = null;

    public ?int $contentToDeleteId = null;

    public string $title = '';

    public int|string $category_id = '';

    public string $type = 'video_url';

    public string $source_url = '';

    public mixed $file_upload = null;

    public ?string $existing_file = null;

    public bool $is_free_trial = false;

    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:3|max:255',
            'category_id' => 'required|integer|exists:categories,id',
            'type' => 'required|in:video_url,pdf,word',
            'is_free_trial' => 'boolean',
            'source_url' => $this->type === 'video_url' ? 'required|url' : 'nullable',
            'file_upload' => in_array($this->type, ['pdf', 'word'])
                ? ($this->editingContentId
                    ? 'nullable|file|mimes:pdf,doc,docx|max:10240'
                    : 'required|file|mimes:pdf,doc,docx|max:10240')
                : 'nullable',
        ];
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterType(): void
    {
        $this->resetPage();
    }

    public function updatedType(): void
    {
        $this->reset(['source_url', 'file_upload', 'existing_file']);
    }

    public function create(): void
    {
        $this->reset(['title', 'category_id', 'source_url', 'file_upload', 'existing_file', 'is_free_trial', 'editingContentId']);
        $this->type = 'video_url';
        $this->modalOpen = true;
    }

    public function edit(Content $content): void
    {
        $this->editingContentId = $content->id;
        $this->title = $content->title;
        $this->category_id = $content->category_id;
        $this->type = $content->type->value;
        $this->is_free_trial = $content->is_free_trial;
        $this->source_url = $content->type === ContentType::VideoUrl ? ($content->source_url ?? '') : '';
        $this->existing_file = $content->type !== ContentType::VideoUrl ? $content->source_url : null;
        $this->file_upload = null;
        $this->modalOpen = true;
    }

    public function save(): void
    {
        $this->validate();

        $dto = new ContentData(
            title: $this->title,
            category_id: (int) $this->category_id,
            type: $this->type,
            source_url: $this->type === 'video_url' ? $this->source_url : null,
            file_upload: $this->file_upload,
            is_free_trial: $this->is_free_trial,
        );

        if ($this->editingContentId) {
            $content = Content::find($this->editingContentId);
            app(UpdateContentAction::class)->execute($content, $dto);
            $this->success('Content updated.');
        } else {
            app(CreateContentAction::class)->execute($dto);
            $this->success('Content created.');
        }

        $this->modalOpen = false;
    }

    public function confirmDelete(int $id): void
    {
        $this->contentToDeleteId = $id;
        $this->deleteModalOpen = true;
    }

    public function delete(): void
    {
        if ($this->contentToDeleteId) {
            $content = Content::find($this->contentToDeleteId);
            app(DeleteContentAction::class)->execute($content);
            $this->success('Content deleted.');
        }
        $this->deleteModalOpen = false;
    }

    public function render(): View
    {
        $contents = Content::query()
            ->with('category')
            ->when($this->search, fn ($q) => $q->where('title', 'like', '%'.$this->search.'%'))
            ->when($this->filterType, fn ($q) => $q->where('type', $this->filterType))
            ->latest()
            ->paginate(15);

        $categoryOptions = Category::query()
            ->whereNull('parent_id')
            ->with('children')
            ->get()
            ->flatMap(fn ($cat) => collect([['id' => $cat->id, 'name' => $cat->name]])
                ->merge($cat->children->map(fn ($c) => ['id' => $c->id, 'name' => '— '.$c->name]))
            )
            ->values()
            ->toArray();

        $typeOptions = [
            ['id' => 'video_url', 'name' => 'Video URL'],
            ['id' => 'pdf', 'name' => 'PDF'],
            ['id' => 'word', 'name' => 'Word'],
        ];

        return view('livewire.admin.content-manager', [
            'contents' => $contents,
            'categoryOptions' => $categoryOptions,
            'typeOptions' => $typeOptions,
        ]);
    }
}
