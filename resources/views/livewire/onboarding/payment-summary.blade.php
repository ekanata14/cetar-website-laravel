<div class="max-w-5xl mx-auto px-4">

    {{-- Progress Stepper --}}
    <div class="flex items-center justify-center mb-10">
        <div class="flex items-center gap-0">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center text-white text-sm font-bold">✓</div>
                <span class="text-sm font-medium text-green-600 hidden sm:inline">Daftar</span>
            </div>
            <div class="h-px w-12 bg-green-300 mx-2"></div>
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center text-white text-sm font-bold">✓</div>
                <span class="text-sm font-medium text-green-600 hidden sm:inline">Pilih Paket</span>
            </div>
            <div class="h-px w-12 bg-orange-300 mx-2"></div>
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-orange-500 flex items-center justify-center text-white text-sm font-bold">3</div>
                <span class="text-sm font-bold text-orange-600 hidden sm:inline">Pembayaran</span>
            </div>
            <div class="h-px w-12 bg-slate-200 mx-2"></div>
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-slate-500 text-sm font-bold">4</div>
                <span class="text-sm text-slate-400 hidden sm:inline">Selesai</span>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-[1fr_380px] gap-6">

        {{-- Left: Order Summary --}}
        <div class="rounded-xl bg-white shadow-sm p-6">
            <h2 class="text-lg font-bold text-slate-800 mb-5">Ringkasan Pesanan</h2>

            <div class="flex items-start justify-between gap-4 mb-4">
                <div>
                    <p class="text-xl font-semibold text-slate-800">{{ $summary['plan_name'] ?? '' }}</p>
                    <span class="inline-block mt-1 text-xs font-medium bg-orange-100 text-orange-700 px-2 py-0.5 rounded-full">
                        {{ ucfirst($summary['plan_type'] ?? '') }}
                    </span>
                </div>
            </div>

            @if (!empty($summary['plan_features']))
                <ul class="space-y-2 mb-6">
                    @foreach ($summary['plan_features'] as $feature)
                        <li class="flex items-center gap-2 text-sm text-slate-600">
                            <svg class="w-4 h-4 text-green-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $feature }}
                        </li>
                    @endforeach
                </ul>
            @endif

            <div class="border-t border-slate-200 pt-4 space-y-3">
                <div class="flex justify-between text-sm text-slate-600">
                    <span>Subtotal</span>
                    <span>{{ $summary['amount_formatted'] ?? '' }}</span>
                </div>
                <div class="flex justify-between text-sm text-slate-500">
                    <span>Pajak</span>
                    <span>Sudah termasuk pajak</span>
                </div>
                <div class="flex justify-between items-center pt-2 border-t border-slate-200">
                    <span class="font-bold text-slate-800">Total</span>
                    <span class="text-2xl font-bold text-orange-500">{{ $summary['amount_formatted'] ?? '' }}</span>
                </div>
            </div>

            <p class="mt-4 text-xs text-slate-400">No. Invoice: {{ $summary['invoice_number'] ?? '' }}</p>

            <button wire:click="changePackage" class="mt-4 text-sm text-slate-400 underline hover:text-slate-600 transition-colors">
                Ganti Paket
            </button>
        </div>

        {{-- Right: Payment Action --}}
        <div class="rounded-xl bg-white shadow-sm p-6 flex flex-col gap-5">
            <h2 class="text-lg font-bold text-slate-800">Selesaikan Pembayaran</h2>

            {{-- Countdown Timer --}}
            @php
                $dueAt = $summary['payment_due_at'] ?? now()->addHour()->toIso8601String();
                $dueTimestamp = \Carbon\Carbon::parse($dueAt)->timestamp * 1000;
            @endphp
            <div x-data="{
                    dueAt: {{ $dueTimestamp }},
                    seconds: 0,
                    interval: null,
                    init() {
                        this.seconds = Math.max(0, Math.floor((this.dueAt - Date.now()) / 1000));
                        this.interval = setInterval(() => {
                            this.seconds = Math.max(0, Math.floor((this.dueAt - Date.now()) / 1000));
                            if (this.seconds <= 0) clearInterval(this.interval);
                        }, 1000);
                    },
                    formatCountdown(s) {
                        const m = Math.floor(s / 60);
                        const sec = s % 60;
                        return String(m).padStart(2, '0') + ':' + String(sec).padStart(2, '0');
                    }
                }">
                <div :class="seconds < 300 ? 'bg-red-50 border border-red-200 rounded-lg p-3' : 'bg-slate-50 border border-slate-200 rounded-lg p-3'">
                    <p class="text-xs text-slate-500 mb-1">Batas waktu pembayaran</p>
                    <p class="font-mono text-lg font-bold" :class="seconds < 300 ? 'text-red-500' : 'text-slate-700'"
                       x-text="formatCountdown(seconds)">60:00</p>
                </div>
            </div>

            {{-- Email info --}}
            <div class="bg-blue-50 rounded-lg p-4 text-sm text-blue-700">
                Invoice akan dikirim ke <strong>{{ $summary['user_email'] ?? '' }}</strong> setelah kamu melanjutkan pembayaran.
            </div>

            {{-- Terms --}}
            <label class="flex items-start gap-3 cursor-pointer">
                <input
                    type="checkbox"
                    wire:model="agreedToTerms"
                    class="mt-0.5 accent-orange-500 w-4 h-4 rounded">
                <span class="text-sm text-slate-600">
                    Saya menyetujui
                    <a href="#" class="text-orange-500 underline">Syarat &amp; Ketentuan Cetar</a>
                </span>
            </label>

            {{-- Error message --}}
            @error('payment')
                <div class="bg-red-50 border border-red-200 rounded-lg p-3 text-sm text-red-600">
                    {{ $message }}
                </div>
            @enderror

            {{-- CTA Button --}}
            <button
                wire:click="proceedToPayment"
                wire:loading.attr="disabled"
                wire:loading.class="opacity-70 cursor-not-allowed"
                @if($isProcessing) disabled @endif
                class="w-full bg-orange-500 hover:bg-orange-600 disabled:opacity-50 disabled:cursor-not-allowed
                       text-white font-semibold py-3 px-6 rounded-md transition-all duration-300
                       flex items-center justify-center gap-2">
                <span wire:loading.remove wire:target="proceedToPayment">
                    Lanjutkan ke Pembayaran →
                </span>
                <span wire:loading wire:target="proceedToPayment" class="flex items-center gap-2">
                    <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                    Mengalihkan ke DOKU...
                </span>
            </button>

            {{-- Trust signals --}}
            <div class="flex items-center justify-center gap-4 mt-1 text-xs text-slate-400">
                <span class="flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    SSL Secured
                </span>
                <span class="flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    Powered by DOKU
                </span>
                <span class="flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                    VA / QRIS / Kartu Kredit
                </span>
            </div>
        </div>

    </div>
</div>
