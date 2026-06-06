@php
    $category         = $hasil['category'] ?? null;
    $totalMateri      = $hasil['total_materi'] ?? 0;
    $completedMateri  = $hasil['completed_materi'] ?? 0;
    $totalQuiz        = $hasil['total_quiz'] ?? 0;
    $completedQuiz    = $hasil['completed_quiz'] ?? 0;
    $avgQuizScore     = $hasil['avg_quiz_score'] ?? null;
    $totalTryout      = $hasil['total_tryout'] ?? 0;
    $completedTryout  = $hasil['completed_tryout'] ?? 0;
    $avgTryoutScore   = $hasil['avg_tryout_score'] ?? null;
    $bestTryoutScore  = $hasil['best_tryout_score'] ?? null;
    $overallPct       = $hasil['overall_progress_pct'] ?? 0;
    $weakAreas        = $hasil['weak_areas'] ?? [];
    $completionStatus = $hasil['completion_status'] ?? 'not_started';

    $statusBadge = match ($completionStatus) {
        'completed'  => ['bg' => 'bg-green-100',  'text' => 'text-green-700',  'label' => 'Selesai'],
        'in_progress'=> ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-700', 'label' => 'Sedang Belajar'],
        default      => ['bg' => 'bg-slate-100',  'text' => 'text-slate-600',  'label' => 'Belum Dimulai'],
    };

    $materiPct  = $totalMateri > 0  ? min(100, (int) round(($completedMateri / $totalMateri) * 100)) : 0;
    $quizPct    = $totalQuiz > 0    ? min(100, (int) round(($completedQuiz / $totalQuiz) * 100)) : 0;
    $tryoutPct  = $totalTryout > 0  ? min(100, (int) round(($completedTryout / $totalTryout) * 100)) : 0;

    // SVG circle progress ring
    $r = 52; $circ = 2 * pi() * $r;
    $dashOffset = $circ - ($overallPct / 100) * $circ;
@endphp

