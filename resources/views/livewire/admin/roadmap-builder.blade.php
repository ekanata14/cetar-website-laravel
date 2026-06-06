<div class="space-y-4">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-slate-400">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-600">Admin</a>
        <x-icon name="o-chevron-right" class="w-3.5 h-3.5" />
        <a href="{{ route('admin.plans') }}" class="hover:text-slate-600">Paket</a>
        <x-icon name="o-chevron-right" class="w-3.5 h-3.5" />
        <span class="text-slate-600 font-medium">{{ $plan?->name }} — Roadmap Builder</span>
    </nav>

    {{-- Two-panel layout --}}
    <div class="grid lg:grid-cols-[280px_1fr] gap-6 items-start">

        {{-- LEFT PANEL: Category list --}}
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-semibold text-slate-800 text-sm">Paket Belajar</h3>
                <a href="{{ route('admin.content-library') }}"
                   class="text-xs text-orange-500 hover:text-orange-600 font-medium">+ Kategori</a>
            </div>

            @if ($categories->isEmpty())
                <div class="px-4 py-8 text-center text-slate-400 text-sm">
                    Belum ada kategori di paket ini.
                </div>
            @else
                <ul class="divide-y divide-slate-50">
                    @foreach ($categories as $cat)
                        <li>
                            <button wire:click="selectCategory({{ $cat->id }})"
                                class="w-full text-left px-4 py-3 flex items-center gap-3 transition-colors
                                    {{ $selectedCategory?->id === $cat->id
                                        ? 'bg-orange-50 border-l-4 border-[#F97316]'
                                        : 'hover:bg-slate-50 border-l-4 border-transparent' }}">
                                <div class="shrink-0 w-8 h-8 rounded-lg bg-orange-50 flex items-center justify-center">
                                    @if ($cat->icon)
                                        <x-icon name="o-{{ $cat->icon }}" class="w-4 h-4 text-orange-500" />
                                    @else
                                        <x-icon name="o-folder" class="w-4 h-4 text-orange-500" />
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-slate-800 truncate">{{ $cat->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $cat->learning_paths_count }} langkah</p>
                                </div>
                            </button>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- RIGHT PANEL: Roadmap steps --}}
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            @if (! $selectedCategory)
                <div class="flex flex-col items-center justify-center py-20 text-slate-400">
                    <x-icon name="o-map" class="w-12 h-12 mb-3" />
                    <p class="text-sm text-center max-w-xs">
                        Pilih paket belajar di sebelah kiri untuk mulai membangun roadmap.
                    </p>
                </div>
            @else
                <div class="px-5 py-4 border-b border-slate-100">
                    <div class="flex items-start justify-between gap-3 flex-wrap">
                        <div>
                            <h2 class="font-bold text-slate-800 text-lg">{{ $selectedCategory->name }}</h2>
                            @if ($selectedCategory->description)
                                <p class="text-sm text-slate-500 mt-0.5">{{ $selectedCategory->description }}</p>
                            @endif
                        </div>
                        <div class="flex gap-2 flex-wrap">
                            <button wire:click="openAddStep('materi')"
                                class="px-3 py-1.5 rounded-md border border-blue-300 text-blue-600 text-xs font-medium hover:bg-blue-50 transition-colors">
                                + Materi
                            </button>
                            <button wire:click="openAddStep('quiz')"
                                class="px-3 py-1.5 rounded-md border border-purple-300 text-purple-600 text-xs font-medium hover:bg-purple-50 transition-colors">
                                + Quiz
                            </button>
                            <button wire:click="openAddStep('tryout')"
                                class="px-3 py-1.5 rounded-md border border-orange-300 text-orange-600 text-xs font-medium hover:bg-orange-50 transition-colors">
                                + Try Out
                            </button>
                        </div>
                    </div>
                </div>

                <div class="p-5">
                    @if (empty($roadmapSteps))
                        <div class="flex flex-col items-center justify-center py-12 text-slate-400">
                            <x-icon name="o-inbox" class="w-10 h-10 mb-2" />
                            <p class="text-sm">Belum ada langkah. Tambahkan Materi, Quiz, atau Try Out.</p>
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach ($roadmapSteps as $step)
                                @php
                                    $typeValue = is_array($step['type']) ? $step['type']['value'] : $step['type'];
                                    $typeBadge = match ($typeValue) {
                                        'materi'  => ['bg' => 'bg-blue-50',   'text' => 'text-blue-600',   'label' => 'Materi'],
                                        'quiz'    => ['bg' => 'bg-purple-50', 'text' => 'text-purple-600', 'label' => 'Quiz'],
                                        'tryout'  => ['bg' => 'bg-orange-50', 'text' => 'text-orange-600', 'label' => 'Try Out'],
                                        default   => ['bg' => 'bg-slate-50',  'text' => 'text-slate-500',  'label' => ucfirst($typeValue)],
                                    };
                                @endphp
                                <div class="border border-slate-100 rounded-xl p-4 bg-white hover:shadow-sm transition-all flex items-start gap-3">
                                    {{-- Drag handle + order --}}
                                    <div class="shrink-0 flex flex-col items-center gap-1 pt-0.5">
                                        <x-icon name="o-bars-3" class="w-4 h-4 text-slate-300" />
                                        <span class="text-xs font-bold text-slate-400">{{ $step['order'] }}</span>
                                    </div>

                                    {{-- Content --}}
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-start justify-between gap-2">
                                            <div class="flex-1 min-w-0">
                                                <span class="inline-block text-xs font-medium px-2 py-0.5 rounded-full mb-1
                                                    {{ $typeBadge['bg'] }} {{ $typeBadge['text'] }}">
                                                    {{ $typeBadge['label'] }}
                                                </span>
                                                <p class="font-semibold text-slate-800 text-sm leading-snug">{{ $step['title'] }}</p>
                                                @if (!empty($step['description']))
                                                    <p class="text-xs text-slate-500 mt-0.5 truncate">{{ $step['description'] }}</p>
                                                @endif

                                                {{-- Linked content/quiz info --}}
                                                @if ($typeValue === 'materi' && !empty($step['content']))
                                                    <p class="text-xs text-slate-400 mt-1 flex items-center gap-1">
                                                        <x-icon name="o-link" class="w-3 h-3" />
                                                        {{ $step['content']['title'] ?? '' }}
                                                        ({{ $step['content']['type'] ?? '' }})
                                                    </p>
                                                @elseif (!empty($step['quiz']))
                                                    <div class="flex items-center gap-2 mt-1">
                                                        <span class="text-xs bg-slate-100 text-slate-600 px-1.5 py-0.5 rounded">
                                                            {{ $step['quiz']['duration_minutes'] ?? 0 }} mnt
                                                        </span>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="shrink-0 flex items-center gap-2">
                                                {{-- Free Trial toggle --}}
                                                <button wire:click="toggleFreeTrial({{ $step['id'] }})"
                                                    title="{{ $step['is_free_trial'] ? 'Free Trial Aktif' : 'Set Free Trial' }}"
                                                    class="text-xs px-2 py-0.5 rounded-full font-medium transition-colors
                                                        {{ $step['is_free_trial'] ? 'bg-green-500 text-white' : 'bg-slate-200 text-slate-500 hover:bg-slate-300' }}">
                                                    {{ $step['is_free_trial'] ? 'FREE' : 'PAID' }}
                                                </button>
                                                <button wire:click="openEditStep({{ $step['id'] }})"
                                                    class="p-1.5 rounded text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
                                                    <x-icon name="o-pencil" class="w-4 h-4" />
                                                </button>
                                                <button wire:click="deleteStep({{ $step['id'] }})"
                                                    class="p-1.5 rounded text-slate-400 hover:text-red-500 hover:bg-red-50 transition-colors">
                                                    <x-icon name="o-trash" class="w-4 h-4" />
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>

    {{-- Step Modal --}}
    <x-modal wire:model="showStepModal" title="{{ $editingStepId ? 'Edit Langkah' : 'Tambah Langkah' }}">
        @error('stepForm')
            <div class="mb-3 p-3 bg-red-50 text-red-600 text-sm rounded-lg">{{ $message }}</div>
        @enderror

        <div class="space-y-4">
            <div class="grid grid-cols-2 gap-3">
                <x-input label="Judul" wire:model="stepForm.title" placeholder="Judul langkah..." />
                <x-select label="Tipe" wire:model.live="stepForm.type"
                    :options="[
                        ['id'=>'materi','name'=>'Materi'],
                        ['id'=>'quiz','name'=>'Quiz'],
                        ['id'=>'tryout','name'=>'Try Out'],
                    ]"
                    option-value="id" option-label="name" />
            </div>

            <x-textarea label="Deskripsi (opsional)" wire:model="stepForm.description" rows="2" />

            <div class="grid grid-cols-2 gap-3">
                <x-input label="Urutan" wire:model="stepForm.order" type="number" min="0" />
                <div class="flex items-center pt-6">
                    <x-toggle wire:model="stepForm.is_free_trial" label="Free Trial" />
                </div>
            </div>

            @if ($stepForm['type'] === 'materi')
                <x-select label="Konten" wire:model="stepForm.content_id"
                    placeholder="Pilih konten..."
                    :options="$availableContents"
                    option-value="id" option-label="name" />
            @else
                <x-select label="Quiz" wire:model="stepForm.quiz_id"
                    placeholder="Pilih quiz..."
                    :options="$availableQuizzes"
                    option-value="id" option-label="name" />
            @endif
        </div>

        <x-slot:actions>
            <x-button label="Simpan Langkah" wire:click="saveStep"
                wire:loading.attr="disabled" wire:target="saveStep"
                class="bg-[#F97316] border-[#F97316] hover:bg-orange-600 text-white" />
            <x-button label="Batal" wire:click="$set('showStepModal', false)" class="btn-ghost" />
        </x-slot:actions>
    </x-modal>

    {{-- Delete confirm modal --}}
    <x-modal wire:model="showDeleteConfirm" title="Konfirmasi Hapus">
        <p class="text-sm text-slate-700">{{ $deleteWarning }}</p>
        <x-slot:actions>
            <x-button label="Hapus Paksa" wire:click="forceDeleteStep"
                class="bg-red-500 border-red-500 hover:bg-red-600 text-white" />
            <x-button label="Batal" wire:click="$set('showDeleteConfirm', false)" class="btn-ghost" />
        </x-slot:actions>
    </x-modal>

</div>
