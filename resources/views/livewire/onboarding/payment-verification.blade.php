<div class="max-w-lg mx-auto space-y-6">

    {{-- PROGRESS BREADCRUMB --}}
    <div class="flex items-center gap-2 text-xs font-medium">
        <span class="text-slate-400">Pilih Paket</span>
        <x-icon name="o-chevron-right" class="w-3 h-3 text-slate-300" />
        <span class="text-slate-400">Pembayaran</span>
        <x-icon name="o-chevron-right" class="w-3 h-3 text-slate-300" />
        <span class="text-[#F97316] font-semibold">Verifikasi</span>
    </div>

    {{-- PENDING STATE CARD --}}
    <x-card class="bg-base-100 rounded-xl shadow-sm text-center py-8">
        <div class="flex flex-col items-center gap-4">
            {{-- Pulsing clock icon --}}
            <div class="w-16 h-16 rounded-full flex items-center justify-center"
                 style="background-color: #FEF3C7">
                <x-icon name="o-clock" class="w-9 h-9" style="color: #F59E0B" />
            </div>

            <div>
                <h2 class="text-lg font-bold text-slate-800">Menunggu Verifikasi</h2>
                <p class="text-sm text-slate-500 mt-1 max-w-xs mx-auto">
                    Pembayaran Anda sedang diverifikasi. Dalam sistem nyata, langkah ini dilakukan
                    otomatis oleh payment gateway.
                </p>
            </div>

            {{-- Plan summary --}}
            <div class="w-full border border-base-200 rounded-lg px-4 py-3 text-sm text-left space-y-1 mt-2">
                <div class="flex justify-between">
                    <span class="text-slate-500">Paket</span>
                    <span class="font-semibold text-slate-700">{{ $subscription->plan->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Tipe</span>
                    <span class="font-medium text-slate-600">
                        {{ $subscription->plan->type->value === 'yearly' ? 'Tahunan' : 'Bulanan' }}
                    </span>
                </div>
                <div class="flex justify-between border-t border-base-200 pt-1 mt-1">
                    <span class="text-slate-500">Total</span>
                    <span class="font-bold" style="color: #F97316">
                        Rp {{ number_format($subscription->plan->price, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>
    </x-card>

    {{-- SIMULATE WEBHOOK BUTTON --}}
    <x-button
        wire:click="confirm"
        wire:loading.attr="disabled"
        class="btn bg-[#F97316] hover:bg-orange-600 text-white border-[#F97316] rounded-md w-full disabled:opacity-50"
    >
        <span wire:loading.remove wire:target="confirm">Konfirmasi Pembayaran</span>
        <span wire:loading wire:target="confirm">Mengaktifkan...</span>
    </x-button>

    <p class="text-center text-xs text-slate-400">
        Tombol ini mensimulasikan callback webhook dari payment gateway.
    </p>

</div>
