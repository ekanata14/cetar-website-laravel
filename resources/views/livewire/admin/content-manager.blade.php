<div>
    {{-- HEADER --}}
    <x-header title="{{ __('Content Management') }}" subtitle="{{ __('Manage videos, PDFs, and Word documents') }}" separator progress-indicator>
        <x-slot:actions>
            <x-button label="{{ __('Add Content') }}" icon="o-plus" wire:click="create"
                class="btn bg-[#F97316] hover:bg-orange-600 text-white border-[#F97316] rounded-md" />
        </x-slot:actions>
    </x-header>

    {{-- FILTER BAR --}}
    <div class="flex items-center gap-4 mb-6">
        <x-input placeholder="{{ __('Search content...') }}" wire:model.live.debounce="search"
            icon="o-magnifying-glass" class="max-w-xs" />

        <x-select wire:model.live="filterType" :options="[
            ['id' => '', 'name' => __('All Types')],
            ['id' => 'video_url', 'name' => 'Video URL'],
            ['id' => 'pdf', 'name' => 'PDF'],
            ['id' => 'word', 'name' => 'Word'],
        ]" icon="o-funnel" class="max-w-xs" />
    </div>

    {{-- TABLE CARD --}}
    <x-card class="bg-base-100 shadow-sm rounded-xl">
        <div class="overflow-x-auto">
            <table class="table table-zebra">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Title') }}</th>
                        <th>{{ __('Category') }}</th>
                        <th>{{ __('Type') }}</th>
                        <th>{{ __('Free Trial') }}</th>
                        <th>{{ __('Created') }}</th>
                        <th class="text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contents as $content)
                        <tr wire:key="{{ $content->id }}">
                            <th>{{ $loop->iteration + ($contents->firstItem() - 1) }}</th>
                            <td>
                                <div class="font-semibold max-w-[200px] truncate">{{ $content->title }}</div>
                            </td>
                            <td>
                                <span class="text-sm text-gray-600">{{ $content->category?->name ?? '—' }}</span>
                            </td>
                            <td>
                                @php
                                    $typeClass = match($content->type->value) {
                                        'video_url' => 'badge-info',
                                        'pdf'       => 'badge-warning',
                                        'word'      => 'badge-secondary',
                                        default     => 'badge-ghost',
                                    };
                                    $typeLabel = match($content->type->value) {
                                        'video_url' => 'Video',
                                        'pdf'       => 'PDF',
                                        'word'      => 'Word',
                                        default     => $content->type->value,
                                    };
                                @endphp
                                <span class="badge {{ $typeClass }} badge-sm text-white">{{ $typeLabel }}</span>
                            </td>
                            <td>
                                @if ($content->is_free_trial)
                                    <span class="badge badge-success badge-sm text-white">{{ __('Free') }}</span>
                                @else
                                    <span class="text-gray-400 text-sm">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="text-xs text-gray-500">{{ $content->created_at->format('d M Y') }}</span>
                            </td>
                            <td class="text-right">
                                <x-button icon="o-pencil-square" wire:click="edit({{ $content->id }})"
                                    class="btn-sm btn-ghost text-blue-500" tooltip="{{ __('Edit') }}" />
                                <x-button icon="o-trash" wire:click="confirmDelete({{ $content->id }})"
                                    class="btn-sm btn-ghost text-red-500" tooltip="{{ __('Delete') }}" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-10 text-gray-500">
                                {{ __('No content found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $contents->links() }}</div>
    </x-card>

    {{-- CREATE / EDIT MODAL --}}
    <x-modal wire:model="modalOpen" :title="$editingContentId ? __('Edit Content') : __('Add Content')" separator>
        <x-form wire:submit="save">

            <x-input label="{{ __('Title') }}" wire:model="title" icon="o-document-text"
                placeholder="{{ __('e.g. Materi TWK - Nasionalisme') }}" />

            <x-select
                label="{{ __('Category') }}"
                wire:model="category_id"
                :options="$categoryOptions"
                placeholder="{{ __('Select a category') }}"
                icon="o-folder" />

            <x-select
                label="{{ __('Content Type') }}"
                wire:model.live="type"
                :options="$typeOptions"
                icon="o-squares-2x2" />

            {{-- CONDITIONAL SOURCE FIELDS --}}
            @if ($type === 'video_url')
                <x-input
                    label="{{ __('Video URL') }}"
                    wire:model="source_url"
                    icon="o-video-camera"
                    placeholder="https://www.youtube.com/watch?v=..."
                    hint="{{ __('Paste a YouTube or other video URL') }}" />
            @elseif (in_array($type, ['pdf', 'word']))
                @if ($existing_file)
                    <div class="flex items-center gap-2 p-3 bg-base-200 rounded-lg text-sm">
                        <x-icon name="o-paper-clip" class="w-4 h-4 text-gray-500" />
                        <span class="text-gray-600">{{ __('Current file:') }}</span>
                        <a href="{{ asset('storage/' . $existing_file) }}" target="_blank"
                            class="text-blue-500 hover:underline truncate max-w-[200px]">
                            {{ basename($existing_file) }}
                        </a>
                    </div>
                @endif
                <x-file
                    wire:model="file_upload"
                    label="{{ $existing_file ? __('Replace File') : __('Upload File') }}"
                    accept=".pdf,.doc,.docx"
                    hint="{{ __('PDF or Word document, max 10MB') }}" />
            @endif

            <x-checkbox wire:model="is_free_trial" label="{{ __('Free Trial') }}"
                hint="{{ __('Allow unsubscribed users to access this content') }}" />

            <x-slot:actions>
                <x-button label="{{ __('Cancel') }}" @click="$wire.modalOpen = false" />
                <x-button label="{{ __('Save') }}" type="submit" spinner="save"
                    class="btn bg-[#F97316] hover:bg-orange-600 text-white border-[#F97316] rounded-md" />
            </x-slot:actions>
        </x-form>
    </x-modal>

    {{-- DELETE CONFIRM MODAL --}}
    <x-modal-confirm wire:model="deleteModalOpen"
        title="{{ __('Delete Content?') }}"
        text="{{ __('This will permanently delete the content and any associated file.') }}"
        confirm-text="{{ __('Yes, Delete') }}"
        method="delete" />
</div>
