<div class="space-y-6">

    {{-- Page header --}}
    <x-header title="Manajemen Paket & Harga" separator>
        <x-slot:actions>
            <x-button label="+ Buat Paket Baru" wire:click="openCreateModal"
                class="bg-[#F97316] border-[#F97316] hover:bg-orange-600 text-white" />
        </x-slot:actions>
    </x-header>

    {{-- Filter tabs --}}
    <div class="flex gap-2">
        @foreach (['active' => 'Aktif', 'archived' => 'Diarsipkan', 'all' => 'Semua'] as $key => $label)
            <button wire:click="$set('statusFilter', '{{ $key }}')"
                class="px-4 py-1.5 rounded-full text-sm font-medium transition-colors
                    {{ $statusFilter === $key ? 'bg-[#F97316] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                {{ $label }}
            </button>
        @endforeach
    </div>

    {{-- Plans grid --}}
    @if ($plans->isEmpty())
        <div class="flex flex-col items-center justify-center py-16 text-slate-400 bg-white rounded-xl shadow-sm">
            <x-icon name="o-tag" class="w-12 h-12 mb-3" />
            <p class="text-sm">Belum ada paket tersedia.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($plans as $plan)
                <div class="relative rounded-xl bg-white shadow-sm hover:shadow-md transition-all border border-slate-100 overflow-hidden">

                    @if ($plan->is_highlighted && $plan->highlight_label)
                        <div class="absolute top-0 right-0 bg-[#F97316] text-white text-xs font-semibold px-3 py-1 rounded-bl-xl z-10">
                            {{ $plan->highlight_label }}
                        </div>
                    @endif

                    <div class="p-5">
                        <div class="flex items-start justify-between mb-2">
                            <div>
                                <h3 class="text-xl font-bold text-slate-800">{{ $plan->name }}</h3>
                                <span class="inline-block mt-1 text-xs font-medium px-2 py-0.5 rounded-full
                                    {{ $plan->type->value === 'monthly' ? 'bg-blue-50 text-blue-600' : 'bg-purple-50 text-purple-600' }}">
                                    {{ $plan->type->value === 'monthly' ? 'Bulanan' : 'Tahunan' }}
                                </span>
                            </div>
                        </div>

                        <div class="mt-3">
                            <span class="text-3xl font-bold text-[#F97316]">
                                Rp {{ number_format($plan->price, 0, ',', '.') }}
                            </span>
                            <span class="text-sm text-slate-400 ml-1">
                                /{{ $plan->type->value === 'monthly' ? 'bulan' : 'tahun' }}
                            </span>
                        </div>

                        @if ($plan->trial_days > 0)
                            <div class="mt-2">
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-green-50 text-green-600">
                                    ✨ {{ $plan->trial_days }} hari trial gratis
                                </span>
                            </div>
                        @endif

                        @if ($plan->description)
                            <p class="mt-3 text-sm text-slate-500 line-clamp-2">{{ $plan->description }}</p>
                        @endif

                        @if ($plan->features && count($plan->features) > 0)
                            <ul class="mt-3 space-y-1">
                                @foreach (array_slice($plan->features, 0, 4) as $feature)
                                    <li class="flex items-start gap-2 text-sm text-slate-600">
                                        <x-icon name="o-check-circle" class="w-4 h-4 text-green-500 shrink-0 mt-0.5" />
                                        {{ $feature }}
                                    </li>
                                @endforeach
                                @if (count($plan->features) > 4)
                                    <li class="text-xs text-slate-400 pl-6">+{{ count($plan->features) - 4 }} fitur lainnya</li>
                                @endif
                            </ul>
                        @endif

                        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center gap-4 text-xs text-slate-500">
                            <span class="flex items-center gap-1">
                                <x-icon name="o-users" class="w-3.5 h-3.5" />
                                {{ $plan->subscriptions_count }} Subscriber
                            </span>
                            <span class="flex items-center gap-1">
                                <x-icon name="o-book-open" class="w-3.5 h-3.5" />
                                {{ $plan->categories_count }} Paket Belajar
                            </span>
                        </div>
                    </div>

                    <div class="px-5 pb-5 flex flex-wrap gap-2">
                        @if ($plan->is_active)
                            <button wire:click="openEditModal({{ $plan->id }})"
                                class="px-3 py-1.5 rounded-md border border-slate-300 text-slate-600 text-xs font-medium hover:bg-slate-50 transition-colors">
                                Edit
                            </button>
                            <a href="{{ route('admin.roadmap', $plan->id) }}"
                                class="px-3 py-1.5 rounded-md bg-[#F97316] text-white text-xs font-semibold hover:bg-orange-600 transition-colors">
                                Kelola Roadmap
                            </a>
                            <button wire:click="archivePlan({{ $plan->id }})"
                                wire:confirm="Arsipkan paket ini?"
                                class="px-3 py-1.5 rounded-md text-red-500 text-xs font-medium hover:bg-red-50 transition-colors">
                                Arsipkan
                            </button>
                        @else
                            <button wire:click="restorePlan({{ $plan->id }})"
                                class="px-3 py-1.5 rounded-md border border-green-300 text-green-600 text-xs font-medium hover:bg-green-50 transition-colors">
                                Pulihkan
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div>{{ $plans->links() }}</div>
    @endif

    {{-- Create / Edit Modal --}}
    @php $isEdit = $showEditModal; @endphp
    <x-modal wire:model="{{ $isEdit ? 'showEditModal' : 'showCreateModal' }}"
        title="{{ $isEdit ? 'Edit Paket' : 'Buat Paket Baru' }}"
        box-class="max-w-2xl">

        @error('form')
            <div class="mb-4 p-3 bg-red-50 text-red-600 text-sm rounded-lg">{{ $message }}</div>
        @enderror

        <div class="grid md:grid-cols-2 gap-4">
            {{-- Left column --}}
            <div class="space-y-3">
                <x-input label="Nama Paket" wire:model="form.name" placeholder="e.g. Paket Premium" />
                <x-select label="Tipe" wire:model="form.type"
                    :options="[['id'=>'monthly','name'=>'Bulanan'],['id'=>'yearly','name'=>'Tahunan']]"
                    option-value="id" option-label="name" />
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga (Rp)</label>
                    <div class="flex items-center border border-slate-300 rounded-md overflow-hidden focus-within:ring-2 focus-within:ring-orange-400">
                        <span class="px-3 py-2 bg-slate-50 text-slate-500 text-sm border-r border-slate-300">Rp</span>
                        <input type="number" wire:model="form.price" min="0"
                            class="flex-1 px-3 py-2 text-sm outline-none" placeholder="99000" />
                    </div>
                </div>
                <x-input label="Trial (hari)" wire:model="form.trial_days" type="number" min="0" />
                <x-input label="Urutan" wire:model="form.order" type="number" min="0" />
            </div>

            {{-- Right column --}}
            <div class="space-y-3">
                <x-textarea label="Deskripsi" wire:model="form.description" rows="3"
                    placeholder="Deskripsi singkat paket ini..." />
                <x-input label="Label Highlight" wire:model="form.highlight_label"
                    placeholder="Paling Populer" />
                <div class="flex items-center gap-3">
                    <x-toggle wire:model="form.is_highlighted" label="Tandai sebagai highlight" />
                </div>

                {{-- Features builder --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Fitur-fitur</label>
                    <div class="flex gap-2 mb-2">
                        <input type="text" wire:model="featureInput"
                            wire:keydown.enter.prevent="addFeature"
                            placeholder="Tulis fitur lalu Enter..."
                            class="flex-1 px-3 py-1.5 text-sm border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-400" />
                        <button wire:click="addFeature"
                            class="px-3 py-1.5 bg-[#F97316] text-white text-xs font-medium rounded-md hover:bg-orange-600 transition-colors">
                            + Tambah
                        </button>
                    </div>
                    @if (!empty($form['features']))
                        <ul class="space-y-1 max-h-32 overflow-y-auto">
                            @foreach ($form['features'] as $fi => $feat)
                                <li class="flex items-center gap-2 text-sm text-slate-700 bg-slate-50 rounded px-2 py-1">
                                    <x-icon name="o-check-circle" class="w-3.5 h-3.5 text-green-500 shrink-0" />
                                    <span class="flex-1 truncate">{{ $feat }}</span>
                                    <button wire:click="removeFeature({{ $fi }})" class="text-slate-300 hover:text-red-500 transition-colors">
                                        <x-icon name="o-x-mark" class="w-3.5 h-3.5" />
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

        <x-slot:actions>
            <x-button label="Simpan Paket"
                wire:click="{{ $isEdit ? 'updatePlan' : 'savePlan' }}"
                wire:loading.attr="disabled"
                wire:target="{{ $isEdit ? 'updatePlan' : 'savePlan' }}"
                class="bg-[#F97316] border-[#F97316] hover:bg-orange-600 text-white" />
            <x-button label="Batal"
                wire:click="$set('{{ $isEdit ? 'showEditModal' : 'showCreateModal' }}', false)"
                class="btn-ghost" />
        </x-slot:actions>
    </x-modal>

</div>
