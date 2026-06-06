<div class="space-y-6">

    {{-- Page header --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Pilih Paket Belajar</h1>
        <p class="mt-1 text-sm text-slate-500">Pilih paket yang ingin kamu pelajari dan mulai perjalanan belajarmu.</p>
    </div>

    {{-- Search --}}
    <div class="max-w-md">
        <x-input
            placeholder="Cari paket belajar..."
            wire:model.live.debounce.300ms="search"
            icon="o-magnifying-glass"
            clearable
            class="focus:border-orange-500" />
    </div>

    @if ($packages->isEmpty())
        <div class="flex flex-col items-center justify-center py-20 text-slate-400 bg-white rounded-xl shadow-sm">
            <x-icon name="o-inbox" class="w-12 h-12 mb-3" />
            <p class="text-sm">
                @if ($search)
                    Tidak ada paket yang cocok dengan pencarian "{{ $search }}".
                @else
                    Belum ada paket belajar tersedia.
                @endif
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($packages as $package)
                @php
                    $isLocked = ! $package->is_accessible;
                @endphp

                <div class="relative rounded-xl shadow-sm border border-slate-100 bg-white transition-all
                    {{ $isLocked ? 'opacity-80' : 'hover:shadow-md hover:-translate-y-0.5' }}">

                    @if ($isLocked)
                        {{-- Lock overlay --}}
                        <div class="absolute inset-0 z-10 flex flex-col items-center justify-center rounded-xl bg-white/80 backdrop-blur-[1px]">
                            <div class="flex flex-col items-center gap-3 px-6 text-center">
                                <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center">
                                    <x-icon name="o-lock-closed" class="w-6 h-6 text-slate-500" />
                                </div>
                                <p class="text-sm text-slate-600 font-medium">Konten Premium</p>
                                <p class="text-xs text-slate-400">Upgrade untuk mengakses paket ini</p>
                                <a href="{{ route('user.pricing') }}"
                                   class="mt-1 px-4 py-2 rounded-md bg-[#F97316] text-white text-sm font-medium hover:bg-orange-600 transition-colors">
                                    Upgrade Paket
                                </a>
                            </div>
                        </div>
                    @endif

                    <div class="p-5">
                        {{-- Icon + Badges --}}
                        <div class="flex items-start justify-between mb-4">
                            <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center shrink-0">
                                @if ($package->icon)
                                    <x-icon name="o-{{ $package->icon }}" class="w-6 h-6 text-orange-500" />
                                @else
                                    <x-icon name="o-academic-cap" class="w-6 h-6 text-orange-500" />
                                @endif
                            </div>
                            <div class="flex gap-1 flex-wrap justify-end">
                                @if ($package->has_free_trial)
                                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-orange-50 text-orange-600">
                                        GRATIS
                                    </span>
                                @endif
                                @if ($isLocked)
                                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-slate-100 text-slate-500">
                                        PREMIUM
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Name & Description --}}
                        <h3 class="text-lg font-semibold text-slate-800 leading-snug">{{ $package->name }}</h3>
                        @if ($package->description)
                            <p class="mt-1 text-sm text-slate-500 line-clamp-2">{{ $package->description }}</p>
                        @endif

                        {{-- Progress bar --}}
                        <div class="mt-4">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-xs text-slate-500">Progress</span>
                                <span class="text-xs font-medium text-slate-600">
                                    {{ $package->progress_percentage }}% selesai
                                </span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-orange-500 h-2 rounded-full transition-all"
                                     style="width: {{ $package->progress_percentage }}%"></div>
                            </div>
                        </div>

                        {{-- Steps count --}}
                        <p class="mt-2 text-xs text-slate-400">
                            {{ $package->learning_paths_count }} langkah pembelajaran
                        </p>
                    </div>

                    @if (! $isLocked)
                        <div class="px-5 pb-5">
                            <button wire:click="selectPackage({{ $package->id }})"
                                    wire:loading.attr="disabled"
                                    wire:target="selectPackage({{ $package->id }})"
                                    class="w-full py-2.5 rounded-md bg-[#F97316] text-white text-sm font-semibold
                                           hover:bg-orange-600 transition-colors disabled:opacity-60">
                                <span wire:loading.remove wire:target="selectPackage({{ $package->id }})">
                                    {{ $package->progress_percentage > 0 ? 'Lanjutkan Belajar' : 'Mulai Belajar' }}
                                </span>
                                <span wire:loading wire:target="selectPackage({{ $package->id }})">
                                    Memuat...
                                </span>
                            </button>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

</div>
