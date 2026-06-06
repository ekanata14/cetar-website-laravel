<div>
    <x-header
        title="Hasil & Pembahasan: {{ $attempt->quiz->title }}"
        subtitle="Diselesaikan pada {{ $attempt->completed_at->format('d M Y, H:i') }}"
    />

    {{-- ============================================================
         SCORE SUMMARY CARD
    ============================================================ --}}
    <x-card class="bg-base-100 rounded-xl shadow-sm mb-6">
        {{-- Big score number + pass/fail badge --}}
        <div class="flex flex-col items-center py-6">
            <div class="text-7xl font-bold tabular-nums"
                 style="color: {{ $attempt->score >= 70 ? '#10B981' : '#EF4444' }}">
                {{ number_format($attempt->score, 1) }}
            </div>
            <p class="text-slate-500 mt-1 text-sm">dari 100</p>

            <span class="mt-3 px-4 py-1 rounded-full text-sm font-bold text-white"
                  style="background-color: {{ $attempt->score >= 70 ? '#10B981' : '#EF4444' }}">
                {{ $attempt->score >= 70 ? 'LULUS' : 'TIDAK LULUS' }}
            </span>
        </div>

        {{-- Correct / Incorrect / Unanswered --}}
        <div class="grid grid-cols-3 gap-4 text-center border-t border-slate-100 pt-5">
            <div>
                <p class="text-3xl font-bold" style="color: #10B981">{{ $correctCount }}</p>
                <p class="text-xs text-slate-500 mt-1">Benar</p>
            </div>
            <div>
                <p class="text-3xl font-bold" style="color: #EF4444">{{ $incorrectCount }}</p>
                <p class="text-xs text-slate-500 mt-1">Salah</p>
            </div>
            <div>
                <p class="text-3xl font-bold text-slate-400">{{ $unansweredCount }}</p>
                <p class="text-xs text-slate-500 mt-1">Tidak dijawab</p>
            </div>
        </div>

        {{-- Meta info --}}
        <div class="mt-4 border-t border-slate-100 pt-4 grid grid-cols-2 sm:grid-cols-3 gap-2 text-sm text-slate-600">
            <div>
                <span class="text-slate-400">Total soal:</span>
                <span class="font-medium ml-1">{{ $questions->count() }}</span>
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

    {{-- ============================================================
         PER-QUESTION BREAKDOWN
    ============================================================ --}}
    <h2 class="text-base font-semibold text-slate-700 mb-3">Pembahasan Soal</h2>

    <div class="space-y-4">
        @foreach ($questions as $index => $question)
            @php
                $answer       = $answersMap[$question->id] ?? null;
                $selectedOpt  = $answer?->selected_opt;
                $isCorrect    = $answer?->is_correct;
                $isUnanswered = is_null($answer);
            @endphp

            <x-card class="bg-base-100 rounded-xl shadow-sm">

                {{-- Question header: number + sub_test + status badge --}}
                <div class="flex items-center justify-between gap-3 mb-3">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wide">
                        Soal {{ $index + 1 }}
                        @if ($question->sub_test)
                            &mdash; {{ $question->sub_test->label() }}
                        @endif
                    </span>

                    @if ($isUnanswered)
                        <span class="shrink-0 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-500">
                            Tidak dijawab
                        </span>
                    @elseif ($isCorrect)
                        <span class="shrink-0 px-2.5 py-0.5 rounded-full text-xs font-semibold text-white"
                              style="background-color: #10B981">
                            Benar
                        </span>
                    @else
                        <span class="shrink-0 px-2.5 py-0.5 rounded-full text-xs font-semibold text-white"
                              style="background-color: #EF4444">
                            Salah
                        </span>
                    @endif
                </div>

                {{-- Question text --}}
                <div class="prose prose-sm max-w-none text-slate-800 mb-4">
                    {!! $question->question_text !!}
                </div>

                {{-- Options A–E --}}
                <div class="space-y-2">
                    @foreach (['a', 'b', 'c', 'd', 'e'] as $opt)
                        @php
                            $optKey        = 'opt_' . $opt;
                            $isCorrectOpt  = $question->correct_opt === $opt;
                            $isSelectedOpt = $selectedOpt === $opt;
                        @endphp

                        <div class="flex items-start gap-3 p-3 rounded-lg border
                            @if ($isCorrectOpt) border-[#10B981] bg-emerald-50
                            @elseif ($isSelectedOpt) border-[#EF4444] bg-red-50
                            @else border-slate-200 bg-white
                            @endif">

                            {{-- Letter circle --}}
                            <span
                                class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold shrink-0"
                                @if ($isCorrectOpt)      style="background-color: #10B981; color: white"
                                @elseif ($isSelectedOpt) style="background-color: #EF4444; color: white"
                                @else                    style="background-color: #CBD5E1; color: #475569"
                                @endif
                            >
                                {{ strtoupper($opt) }}
                            </span>

                            {{-- Option text --}}
                            <span class="flex-1 text-sm
                                @if ($isCorrectOpt) text-emerald-800
                                @elseif ($isSelectedOpt) text-red-700
                                @else text-slate-700
                                @endif">
                                {{ $question->$optKey }}
                            </span>

                            {{-- Inline markers --}}
                            <div class="shrink-0 text-xs font-medium flex flex-col items-end gap-0.5 min-w-max">
                                @if ($isCorrectOpt)
                                    <span style="color: #10B981">✓ Kunci jawaban</span>
                                @endif
                                @if ($isSelectedOpt && $isCorrectOpt)
                                    <span style="color: #10B981">✓ Jawaban kamu</span>
                                @elseif ($isSelectedOpt)
                                    <span style="color: #EF4444">✗ Jawaban kamu</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Short explanation — always visible --}}
                @if ($question->short_explanation)
                    <div class="mt-4 p-3 rounded-lg border border-blue-200 bg-blue-50 text-sm text-blue-800">
                        <p class="text-xs font-semibold text-blue-500 uppercase tracking-wide mb-1">
                            Penjelasan Singkat
                        </p>
                        {{ $question->short_explanation }}
                    </div>
                @endif

                {{-- Detail explanation — Alpine collapsible --}}
                @if ($question->detail_explanation)
                    <div x-data="{ open: false }" class="mt-2">
                        <button
                            @click="open = !open"
                            class="text-xs font-medium text-orange-500 hover:text-orange-600 flex items-center gap-1"
                        >
                            <span x-text="open ? '▲ Sembunyikan pembahasan lengkap' : '▼ Lihat pembahasan lengkap'"></span>
                        </button>
                        <div
                            x-show="open"
                            x-transition
                            class="mt-2 p-3 rounded-lg border border-slate-200 bg-slate-50 prose prose-sm max-w-none text-slate-700"
                        >
                            {!! $question->detail_explanation !!}
                        </div>
                    </div>
                @endif

            </x-card>
        @endforeach
    </div>

    {{-- Back button --}}
    <div class="mt-6">
        <x-button
            link="{{ route('user.dashboard') }}"
            class="btn bg-[#F97316] hover:bg-orange-600 text-white border-[#F97316] rounded-md"
        >
            Kembali ke Dashboard
        </x-button>
    </div>
</div>
