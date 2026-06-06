<div>
    <x-header
        title="Hasil Ujian: {{ $attempt->quiz->title }}"
        subtitle="Diselesaikan pada {{ $attempt->completed_at->format('d M Y, H:i') }}"
    />

    {{-- Score summary --}}
    <x-card class="bg-base-100 rounded-xl shadow-sm mb-4">
        <div class="flex flex-col items-center py-6">
            <div class="text-7xl font-bold tabular-nums {{ $attempt->score >= 70 ? 'text-green-600' : 'text-red-500' }}">
                {{ number_format($attempt->score, 1) }}
            </div>
            <p class="text-slate-500 mt-1 text-sm">dari 100</p>

            @if ($attempt->score >= 70)
                <span class="mt-3 inline-flex items-center gap-1 px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm font-medium">
                    Lulus
                </span>
            @else
                <span class="mt-3 inline-flex items-center gap-1 px-3 py-1 rounded-full bg-red-100 text-red-600 text-sm font-medium">
                    Belum Lulus
                </span>
            @endif
        </div>

        <div class="grid grid-cols-3 gap-4 text-center border-t border-slate-100 pt-4">
            <div>
                <p class="text-2xl font-bold text-green-600">{{ $correctCount }}</p>
                <p class="text-xs text-slate-500 mt-0.5">Benar</p>
            </div>
            <div>
                <p class="text-2xl font-bold text-red-500">{{ $incorrectCount }}</p>
                <p class="text-xs text-slate-500 mt-0.5">Salah</p>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-400">{{ $unansweredCount }}</p>
                <p class="text-xs text-slate-500 mt-0.5">Tidak dijawab</p>
            </div>
        </div>

        <div class="mt-4 border-t border-slate-100 pt-4 grid grid-cols-2 sm:grid-cols-3 gap-2 text-sm text-slate-600">
            <div>
                <span class="text-slate-400">Total soal:</span>
                <span class="font-medium ml-1">{{ $totalQuestions }}</span>
            </div>
            <div>
                <span class="text-slate-400">Durasi:</span>
                <span class="font-medium ml-1">{{ $attempt->quiz->duration_minutes }} menit</span>
            </div>
            <div>
                <span class="text-slate-400">Waktu selesai:</span>
                <span class="font-medium ml-1">
                    {{ $attempt->started_at->diffInMinutes($attempt->completed_at) }} menit
                </span>
            </div>
        </div>
    </x-card>

    <div class="flex gap-2">
        <x-button
            link="{{ route('user.dashboard') }}"
            class="btn bg-[#F97316] hover:bg-orange-600 text-white border-[#F97316] rounded-md"
        >
            Kembali ke Dashboard
        </x-button>
    </div>
</div>
