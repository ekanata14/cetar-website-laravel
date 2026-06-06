<div class="max-w-lg mx-auto space-y-6">

    {{-- PROGRESS BREADCRUMB --}}
    <div class="flex items-center gap-2 text-xs font-medium">
        <span class="text-slate-400">Pilih Paket</span>
        <x-icon name="o-chevron-right" class="w-3 h-3 text-slate-300" />
        <span class="text-[#F97316] font-semibold">Pembayaran</span>
        <x-icon name="o-chevron-right" class="w-3 h-3 text-slate-300" />
        <span class="text-slate-400">Verifikasi</span>
    </div>

    {{-- PAGE TITLE --}}
    <div>
        <h1 class="text-xl font-bold text-slate-800">Pembayaran</h1>
        <p class="text-sm text-slate-500 mt-0.5">Tinjau pesanan Anda sebelum melanjutkan.</p>
    </div>

    {{-- PLAN SUMMARY CARD --}}
    <x-card class="bg-base-100 rounded-xl shadow-sm">
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Paket dipilih</span>
                <span class="badge {{ $subscription->plan->type->value === 'yearly' ? 'badge-warning' : 'badge-info' }} badge-sm text-white">
                    {{ $subscription->plan->type->value === 'yearly' ? 'Tahunan' : 'Bulanan' }}
                </span>
            </div>

            <div class="flex items-center justify-between border-t border-base-200 pt-4">
                <span class="font-semibold text-slate-700">{{ $subscription->plan->name }}</span>
                <span class="text-2xl font-extrabold" style="color: #F97316">
                    Rp {{ number_format($subscription->plan->price, 0, ',', '.') }}
                </span>
            </div>

            <div class="text-xs text-slate-400">
                Order #{{ $subscription->id }} &mdash; dibuat {{ $subscription->created_at->diffForHumans() }}
            </div>
        </div>
    </x-card>

    {{-- MOCK DISCLAIMER --}}
    <div class="flex items-start gap-3 rounded-xl border border-yellow-200 bg-yellow-50 px-4 py-3">
        <x-icon name="o-information-circle" class="w-5 h-5 shrink-0 mt-0.5" style="color: #F59E0B" />
        <p class="text-sm text-yellow-800">
            <span class="font-semibold">Prototype.</span>
            Ini adalah simulasi pembayaran. Tidak ada data keuangan nyata yang disimpan atau diproses.
        </p>
    </div>

    {{-- PAY BUTTON --}}
    <x-button
        wire:click="pay"
        wire:loading.attr="disabled"
        class="btn bg-[#F97316] hover:bg-orange-600 text-white border-[#F97316] rounded-md w-full disabled:opacity-50"
    >
        <span wire:loading.remove wire:target="pay">Bayar Sekarang</span>
        <span wire:loading wire:target="pay">Memproses...</span>
    </x-button>

    <a href="{{ route('onboarding.select-plan') }}"
       class="block text-center text-sm text-slate-400 hover:text-slate-600 transition-colors">
        ← Ganti paket
    </a>

</div>
