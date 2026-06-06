<div class="space-y-6">

    {{-- WELCOME BANNER --}}
    <x-card class="rounded-2xl shadow-md overflow-hidden"
            style="background: linear-gradient(to right, #F97316, #fb923c); color: white;">
        <div class="flex items-center justify-between flex-wrap gap-4 py-2">
            <div>
                <h1 class="text-2xl font-bold">Selamat datang, {{ auth()->user()->name }}!</h1>
                <p class="mt-1 text-sm" style="opacity: 0.9">
                    Latih kemampuan kamu dengan Try Out di bawah ini.
                </p>
            </div>
            <div class="shrink-0 hidden sm:block" style="opacity: 0.25">
                <x-icon name="o-academic-cap" class="w-16 h-16" />
            </div>
        </div>
    </x-card>

    {{-- LANJUTKAN BELAJAR --}}
    @if ($recentProgress->isNotEmpty())
        <div>
            <h2 class="text-base font-semibold text-slate-700 mb-3">Lanjutkan Belajar</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach ($recentProgress as $progress)
                    @php
                        $typeValue   = $progress->type->value;
                        $isMateri    = $typeValue === 'materi';
                        // Skip orphaned records with no target
                        if ($isMateri && ! $progress->content_id) { continue; }
                        if (! $isMateri && ! $progress->quiz_id) { continue; }
                        $title       = $isMateri ? ($progress->content->title ?? '-') : ($progress->quiz->title ?? '-');
                        $category    = $isMateri ? ($progress->content->category ?? null) : ($progress->quiz->category ?? null);
                        $resumeUrl   = $isMateri
                            ? route('learning.materi', $progress->content_id)
                            : route('user.quiz.pre-exam', $progress->quiz_id);
                        $typeBadge   = match ($typeValue) {
                            'materi'  => ['label' => 'Materi',   'color' => '#3b82f6'],
                            'quiz'    => ['label' => 'Quiz',     'color' => '#8b5cf6'],
                            'tryout'  => ['label' => 'Try Out',  'color' => '#F97316'],
                            default   => ['label' => ucfirst($typeValue), 'color' => '#64748b'],
                        };
                        $isCompleted = $progress->status->value === 'completed';
                    @endphp
                    <a href="{{ $resumeUrl }}"
                       class="flex items-center gap-3 bg-white rounded-xl border border-slate-100 shadow-sm px-4 py-3 hover:shadow-md hover:-translate-y-0.5 transition-all duration-150">
                        <div class="shrink-0 w-10 h-10 rounded-lg flex items-center justify-center"
                             style="background-color: {{ $typeBadge['color'] }}20">
                            <x-icon name="{{ $isMateri ? 'o-book-open' : ($typeValue === 'quiz' ? 'o-clipboard-document-list' : 'o-trophy') }}"
                                    class="w-5 h-5" style="color: {{ $typeBadge['color'] }}" />
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-slate-800 truncate">{{ $title }}</p>
                            @if ($category)
                                <p class="text-xs text-slate-400 truncate">{{ $category->name }}</p>
                            @endif
                        </div>
                        <div class="shrink-0 flex items-center gap-1.5 text-orange-500 text-xs font-semibold">
                            {{ $isCompleted ? 'Ulangi' : 'Lanjutkan' }} →
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    {{-- QUIZ GRID --}}
    <div>
        <h2 class="text-base font-semibold text-slate-700 mb-4">Rekomendasi Try Out</h2>

        @if ($quizzes->isEmpty())
            <x-card class="bg-base-100 rounded-xl shadow-sm text-center py-10 text-slate-400 text-sm">
                Belum ada Try Out tersedia.
            </x-card>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($quizzes as $quiz)
                    @php
                        $attempt    = $completedAttempts[$quiz->id] ?? null;
                        $isPassing  = $attempt && $attempt->score >= 70;
                        $isFailing  = $attempt && $attempt->score < 70;
                        $badgeBg    = $isPassing ? '#10B981' : ($isFailing ? '#EF4444' : null);
                        $badgeText  = $isPassing ? 'Lulus' : ($isFailing ? 'Tidak Lulus' : null);
                        $scoreText  = $attempt ? number_format($attempt->score, 1) : null;
                    @endphp

                    <a href="{{ route('user.quiz.pre-exam', $quiz) }}"
                       class="block bg-base-100 rounded-xl shadow-sm border border-base-200 hover:shadow-md hover:-translate-y-0.5 transition-all duration-150">

                        <div class="p-5">
                            {{-- Category badge --}}
                            @if ($quiz->category)
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full"
                                      style="color: #F97316; background-color: #fff7ed">
                                    {{ $quiz->category->name }}
                                </span>
                            @endif

                            {{-- Title --}}
                            <h3 class="mt-2 font-semibold text-slate-800 text-sm leading-snug line-clamp-2">
                                {{ $quiz->title }}
                            </h3>

                            {{-- Meta --}}
                            <div class="mt-3 flex items-center gap-3 text-xs text-slate-400">
                                <span class="flex items-center gap-1">
                                    <x-icon name="o-clock" class="w-3.5 h-3.5" />
                                    {{ $quiz->duration_minutes }} menit
                                </span>
                                <span class="flex items-center gap-1">
                                    <x-icon name="o-question-mark-circle" class="w-3.5 h-3.5" />
                                    {{ $quiz->questions_count }} soal
                                </span>
                            </div>
                        </div>

                        {{-- Status footer --}}
                        <div class="px-5 py-3 border-t border-base-200 flex items-center justify-between">
                            @if ($attempt)
                                <span class="text-xs font-bold text-white px-3 py-1 rounded-full"
                                      style="background-color: {{ $badgeBg }}">
                                    {{ $badgeText }}
                                </span>
                                <span class="text-xs font-semibold tabular-nums"
                                      style="color: {{ $badgeBg }}">
                                    {{ $scoreText }} / 100
                                </span>
                            @else
                                <span class="text-xs font-semibold bg-slate-100 text-slate-400 px-3 py-1 rounded-full">
                                    Belum dikerjakan
                                </span>
                                <x-icon name="o-chevron-right" class="w-4 h-4 text-slate-300" />
                            @endif
                        </div>

                    </a>
                @endforeach
            </div>
        @endif
    </div>

</div>
