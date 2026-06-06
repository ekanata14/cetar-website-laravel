<div class="max-w-5xl mx-auto px-4">

    {{-- Progress Stepper --}}
    <div class="flex items-center justify-center mb-10">
        <div class="flex items-center gap-0">
            {{-- Step 1: Daftar (done) --}}
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center text-white text-sm font-bold">✓</div>
                <span class="text-sm font-medium text-green-600 hidden sm:inline">Daftar</span>
            </div>
            <div class="h-px w-12 bg-green-300 mx-2"></div>
            {{-- Step 2: Pilih Paket (active) --}}
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-orange-500 flex items-center justify-center text-white text-sm font-bold">2</div>
                <span class="text-sm font-bold text-orange-600 hidden sm:inline">Pilih Paket</span>
            </div>
            <div class="h-px w-12 bg-slate-200 mx-2"></div>
            {{-- Step 3: Pembayaran (upcoming) --}}
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-slate-500 text-sm font-bold">3</div>
                <span class="text-sm text-slate-400 hidden sm:inline">Pembayaran</span>
            </div>
            <div class="h-px w-12 bg-slate-200 mx-2"></div>
            {{-- Step 4: Selesai (upcoming) --}}
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-slate-500 text-sm font-bold">4</div>
                <span class="text-sm text-slate-400 hidden sm:inline">Selesai</span>
            </div>
        </div>
    </div>

    {{-- Page Title --}}
    <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-slate-800">Pilih Paket yang Sesuai</h1>
        <p class="text-slate-500 mt-2">Mulai perjalanan belajar CPNS-mu hari ini.</p>
    </div>

    {{-- Billing Toggle --}}
    <div class="flex justify-center mb-8" x-data="{ cycle: $wire.entangle('billingCycle') }">
        <div class="flex items-center bg-slate-100 rounded-full p-1 gap-1">
            <button
                @click="cycle = 'monthly'"
                :class="cycle === 'monthly' ? 'bg-white shadow text-slate-800' : 'text-slate-500'"
                class="px-5 py-2 rounded-full text-sm font-medium transition-all">
                Bulanan
            </button>
            <button
                @click="cycle = 'yearly'"
                :class="cycle === 'yearly' ? 'bg-white shadow text-slate-800' : 'text-slate-500'"
                class="px-5 py-2 rounded-full text-sm font-medium transition-all">
                Tahunan
                <span class="ml-1 text-xs font-bold text-green-600 bg-green-100 px-2 py-0.5 rounded-full">Hemat 33%</span>
            </button>
        </div>
    </div>

    {{-- Plans Grid --}}
    <div class="grid md:grid-cols-2 lg:grid-cols-{{ $plans->count() >= 3 ? '3' : $plans->count() }} gap-6 justify-center"
         x-data="{ cycle: $wire.entangle('billingCycle') }">
        @foreach ($plans as $plan)
            @php
                $isSelected = $selectedPlanId === $plan->id && $isProcessing;
                $isHighlighted = $plan->is_highlighted ?? false;
            @endphp
            <div class="relative bg-white rounded-2xl shadow-sm border-2 transition-all
                {{ $isHighlighted ? 'ring-2 ring-orange-500' : 'border-slate-200' }}
                {{ $isSelected ? 'ring-2 ring-orange-500 bg-orange-50' : '' }}"
                x-show="cycle === '{{ $plan->type->value }}' || true">

                @if ($isHighlighted)
                    <div class="absolute -top-3 left-1/2 -translate-x-1/2">
                        <span class="bg-orange-500 text-white text-xs font-bold px-4 py-1 rounded-full">
                            {{ $plan->highlight_label ?? 'Terbaik' }}
                        </span>
                    </div>
                @endif

                <div class="p-6">
                    <h3 class="text-lg font-bold text-slate-800">{{ $plan->name }}</h3>
                    <p class="text-sm text-slate-500 mt-1">{{ $plan->description }}</p>

                    <div class="mt-4">
                        <span class="text-3xl font-extrabold text-slate-800">
                            Rp {{ number_format($plan->price, 0, ',', '.') }}
                        </span>
                        <span class="text-sm text-slate-400">/{{ $plan->type->value === 'monthly' ? 'bulan' : 'tahun' }}</span>
                    </div>

                    <ul class="mt-5 space-y-2">
                        @foreach ($plan->features ?? [] as $feature)
                            <li class="flex items-center gap-2 text-sm text-slate-600">
                                <svg class="w-4 h-4 text-green-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ $feature }}
                            </li>
                        @endforeach
                    </ul>

                    <button
                        wire:click="selectAndProceed({{ $plan->id }})"
                        wire:loading.attr="disabled"
                        wire:loading.class="opacity-70 cursor-not-allowed"
                        wire:target="selectAndProceed({{ $plan->id }})"
                        class="mt-6 w-full py-3 rounded-xl font-semibold text-sm transition-all
                            {{ $isHighlighted
                                ? 'bg-orange-500 text-white hover:bg-orange-600'
                                : 'border-2 border-slate-300 text-slate-700 hover:border-orange-400 hover:text-orange-600' }}">
                        <span wire:loading.remove wire:target="selectAndProceed({{ $plan->id }})">
                            Pilih Paket Ini
                        </span>
                        <span wire:loading wire:target="selectAndProceed({{ $plan->id }})" class="flex items-center justify-center gap-2">
                            <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                            </svg>
                            Memproses...
                        </span>
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Skip for now --}}
    @if ($hasTrialPlans)
        <div class="text-center mt-8">
            <button
                wire:click="skipForNow"
                class="text-sm text-slate-400 underline hover:text-slate-600 transition-colors">
                Lewati untuk sekarang
            </button>
        </div>
    @endif

</div>
