<div>
    <x-header title="{{ __('Pilih Paket Langganan') }}" subtitle="{{ __('Akses semua materi dan latihan soal CPNS') }}" separator
        progress-indicator />

    {{-- ACTIVE SUBSCRIPTION BANNER --}}
    @if ($currentSubscription)
        <div class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-5 py-4 dark:border-green-800 dark:bg-green-900/20">
            <x-icon name="o-check-circle" class="h-6 w-6 shrink-0 text-green-500" />
            <div>
                <p class="font-semibold text-green-800 dark:text-green-300">
                    {{ __('Langganan Aktif') }}:
                    <span class="font-bold">{{ $currentSubscription->plan->name }}</span>
                </p>
                <p class="text-sm text-green-700 dark:text-green-400">
                    {{ __('Berlaku hingga') }}:
                    {{ $currentSubscription->expires_at?->translatedFormat('d F Y') ?? '—' }}
                </p>
            </div>
        </div>
    @endif

    {{-- PLAN CARDS --}}
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        @forelse($plans as $plan)
            @php
                $isYearly = $plan->type->value === 'yearly';
                $priceFormatted = 'Rp ' . number_format($plan->price, 0, ',', '.');
                $durationLabel = $isYearly ? __('/ tahun') : __('/ bulan');
                $savingsBadge = $isYearly;
            @endphp

            <x-card class="relative bg-base-100 shadow-sm rounded-xl {{ $isYearly ? 'ring-2 ring-[#F97316]' : '' }}">

                @if ($savingsBadge)
                    <div class="absolute -top-3 left-1/2 -translate-x-1/2">
                        <span class="rounded-full bg-[#F97316] px-3 py-1 text-xs font-bold text-white shadow">
                            {{ __('Paling Hemat') }}
                        </span>
                    </div>
                @endif

                <div class="flex flex-col gap-4 p-2">
                    {{-- Type badge --}}
                    <div>
                        <span class="badge {{ $isYearly ? 'badge-warning' : 'badge-info' }} badge-sm text-white">
                            {{ $isYearly ? __('Tahunan') : __('Bulanan') }}
                        </span>
                    </div>

                    {{-- Plan name + price --}}
                    <div>
                        <h3 class="text-xl font-bold">{{ $plan->name }}</h3>
                        <div class="mt-1 flex items-baseline gap-1">
                            <span class="text-3xl font-extrabold text-[#F97316]">{{ $priceFormatted }}</span>
                            <span class="text-sm text-gray-500">{{ $durationLabel }}</span>
                        </div>
                    </div>

                    {{-- Feature list --}}
                    <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2">
                            <x-icon name="o-check" class="h-4 w-4 text-green-500" />
                            {{ __('Akses seluruh materi & video') }}
                        </li>
                        <li class="flex items-center gap-2">
                            <x-icon name="o-check" class="h-4 w-4 text-green-500" />
                            {{ __('Latihan soal tidak terbatas') }}
                        </li>
                        @if ($isYearly)
                            <li class="flex items-center gap-2">
                                <x-icon name="o-check" class="h-4 w-4 text-green-500" />
                                {{ __('Hemat dibanding paket bulanan') }}
                            </li>
                        @endif
                    </ul>

                    {{-- CTA Button --}}
                    <x-button
                        label="{{ __('Pilih Paket Ini') }}"
                        wire:click="initiate({{ $plan->id }})"
                        wire:loading.attr="disabled"
                        :disabled="$isProcessing"
                        class="btn bg-[#F97316] hover:bg-orange-600 text-white border-[#F97316] rounded-md w-full mt-2" />
                </div>
            </x-card>
        @empty
            <div class="col-span-2 py-16 text-center text-gray-500">
                {{ __('Tidak ada paket tersedia saat ini.') }}
            </div>
        @endforelse
    </div>
</div>
