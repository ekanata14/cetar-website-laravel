<div class="space-y-6">

    {{-- Page header --}}
    <x-header title="Library Konten" separator>
        <x-slot:actions>
            <x-button
                label="+ Tambah {{ $activeTab === 'categories' ? 'Kategori' : ($activeTab === 'contents' ? 'Konten' : 'Quiz') }}"
                wire:click="openCreateModal"
                class="bg-[#F97316] border-[#F97316] hover:bg-orange-600 text-white" />
        </x-slot:actions>
    </x-header>

    {{-- Segmented tabs --}}
    <div class="bg-slate-100 p-1 rounded-md inline-flex gap-1">
        @foreach (['categories' => 'Kategori', 'contents' => 'Materi', 'quizzes' => 'Quiz & Try Out'] as $tab => $label)
            <button wire:click="$set('activeTab', '{{ $tab }}')"
                class="px-4 py-1.5 text-sm font-medium rounded transition-all
                    {{ $activeTab === $tab ? 'bg-[#F97316] text-white shadow-sm' : 'text-slate-600 hover:text-slate-800' }}">
                {{ $label }}
            </button>
        @endforeach
    </div>

    {{-- Filters --}}
    <div class="flex flex-wrap gap-3">
        <div class="flex-1 min-w-[200px]">
            <x-input placeholder="Cari..." wire:model.live.debounce.400ms="search" icon="o-magnifying-glass" clearable />
        </div>
        @if ($activeTab === 'contents')
            <x-select wire:model.live="typeFilter" placeholder="Semua Tipe"
                :options="[
                    ['id'=>'all','name'=>'Semua Tipe'],
                    ['id'=>'video_url','name'=>'Video'],
                    ['id'=>'pdf','name'=>'PDF'],
                    ['id'=>'word','name'=>'Word'],
                ]"
                option-value="id" option-label="name" />
        @endif
        @if ($activeTab !== 'quizzes')
            <x-select wire:model.live="planFilter" placeholder="Semua Paket"
                :options="collect([['id'=>'all','name'=>'Semua Paket']])->concat($allPlans->map(fn($p)=>['id'=>$p->id,'name'=>$p->name]))->toArray()"
                option-value="id" option-label="name" />
        @endif
    </div>

    {{-- CATEGORIES TAB --}}
    @if ($activeTab === 'categories')
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="text-left px-4 py-3 text-slate-600 font-medium">Icon</th>
                        <th class="text-left px-4 py-3 text-slate-600 font-medium">Nama Kategori</th>
                        <th class="text-left px-4 py-3 text-slate-600 font-medium">Parent</th>
                        <th class="text-left px-4 py-3 text-slate-600 font-medium">Paket</th>
                        <th class="text-left px-4 py-3 text-slate-600 font-medium">Steps</th>
                        <th class="text-left px-4 py-3 text-slate-600 font-medium">Published</th>
                        <th class="text-left px-4 py-3 text-slate-600 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $cat)
                        <tr class="{{ $cat->parent_id ? 'bg-slate-50/50' : '' }} hover:bg-slate-50 transition-colors">
                            <td class="px-4 py-3">
                                <div class="w-8 h-8 rounded-lg bg-orange-50 flex items-center justify-center">
                                    @if ($cat->icon)
                                        <x-icon name="o-{{ $cat->icon }}" class="w-4 h-4 text-orange-500" />
                                    @else
                                        <x-icon name="o-folder" class="w-4 h-4 text-orange-400" />
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="{{ $cat->parent_id ? 'ml-4' : '' }} font-medium text-slate-800">
                                    {{ $cat->parent_id ? '└ ' : '' }}{{ $cat->name }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-500">{{ $cat->parent?->name ?? '—' }}</td>
                            <td class="px-4 py-3">
                                @if ($cat->plan)
                                    <span class="text-xs px-2 py-0.5 rounded-full bg-blue-50 text-blue-600">{{ $cat->plan->name }}</span>
                                @else
                                    <span class="text-xs text-slate-400">Semua</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-xs font-medium text-slate-600">{{ $cat->learning_paths_count }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <button wire:click="togglePublished({{ $cat->id }})"
                                    class="relative inline-flex h-5 w-9 rounded-full transition-colors
                                        {{ $cat->is_published ? 'bg-green-500' : 'bg-slate-300' }}">
                                    <span class="inline-block w-4 h-4 bg-white rounded-full shadow transform transition-transform mt-0.5
                                        {{ $cat->is_published ? 'translate-x-4' : 'translate-x-0.5' }}"></span>
                                </button>
                            </td>
                            <td class="px-4 py-3 flex items-center gap-1">
                                <button wire:click="openEditModal({{ $cat->id }})"
                                    class="p-1.5 rounded text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors">
                                    <x-icon name="o-pencil" class="w-4 h-4" />
                                </button>
                                <button wire:click="confirmDelete('category', {{ $cat->id }})"
                                    class="p-1.5 rounded text-slate-400 hover:text-red-500 hover:bg-red-50 transition-colors">
                                    <x-icon name="o-trash" class="w-4 h-4" />
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-10 text-center text-slate-400">Tidak ada kategori ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-4 py-3 border-t border-slate-100">{{ $items->links() }}</div>
        </div>
    @endif

    {{-- CONTENTS TAB --}}
    @if ($activeTab === 'contents')
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="text-left px-4 py-3 text-slate-600 font-medium">Judul</th>
                        <th class="text-left px-4 py-3 text-slate-600 font-medium">Tipe</th>
                        <th class="text-left px-4 py-3 text-slate-600 font-medium">Kategori</th>
                        <th class="text-left px-4 py-3 text-slate-600 font-medium">Free Trial</th>
                        <th class="text-left px-4 py-3 text-slate-600 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $content)
                        @php
                            $typeBadge = match ($content->type->value) {
                                'video_url' => ['bg' => 'bg-red-50',   'text' => 'text-red-600',   'label' => 'Video'],
                                'pdf'       => ['bg' => 'bg-orange-50','text' => 'text-orange-600', 'label' => 'PDF'],
                                'word'      => ['bg' => 'bg-blue-50',  'text' => 'text-blue-600',   'label' => 'Word'],
                                default     => ['bg' => 'bg-slate-50', 'text' => 'text-slate-500',  'label' => 'File'],
                            };
                        @endphp
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if ($content->type->value === 'video_url' && $content->source_url)
                                        @php
                                            preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $content->source_url, $m);
                                            $thumb = isset($m[1]) ? 'https://img.youtube.com/vi/'.$m[1].'/default.jpg' : null;
                                        @endphp
                                        @if ($thumb)
                                            <img src="{{ $thumb }}" alt="" class="w-12 h-8 object-cover rounded" />
                                        @endif
                                    @endif
                                    <span class="font-medium text-slate-800">{{ $content->title }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full {{ $typeBadge['bg'] }} {{ $typeBadge['text'] }}">
                                    {{ $typeBadge['label'] }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-500">{{ $content->category?->name ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full
                                    {{ $content->is_free_trial ? 'bg-green-50 text-green-600' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $content->is_free_trial ? 'Gratis' : 'Premium' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 flex items-center gap-1">
                                <button wire:click="openEditModal({{ $content->id }})"
                                    class="p-1.5 rounded text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors">
                                    <x-icon name="o-pencil" class="w-4 h-4" />
                                </button>
                                <button wire:click="confirmDelete('content', {{ $content->id }})"
                                    class="p-1.5 rounded text-slate-400 hover:text-red-500 hover:bg-red-50 transition-colors">
                                    <x-icon name="o-trash" class="w-4 h-4" />
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-slate-400">Tidak ada konten ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-4 py-3 border-t border-slate-100">{{ $items->links() }}</div>
        </div>
    @endif

    {{-- QUIZZES TAB --}}
    @if ($activeTab === 'quizzes')
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="text-left px-4 py-3 text-slate-600 font-medium">Judul</th>
                        <th class="text-left px-4 py-3 text-slate-600 font-medium">Kategori</th>
                        <th class="text-left px-4 py-3 text-slate-600 font-medium">Durasi</th>
                        <th class="text-left px-4 py-3 text-slate-600 font-medium">Soal</th>
                        <th class="text-left px-4 py-3 text-slate-600 font-medium">Free Trial</th>
                        <th class="text-left px-4 py-3 text-slate-600 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $quiz)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $quiz->title }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $quiz->category?->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $quiz->duration_minutes }} mnt</td>
                            <td class="px-4 py-3">
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-slate-100 text-slate-700">
                                    {{ $quiz->questions_count }} soal
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full
                                    {{ $quiz->is_free_trial ? 'bg-green-50 text-green-600' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $quiz->is_free_trial ? 'Gratis' : 'Premium' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 flex items-center gap-1">
                                <a href="{{ route('admin.question-importer') }}"
                                    class="p-1.5 rounded text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-colors" title="Kelola Soal">
                                    <x-icon name="o-clipboard-document-list" class="w-4 h-4" />
                                </a>
                                <button wire:click="openEditModal({{ $quiz->id }})"
                                    class="p-1.5 rounded text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors">
                                    <x-icon name="o-pencil" class="w-4 h-4" />
                                </button>
                                <button wire:click="confirmDelete('quiz', {{ $quiz->id }})"
                                    class="p-1.5 rounded text-slate-400 hover:text-red-500 hover:bg-red-50 transition-colors">
                                    <x-icon name="o-trash" class="w-4 h-4" />
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-slate-400">Tidak ada quiz ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-4 py-3 border-t border-slate-100">{{ $items->links() }}</div>
        </div>
    @endif

    {{-- CREATE / EDIT MODAL --}}
    <x-modal wire:model="showModal"
        title="{{ $editingItemId ? 'Edit' : 'Tambah' }} {{ $activeTab === 'categories' ? 'Kategori' : ($activeTab === 'contents' ? 'Konten' : 'Quiz') }}">

        @if ($activeTab === 'categories')
            <div class="space-y-4">
                <div class="grid md:grid-cols-2 gap-4">
                    <x-input label="Nama" wire:model.live="catName" />
                    <x-input label="Slug" wire:model="catSlug" />
                </div>
                <div class="grid md:grid-cols-2 gap-4">
                    <x-select label="Parent Kategori" wire:model="catParentId" placeholder="Tidak ada"
                        :options="$allCategories->where('parent_id', null)->map(fn($c)=>['id'=>$c->id,'name'=>$c->name])->toArray()"
                        option-value="id" option-label="name" />
                    <x-select label="Paket (Plan)" wire:model="catPlanId" placeholder="Semua Subscriber"
                        :options="$allPlans->map(fn($p)=>['id'=>$p->id,'name'=>$p->name])->toArray()"
                        option-value="id" option-label="name" />
                </div>
                <x-textarea label="Deskripsi" wire:model="catDescription" rows="2" />
                <x-input label="Icon (Heroicon name, e.g. academic-cap)" wire:model="catIcon" />
                <x-toggle wire:model="catIsPublished" label="Publish" />
            </div>
        @elseif ($activeTab === 'contents')
            <div class="space-y-4">
                <x-input label="Judul" wire:model="contentTitle" />
                <div class="grid md:grid-cols-2 gap-4">
                    <x-select label="Kategori" wire:model="contentCategoryId"
                        :options="$allCategories->map(fn($c)=>['id'=>$c->id,'name'=>$c->name])->toArray()"
                        option-value="id" option-label="name" placeholder="Pilih kategori" />
                    <x-select label="Tipe" wire:model.live="contentType"
                        :options="[['id'=>'video_url','name'=>'Video URL'],['id'=>'pdf','name'=>'PDF'],['id'=>'word','name'=>'Word']]"
                        option-value="id" option-label="name" />
                </div>
                @if ($contentType === 'video_url')
                    <x-input label="URL Video" wire:model="contentSourceUrl" placeholder="https://youtube.com/watch?v=..." />
                @else
                    <x-file label="Upload File (PDF/Word, max 10MB)" wire:model="contentFile" accept=".pdf,.doc,.docx" />
                @endif
                <x-toggle wire:model="contentIsFreeTrial" label="Free Trial" />
            </div>
        @elseif ($activeTab === 'quizzes')
            <div class="space-y-4">
                <x-input label="Judul Quiz" wire:model="quizTitle" />
                <div class="grid md:grid-cols-2 gap-4">
                    <x-select label="Kategori" wire:model="quizCategoryId"
                        :options="$allCategories->map(fn($c)=>['id'=>$c->id,'name'=>$c->name])->toArray()"
                        option-value="id" option-label="name" placeholder="Pilih kategori" />
                    <x-input label="Durasi (menit)" wire:model="quizDuration" type="number" min="1" max="300" />
                </div>
                <x-toggle wire:model="quizIsFreeTrial" label="Free Trial" />
            </div>
        @endif

        <x-slot:actions>
            <x-button label="Simpan" wire:click="saveItem"
                wire:loading.attr="disabled" wire:target="saveItem"
                class="bg-[#F97316] border-[#F97316] hover:bg-orange-600 text-white" />
            <x-button label="Batal" wire:click="$set('showModal', false)" class="btn-ghost" />
        </x-slot:actions>
    </x-modal>

    {{-- Delete confirm --}}
    <x-modal-confirm
        wire:model="showDeleteModal"
        title="Hapus Item?"
        description="Tindakan ini tidak dapat dibatalkan."
        confirm-text="Hapus"
        wire:confirm-click="deleteItem" />

</div>
