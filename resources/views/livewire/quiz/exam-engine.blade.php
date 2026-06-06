<div>
    {{-- ============================================================
         STICKY EXAM HEADER — countdown driven purely by Alpine.js.
         $remainingSeconds is server-computed from started_at + duration_minutes,
         so a page refresh always resumes from the correct remaining time.
    ============================================================ --}}
    <div class="sticky top-0 z-30 bg-white border-b border-slate-200 shadow-sm">
        <div class="flex items-center justify-between px-4 py-3 max-w-screen-xl mx-auto">
            <span class="font-semibold text-slate-800 truncate text-sm sm:text-base">
                {{ $currentQuestion?->quiz->title ?? 'Ujian' }}
            </span>

            <div
                x-data="{
                    remaining: {{ $remainingSeconds }},
                    timer: null,
                    init() {
                        this.timer = setInterval(() => {
                            if (this.remaining > 0) {
                                this.remaining--;
                            } else {
                                clearInterval(this.timer);
                                $wire.submit();
                            }
                        }, 1000);
                    },
                    get hms() {
                        const h = String(Math.floor(this.remaining / 3600)).padStart(2, '0');
                        const m = String(Math.floor((this.remaining % 3600) / 60)).padStart(2, '0');
                        const s = String(this.remaining % 60).padStart(2, '0');
                        return `${h}:${m}:${s}`;
                    }
                }"
                class="font-mono text-xl font-bold tabular-nums"
                :class="remaining < 300 ? 'text-red-600' : 'text-slate-700'"
                x-text="hms"
            ></div>

            <span class="text-xs text-slate-400 hidden sm:block">
                Soal {{ $questions->search(fn ($q) => $q->id === $currentQuestion?->id) + 1 }}
                / {{ $questions->count() }}
            </span>
        </div>
    </div>

    {{-- ============================================================
         BODY — two columns on desktop, stacked on mobile
    ============================================================ --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 p-4 max-w-screen-xl mx-auto">

        {{-- LEFT: Question panel --}}
        <div class="lg:col-span-8">
            <x-card class="bg-base-100 rounded-xl shadow-sm">
                @if ($currentQuestion)
                    <div class="space-y-4">
                        <p class="text-xs font-medium text-slate-400 uppercase tracking-wide">
                            Soal {{ $questions->search(fn ($q) => $q->id === $currentQuestion->id) + 1 }}
                            dari {{ $questions->count() }}
                            @if ($currentQuestion->sub_test)
                                &mdash; {{ $currentQuestion->sub_test->label() }}
                            @endif
                        </p>

                        <div class="prose prose-sm max-w-none text-slate-800">
                            {!! $currentQuestion->question_text !!}
                        </div>

                        {{-- Options A–E --}}
                        <div class="space-y-2 mt-4">
                            @foreach (['a', 'b', 'c', 'd', 'e'] as $opt)
                                @php
                                    $optKey     = 'opt_'.$opt;
                                    $isSelected = ($answers[$currentQuestion->id] ?? null) === $opt;
                                @endphp

                                <button
                                    wire:click.throttle.500ms="saveAnswer({{ $currentQuestion->id }}, '{{ $opt }}')"
                                    class="w-full flex items-center gap-3 p-3 rounded-lg border text-left transition-all duration-100
                                           {{ $isSelected
                                               ? 'border-orange-500 bg-orange-50'
                                               : 'border-slate-300 bg-white hover:bg-slate-50' }}"
                                >
                                    <span class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold shrink-0 transition-colors
                                                 {{ $isSelected
                                                     ? 'bg-orange-500 text-white'
                                                     : 'bg-slate-100 text-slate-600' }}">
                                        {{ strtoupper($opt) }}
                                    </span>
                                    <span class="text-sm text-slate-700">{{ $currentQuestion->$optKey }}</span>
                                </button>
                            @endforeach
                        </div>

                        {{-- Ragu-ragu toggle --}}
                        <button
                            wire:click="toggleDoubt({{ $currentQuestion->id }})"
                            class="mt-2 flex items-center gap-1 text-sm transition-colors
                                   {{ in_array($currentQuestion->id, $doubtQuestionIds)
                                       ? 'text-yellow-600 font-semibold'
                                       : 'text-slate-400 hover:text-slate-600' }}"
                        >
                            <span>{{ in_array($currentQuestion->id, $doubtQuestionIds) ? '★' : '☆' }}</span>
                            <span>{{ in_array($currentQuestion->id, $doubtQuestionIds) ? 'Ditandai ragu-ragu' : 'Tandai ragu-ragu' }}</span>
                        </button>
                    </div>
                @else
                    <p class="text-slate-500 text-sm">Tidak ada soal ditemukan.</p>
                @endif
            </x-card>
        </div>

        {{-- RIGHT: Navigation panel — below question panel on mobile --}}
        <div class="lg:col-span-4">
            <x-card class="bg-base-100 rounded-xl shadow-sm">
                {{-- Sub-test segmented tabs (only visible if quiz has multiple sub-tests) --}}
                @if ($tabs->count() > 1)
                    <div class="bg-slate-100 p-1 rounded-lg flex gap-1 mb-4">
                        @foreach ($tabs->keys() as $tabKey)
                            <button
                                wire:click="$set('activeTab', '{{ $tabKey }}')"
                                class="flex-1 py-1 rounded-md text-xs font-semibold transition-all
                                       {{ $activeTab === $tabKey
                                           ? 'bg-orange-500 text-white shadow-sm'
                                           : 'text-slate-600 hover:bg-white' }}"
                            >
                                {{ strtoupper($tabKey) }}
                            </button>
                        @endforeach
                    </div>
                @endif

                {{-- Question number grid --}}
                <div class="flex flex-wrap gap-1">
                    @foreach (($tabs[$activeTab] ?? $questions) as $q)
                        @php
                            $isAnswered = isset($answers[$q->id]);
                            $isDoubt    = in_array($q->id, $doubtQuestionIds);
                            $isActive   = $q->id === ($currentQuestion?->id);
                            $num        = $questions->search(fn ($x) => $x->id === $q->id) + 1;
                        @endphp

                        <button
                            wire:click="goToQuestion({{ $q->id }})"
                            class="w-10 h-10 rounded-sm text-xs font-medium flex items-center justify-center transition-colors
                                   {{ $isActive
                                       ? 'border-2 border-orange-500 bg-white text-orange-600'
                                       : ($isDoubt
                                           ? 'bg-yellow-500 text-white'
                                           : ($isAnswered
                                               ? 'bg-slate-400 text-white'
                                               : 'bg-white border border-slate-300 text-slate-600')) }}"
                        >
                            {{ $num }}
                        </button>
                    @endforeach
                </div>

                {{-- Legend --}}
                <div class="mt-4 flex flex-wrap gap-3 text-xs text-slate-500">
                    <span class="flex items-center gap-1">
                        <span class="w-3 h-3 rounded-sm bg-slate-400 inline-block"></span>Dijawab
                    </span>
                    <span class="flex items-center gap-1">
                        <span class="w-3 h-3 rounded-sm bg-yellow-500 inline-block"></span>Ragu
                    </span>
                    <span class="flex items-center gap-1">
                        <span class="w-3 h-3 rounded-sm border border-slate-300 inline-block"></span>Belum
                    </span>
                    <span class="flex items-center gap-1">
                        <span class="w-3 h-3 rounded-sm border-2 border-orange-500 inline-block"></span>Aktif
                    </span>
                </div>

                {{-- Submit button --}}
                <div class="mt-4 pt-4 border-t border-slate-100">
                    <button
                        wire:click="submit"
                        wire:loading.attr="disabled"
                        wire:target="submit"
                        :disabled="$wire.isSubmitting"
                        class="w-full btn bg-[#F97316] hover:bg-orange-600 text-white border-[#F97316] rounded-md disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <span wire:loading.remove wire:target="submit">Kumpulkan Ujian</span>
                        <span wire:loading wire:target="submit">Menyimpan...</span>
                    </button>
                </div>
            </x-card>
        </div>
    </div>
</div>
