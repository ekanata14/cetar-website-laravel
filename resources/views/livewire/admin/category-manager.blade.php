<div>
    {{-- HEADER --}}
    <x-header title="{{ __('Category Management') }}" subtitle="{{ __('Manage content categories and subcategories') }}" separator progress-indicator>
        <x-slot:actions>
            <x-button label="{{ __('Add Category') }}" icon="o-plus" wire:click="create"
                class="btn bg-[#F97316] hover:bg-orange-600 text-white border-[#F97316] rounded-md" />
        </x-slot:actions>
    </x-header>

    {{-- FILTER BAR --}}
    <div class="flex items-center gap-4 mb-6">
        <x-input placeholder="{{ __('Search categories...') }}" wire:model.live.debounce="search"
            icon="o-magnifying-glass" class="max-w-xs" />
    </div>

    {{-- TABLE CARD --}}
    <x-card class="bg-base-100 shadow-sm rounded-xl">
        <div class="overflow-x-auto">
            <table class="table table-zebra">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Slug') }}</th>
                        <th>{{ __('Parent') }}</th>
                        <th>{{ __('Created') }}</th>
                        <th class="text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr wire:key="{{ $category->id }}">
                            <th>{{ $loop->iteration + ($categories->firstItem() - 1) }}</th>
                            <td>
                                <div class="font-semibold">{{ $category->name }}</div>
                            </td>
                            <td>
                                <span class="text-xs text-gray-500 font-mono">{{ $category->slug }}</span>
                            </td>
                            <td>
                                @if ($category->parent)
                                    <span class="badge badge-ghost badge-sm">{{ $category->parent->name }}</span>
                                @else
                                    <span class="text-gray-400 text-sm">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="text-xs text-gray-500">{{ $category->created_at->format('d M Y') }}</span>
                            </td>
                            <td class="text-right">
                                <x-button icon="o-pencil-square" wire:click="edit({{ $category->id }})"
                                    class="btn-sm btn-ghost text-blue-500" tooltip="{{ __('Edit') }}" />
                                <x-button icon="o-trash" wire:click="confirmDelete({{ $category->id }})"
                                    class="btn-sm btn-ghost text-red-500" tooltip="{{ __('Delete') }}" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-10 text-gray-500">
                                {{ __('No categories found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $categories->links() }}</div>
    </x-card>

    {{-- CREATE / EDIT MODAL --}}
    <x-modal wire:model="modalOpen" :title="$editingCategoryId ? __('Edit Category') : __('Add Category')" separator>
        <x-form wire:submit="save">
            <x-input label="{{ __('Name') }}" wire:model.live="name" icon="o-tag"
                placeholder="{{ __('e.g. CPNS, TWK, Nasionalisme') }}" />

            <x-input label="{{ __('Slug') }}" wire:model="slug" icon="o-link"
                placeholder="{{ __('auto-generated from name') }}"
                hint="{{ __('Unique URL identifier') }}" />

            <x-select
                label="{{ __('Parent Category') }}"
                wire:model="parent_id"
                :options="$parentOptions"
                placeholder="{{ __('No parent (root category)') }}"
                icon="o-folder"
                hint="{{ __('Leave empty to create a root category') }}" />

            <x-slot:actions>
                <x-button label="{{ __('Cancel') }}" @click="$wire.modalOpen = false" />
                <x-button label="{{ __('Save') }}" type="submit" spinner="save"
                    class="btn bg-[#F97316] hover:bg-orange-600 text-white border-[#F97316] rounded-md" />
            </x-slot:actions>
        </x-form>
    </x-modal>

    {{-- DELETE CONFIRM MODAL --}}
    <x-modal-confirm wire:model="deleteModalOpen"
        title="{{ __('Delete Category?') }}"
        text="{{ __('This will permanently delete the category. Categories with subcategories cannot be deleted.') }}"
        confirm-text="{{ __('Yes, Delete') }}"
        method="delete" />
</div>
