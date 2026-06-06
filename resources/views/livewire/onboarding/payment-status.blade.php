<div class="max-w-2xl mx-auto px-4">

    {{-- Progress Stepper --}}
    <div class="flex items-center justify-center mb-10">
        <div class="flex items-center gap-0">
            @foreach (['Daftar', 'Pilih Paket', 'Pembayaran', 'Selesai'] as $i => $step)
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold
                        {{ $isActivated || (!$isFailed && $i < 3) ? 'bg-green-500 text-white' : ($i === 2 && !$isActivated && !$isFailed ? 'bg-orange-500 text-white' : 'bg-slate-200 text-slate-500') }}">
                        {{ $isActivated || (!$isFailed && $i < 3) ? '✓' : ($i + 1) }}
                    </div>
                    <span class="text-sm hidden sm:inline
                        {{ $isActivated || (!$isFailed && $i < 3) ? 'text-green-600 font-medium' : ($i === 2 && !$isActivated && !$isFailed ? 'text-orange-600 font-bold' : 'text-slate-400') }}">
                        {{ $step }}
                    </span>
                </div>
                @if ($i < 3)
                    <div class="h-px w-12 mx-2
                        {{ $isActivated ? 'bg-green-300' : 'bg-slate-200' }}"></div>
                @endif
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-10 text-center">

        {{-- SUCCESS STATE --}}
        @if ($isActivated)
            <div class="mb-6 flex justify-center">
                <div class="relative w-20 h-20">
                    <svg class="w-20 h-20 text-green-500" viewBox="0 0 52 52">
                        <circle cx="26" cy="26" r="25" fill="none" stroke="currentColor" stroke-width="2"
                            style="stroke-dasharray:157;stroke-dashoffset:157;animation:draw-circle 0.5s ease forwards;"/>
                        <path fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                            d="M14 27l8 8 16-16"
                            style="stroke-dasharray:40;stroke-dashoffset:40;animation:draw-check 0.4s ease 0.5s forwards;"/>
                    </svg>
                </div>
            </div>
            <h1 class="text-2xl font-bold text-slate-800 mb-2">Pembayaran Berhasil! 🎉</h1>
            <p class="text-slate-500 mb-2">
                Paket <strong>{{ $subscription?->plan->name }}</strong> kamu sudah aktif
                @if ($subscription?->expires_at)
                    hingga <strong>{{ $subscription->expires_at->format('d M Y') }}</strong>
                @endif
            </p>
            <p class="text-sm text-slate-400 mb-8">
                Invoice telah dikirim ke {{ $subscription?->user->email }}
            </p>
            <button
                wire:click="goToDashboard"
                class="bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3 px-8 rounded-xl transition-all">
                Mulai Belajar Sekarang →
            </button>

        {{-- FAILED STATE --}}
        @elseif ($isFailed)
            <div class="mb-6 flex justify-center">
                <div class="w-20 h-20 rounded-full bg-red-100 flex items-center justify-center">
                    <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
            </div>
            <h1 class="text-2xl font-bold text-red-600 mb-2">Pembayaran Gagal</h1>
            @if ($subscription?->notes)
                <p class="text-sm text-slate-500 mb-6">{{ $subscription->notes }}</p>
            @else
                <p class="text-sm text-slate-500 mb-6">Pembayaran tidak dapat diselesaikan. Silakan coba lagi.</p>
            @endif
            <div class="flex justify-center gap-4 flex-wrap">
                <button
                    wire:click="retryPayment"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3 px-8 rounded-xl transition-all">
                    Coba Lagi
                </button>
                <button
                    wire:click="chooseOtherPlan"
                    class="border-2 border-slate-300 text-slate-700 hover:border-slate-400 font-semibold py-3 px-8 rounded-xl transition-all">
                    Pilih Paket Lain
                </button>
            </div>

        {{-- PENDING / POLLING STATE --}}
        @else
            @if ($pollTimeout)
                <div class="mb-6 flex justify-center">
                    <div class="w-20 h-20 rounded-full bg-yellow-100 flex items-center justify-center">
                        <svg class="w-10 h-10 text-yellow-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                </div>
                <h1 class="text-xl font-bold text-slate-800 mb-2">Verifikasi Sedang Diproses</h1>
                <p class="text-slate-500 mb-6">Pembayaran kamu sedang dikonfirmasi. Cek email atau dashboard untuk status terbaru.</p>
                <button
                    wire:click="goToDashboard"
                    class="bg-slate-700 hover:bg-slate-800 text-white font-semibold py-3 px-8 rounded-xl transition-all">
                    Cek Status di Dashboard
                </button>
            @else
                <div class="mb-6 flex justify-center">
                    <svg class="animate-spin w-16 h-16 text-orange-500" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                </div>
                <h1 class="text-xl font-bold text-slate-800 mb-2">Memverifikasi Pembayaran...</h1>
                <p class="text-slate-500">Mohon tunggu sebentar, kami sedang mengkonfirmasi pembayaran kamu.</p>

                {{-- Alpine polling every 3 seconds --}}
                <div x-data="{
                        interval: null,
                        init() {
                            this.interval = setInterval(() => {
                                $wire.dispatch('check-payment-status');
                            }, 3000);
                        }
                    }"></div>
            @endif
        @endif

    </div>

</div>

<style>
@keyframes draw-circle {
    to { stroke-dashoffset: 0; }
}
@keyframes draw-check {
    to { stroke-dashoffset: 0; }
}
</style>
