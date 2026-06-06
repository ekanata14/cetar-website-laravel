<?php

namespace App\Livewire\Admin;

use App\Actions\Category\CreateCategoryAction;
use App\Actions\Category\DeleteCategoryAction;
use App\Actions\Category\UpdateCategoryAction;
use App\DTOs\Category\CategoryData;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

#[Layout('layouts.app')]
#[Title('Category Management')]
class CategoryManager extends Component
{
    use Toast, WithPagination;

    #[Url(history: true)]
    public string $search = '';

    public bool $modalOpen = false;

    public bool $deleteModalOpen = false;

    public ?int $editingCategoryId = null;

    public ?int $categoryToDeleteId = null;

    public string $name = '';

    public string $slug = '';

    public ?int $parent_id = null;

    protected function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,'.($this->editingCategoryId ?? 'NULL'),
            'parent_id' => 'nullable|integer|exists:categories,id',
        ];
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedName(): void
    {
        if (! $this->editingCategoryId) {
            $this->slug = Str::slug($this->name);
        }
    }

    public function create(): void
    {
        $this->reset(['name', 'slug', 'parent_id', 'editingCategoryId']);
        $this->modalOpen = true;
    }

    public function edit(Category $category): void
    {
        $this->editingCategoryId = $category->id;
        $this->name = $category->name;
        $this->slug = $category->slug;
        $this->parent_id = $category->parent_id;
        $this->modalOpen = true;
    }

    public function save(): void
    {
        $this->validate();

        $dto = new CategoryData(
            name: $this->name,
            slug: $this->slug,
            parent_id: $this->parent_id,
        );

        if ($this->editingCategoryId) {
            $category = Category::find($this->editingCategoryId);
            app(UpdateCategoryAction::class)->execute($category, $dto);
            $this->success('Category updated.');
        } else {
            app(CreateCategoryAction::class)->execute($dto);
            $this->success('Category created.');
        }

        $this->modalOpen = false;
    }

    public function confirmDelete(int $id): void
    {
        $this->categoryToDeleteId = $id;
        $this->deleteModalOpen = true;
    }

    public function delete(): void
    {
        if ($this->categoryToDeleteId) {
            $category = Category::find($this->categoryToDeleteId);
            try {
                app(DeleteCategoryAction::class)->execute($category);
                $this->success('Category deleted.');
            } catch (\Exception $e) {
                $this->error($e->getMessage());
            }
        }
        $this->deleteModalOpen = false;
    }

    public function render(): View
    {
        $categories = Category::query()
            ->with('parent')
            ->when($this->search, fn ($q) => $q->where('name', 'like', '%'.$this->search.'%')
                ->orWhere('slug', 'like', '%'.$this->search.'%'))
            ->orderByRaw('COALESCE(parent_id, id)')
            ->orderBy('parent_id')
            ->paginate(15);

        $parentOptions = Category::query()
            ->whereNull('parent_id')
            ->when($this->editingCategoryId, fn ($q) => $q->where('id', '!=', $this->editingCategoryId))
            ->with(['children' => fn ($q) => $q->where('id', '!=', $this->editingCategoryId ?? 0)])
            ->get()
            ->flatMap(fn ($cat) => collect([['id' => $cat->id, 'name' => $cat->name]])
                ->merge($cat->children->map(fn ($c) => ['id' => $c->id, 'name' => '— '.$c->name]))
            )
            ->values()
            ->toArray();

        return view('livewire.admin.category-manager', [
            'categories' => $categories,
            'parentOptions' => $parentOptions,
        ]);
    }
}