<div class="space-y-6">

    {{-- Page header --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Hasil Pembelajaran</h1>
        @if ($category)
            <p class="mt-1 text-sm text-slate-500">{{ $category->name }}</p>
        @endif
    </div>

    {{-- Hero summary card --}}
    <div class="rounded-xl bg-white shadow-sm p-6 flex flex-col sm:flex-row items-center gap-6">
        {{-- Circular progress ring --}}
        <div class="relative shrink-0 flex items-center justify-center" style="width: 128px; height: 128px;">
            <svg width="128" height="128" viewBox="0 0 128 128" class="-rotate-90">
                <circle cx="64" cy="64" r="{{ $r }}" fill="none" stroke="#e2e8f0" stroke-width="10" />
                <circle cx="64" cy="64" r="{{ $r }}" fill="none" stroke="#F97316" stroke-width="10"
                        stroke-linecap="round"
                        stroke-dasharray="{{ $circ }}"
                        stroke-dashoffset="{{ $dashOffset }}"
                        style="transition: stroke-dashoffset 1s ease;" />
            </svg>
            <div class="absolute inset-0 flex flex-col items-center justify-center">
                <span class="text-2xl font-bold text-slate-800">{{ $overallPct }}%</span>
                <span class="text-xs text-slate-400">Selesai</span>
            </div>
        </div>

        <div class="flex-1 text-center sm:text-left">
            <div class="flex items-center justify-center sm:justify-start gap-2 mb-3">
                <span class="text-lg font-bold text-slate-800">{{ $category?->name }}</span>
                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $statusBadge['bg'] }} {{ $statusBadge['text'] }}">
                    {{ $statusBadge['label'] }}
                </span>
            </div>
            <p class="text-sm text-slate-500">
                Kamu telah menyelesaikan {{ $completedMateri + $completedQuiz + $completedTryout }} dari
                {{ $totalMateri + $totalQuiz + $totalTryout }} langkah pembelajaran.
            </p>
            @if ($completionStatus === 'completed')
                <p class="mt-2 text-sm font-medium text-green-600">
                    🎉 Selamat! Kamu telah menyelesaikan seluruh paket pembelajaran ini.
                </p>
            @endif
        </div>
    </div>

    {{-- Stats grid --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        {{-- Materi --}}
        <div class="rounded-xl bg-white shadow-sm p-5">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center">
                    <x-icon name="o-book-open" class="w-5 h-5 text-blue-600" />
                </div>
                <div>
                    <p class="text-xs text-slate-400">Materi</p>
                    <p class="text-lg font-bold text-slate-800">{{ $completedMateri }}/{{ $totalMateri }} Selesai</p>
                </div>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-2">
                <div class="bg-blue-500 h-2 rounded-full" style="width: {{ $materiPct }}%"></div>
            </div>
            <p class="mt-1.5 text-xs text-slate-400 text-right">{{ $materiPct }}%</p>
        </div>

        {{-- Quiz --}}
        <div class="rounded-xl bg-white shadow-sm p-5">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-lg bg-purple-50 flex items-center justify-center">
                    <x-icon name="o-clipboard-document-list" class="w-5 h-5 text-purple-600" />
                </div>
                <div>
                    <p class="text-xs text-slate-400">Quiz</p>
                    <p class="text-lg font-bold text-slate-800">{{ $completedQuiz }}/{{ $totalQuiz }} Selesai</p>
                    @if ($avgQuizScore !== null)
                        <p class="text-xs text-purple-600 font-medium">Rata-rata: {{ $avgQuizScore }}</p>
                    @endif
                </div>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-2">
                <div class="bg-purple-500 h-2 rounded-full" style="width: {{ $quizPct }}%"></div>
            </div>
            <p class="mt-1.5 text-xs text-slate-400 text-right">{{ $quizPct }}%</p>
        </div>

        {{-- Try Out --}}
        <div class="rounded-xl bg-white shadow-sm p-5">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-lg bg-orange-50 flex items-center justify-center">
                    <x-icon name="o-trophy" class="w-5 h-5 text-orange-500" />
                </div>
                <div>
                    <p class="text-xs text-slate-400">Try Out</p>
                    <p class="text-lg font-bold text-slate-800">{{ $completedTryout }}/{{ $totalTryout }} Selesai</p>
                    @if ($bestTryoutScore !== null)
                        <p class="text-xs text-orange-600 font-medium">Terbaik: {{ $bestTryoutScore }}</p>
                    @endif
                    @if ($avgTryoutScore !== null)
                        <p class="text-xs text-slate-400">Rata-rata: {{ $avgTryoutScore }}</p>
                    @endif
                </div>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-2">
                <div class="bg-orange-500 h-2 rounded-full" style="width: {{ $tryoutPct }}%"></div>
            </div>
            <p class="mt-1.5 text-xs text-slate-400 text-right">{{ $tryoutPct }}%</p>
        </div>
    </div>

    {{-- Weak areas --}}
    @if (count($weakAreas) > 0)
        <div class="rounded-xl bg-white shadow-sm overflow-hidden">
            <div class="border-l-4 border-yellow-400 px-5 py-4 bg-yellow-50">
                <h3 class="font-semibold text-yellow-800 text-sm">⚠️ Area yang Perlu Ditingkatkan</h3>
                <p class="text-xs text-yellow-600 mt-0.5">Kamu mendapat nilai di bawah 60 pada langkah-langkah berikut.</p>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach ($weakAreas as $area)
                    <div class="px-5 py-4 flex items-center justify-between gap-4">
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-slate-800 text-sm truncate">{{ $area['path']->title }}</p>
                            <span class="inline-block mt-1 text-xs font-semibold px-2 py-0.5 rounded-full bg-red-50 text-red-600">
                                Nilai: {{ number_format($area['score'], 1) }}
                            </span>
                        </div>
                        @if ($area['path']->quiz_id)
                            <a href="{{ route('user.quiz.pre-exam', $area['path']->quiz_id) }}"
                               class="shrink-0 px-3 py-1.5 rounded-md border border-orange-300 text-orange-600 text-xs font-medium hover:bg-orange-50 transition-colors">
                                Ulangi Sekarang
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- CTA bottom bar --}}
    <div class="flex items-center justify-between gap-3 flex-wrap">
        <a href="{{ route('learning.roadmap', $categoryId) }}"
           class="px-5 py-2.5 rounded-md border border-slate-200 text-slate-600 text-sm font-medium hover:bg-slate-50 transition-colors">
            ← Kembali ke Roadmap
        </a>
        <a href="{{ route('learning.packages') }}"
           class="px-5 py-2.5 rounded-md bg-[#F97316] text-white text-sm font-semibold hover:bg-orange-600 transition-colors">
            Pilih Paket Lain
        </a>
    </div>

</div>
