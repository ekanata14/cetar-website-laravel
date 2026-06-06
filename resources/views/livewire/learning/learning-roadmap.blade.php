@php
    $category        = $roadmap['category'] ?? null;
    $steps           = $roadmap['steps'] ?? collect();
    $totalSteps      = $roadmap['total_steps'] ?? 0;
    $completedSteps  = $roadmap['completed_steps'] ?? 0;
    $progressPct     = $roadmap['progress_percentage'] ?? 0;
@endphp

<div class="space-y-6">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-slate-400">
        <a href="{{ route('user.dashboard') }}" class="hover:text-slate-600 transition-colors">Dashboard</a>
        <x-icon name="o-chevron-right" class="w-3.5 h-3.5" />
        <a href="{{ route('learning.packages') }}" class="hover:text-slate-600 transition-colors">Paket Belajar</a>
        <x-icon name="o-chevron-right" class="w-3.5 h-3.5" />
        <span class="text-slate-600 font-medium">{{ $category?->name }}</span>
    </nav>

    {{-- Category header --}}
    @if ($category)
        <div class="rounded-xl p-6 text-white relative overflow-hidden"
             style="background: linear-gradient(135deg, #334155, #1e293b);">
            <div class="relative z-10">
                <div class="flex items-start justify-between gap-4 flex-wrap">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-xl bg-white/10 flex items-center justify-center shrink-0">
                            @if ($category->icon)
                                <x-icon name="o-{{ $category->icon }}" class="w-7 h-7 text-orange-400" />
                            @else
                                <x-icon name="o-academic-cap" class="w-7 h-7 text-orange-400" />
                            @endif
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold">{{ $category->name }}</h1>
                            @if ($category->description)
                                <p class="mt-0.5 text-sm text-white/70">{{ $category->description }}</p>
                            @endif
                        </div>
                    </div>
                    <button wire:click="goToHasil"
                            class="shrink-0 px-4 py-2 rounded-lg border border-white/30 text-white text-sm font-medium
                                   hover:bg-white/10 transition-colors">
                        Lihat Hasil Pembelajaran →
                    </button>
                </div>

                <div class="mt-5">
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-xs text-white/60">Progress keseluruhan</span>
                        <span class="text-xs font-semibold text-white">
                            {{ $completedSteps }} dari {{ $totalSteps }} langkah selesai
                        </span>
                    </div>
                    <div class="w-full bg-white/20 rounded-full h-2">
                        <div class="bg-orange-400 h-2 rounded-full transition-all"
                             style="width: {{ $progressPct }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Roadmap timeline --}}
    @if ($steps->isEmpty())
        <div class="flex flex-col items-center justify-center py-16 text-slate-400 bg-white rounded-xl shadow-sm">
            <x-icon name="o-inbox" class="w-12 h-12 mb-3" />
            <p class="text-sm">Belum ada langkah pembelajaran di paket ini.</p>
        </div>
    @else
        <div class="space-y-0">
            @foreach ($steps as $index => $step)
                @php
                    $status       = $step->progress_status;
                    $score        = $step->progress_score;
                    $isAccessible = $step->is_accessible;
                    $typeValue    = $step->type->value;
                    $isLast       = $loop->last;

                    $typeBadge = match ($typeValue) {
                        'materi'  => ['bg' => 'bg-blue-50',   'text' => 'text-blue-600',   'icon' => 'o-book-open',      'label' => 'Materi'],
                        'quiz'    => ['bg' => 'bg-purple-50', 'text' => 'text-purple-600', 'icon' => 'o-book-open', 'label' => 'Quiz'],
                        'tryout'  => ['bg' => 'bg-orange-50', 'text' => 'text-orange-600', 'icon' => 'o-trophy',         'label' => 'Try Out'],
                        default   => ['bg' => 'bg-slate-50',  'text' => 'text-slate-600',  'icon' => 'o-document',       'label' => ucfirst($typeValue)],
                    };
                @endphp

                <div class="flex gap-4">
                    {{-- Left: status circle + connecting line --}}
                    <div class="flex flex-col items-center">
                        @if ($status === 'completed')
                            <div class="w-10 h-10 rounded-full bg-green-500 border-2 border-green-500 flex items-center justify-center shrink-0 z-10">
                                <x-icon name="o-check" class="w-5 h-5 text-white" />
                            </div>
                        @elseif ($status === 'in_progress')
                            <div class="relative w-10 h-10 shrink-0 z-10">
                                <div class="absolute inset-0 rounded-full bg-orange-100 border-2 border-orange-500 animate-pulse"></div>
                                <div class="absolute inset-0 rounded-full flex items-center justify-center">
                                    <span class="text-sm font-bold text-orange-600">{{ $index + 1 }}</span>
                                </div>
                            </div>
                        @else
                            <div class="w-10 h-10 rounded-full border-2 border-slate-300 bg-white flex items-center justify-center shrink-0 z-10">
                                <span class="text-sm font-semibold text-slate-400">{{ $index + 1 }}</span>
                            </div>
                        @endif

                        @if (! $isLast)
                            <div class="w-0.5 bg-slate-200 flex-1 my-1 min-h-[24px]"></div>
                        @endif
                    </div>

                    {{-- Right: step card --}}
                    <div class="flex-1 pb-6">
                        <div class="rounded-xl border border-slate-100 bg-white shadow-sm transition-all
                            {{ $isAccessible ? 'hover:shadow-md' : 'opacity-60 grayscale' }} relative overflow-hidden">

                            @if (! $isAccessible)
                                <div class="absolute inset-0 z-10 flex items-center justify-center bg-white/70 backdrop-blur-[1px]">
                                    <div class="flex items-center gap-2 text-slate-500 text-sm font-medium">
                                        <x-icon name="o-lock-closed" class="w-4 h-4" />
                                        <span>Konten Premium</span>
                                    </div>
                                </div>
                            @endif

                            <div class="p-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex-1 min-w-0">
                                        {{-- Type badge --}}
                                        <span class="inline-flex items-center gap-1 text-xs font-medium px-2 py-0.5 rounded-full mb-2
                                            {{ $typeBadge['bg'] }} {{ $typeBadge['text'] }}">
                                            <x-icon name="{{ $typeBadge['icon'] }}" class="w-3 h-3" />
                                            {{ $typeBadge['label'] }}
                                        </span>

                                        <h3 class="font-semibold text-slate-800 text-base leading-snug">{{ $step->title }}</h3>

                                        @if ($step->description)
                                            <p class="mt-1 text-sm text-slate-500">{{ $step->description }}</p>
                                        @endif
                                    </div>

                                    {{-- Score badge for completed quiz/tryout --}}
                                    @if ($score !== null && in_array($typeValue, ['quiz', 'tryout']))
                                        <div class="shrink-0 text-right">
                                            <span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-full
                                                {{ $score >= 60 ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-600' }}">
                                                Nilai: {{ number_format($score, 1) }}
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                {{-- Action buttons --}}
                                @if ($isAccessible)
                                    <div class="mt-4 flex items-center gap-2 flex-wrap">
                                        @if ($status === 'completed' && in_array($typeValue, ['quiz', 'tryout']))
                                            @if ($step->quiz_id)
                                                <a href="{{ route('user.quiz.pre-exam', $step->quiz_id) }}"
                                                   class="px-3 py-1.5 rounded-md border border-slate-200 text-slate-600 text-xs font-medium hover:bg-slate-50 transition-colors">
                                                    Ulangi
                                                </a>
                                            @endif
                                        @endif

                                        @if ($typeValue === 'materi')
                                            <button wire:click="openMateri({{ $step->content_id }})"
                                                    class="px-4 py-1.5 rounded-md text-sm font-semibold text-white transition-colors
                                                        {{ $status === 'completed' ? 'bg-green-500 hover:bg-green-600' : 'bg-[#F97316] hover:bg-orange-600' }}">
                                                @if ($status === 'completed')
                                                    Selesai ✓
                                                @elseif ($status === 'in_progress')
                                                    <span class="flex items-center gap-1.5">
                                                        <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                                                        Lanjutkan
                                                    </span>
                                                @else
                                                    Mulai
                                                @endif
                                            </button>
                                        @elseif ($typeValue === 'quiz')
                                            <button wire:click="openQuiz({{ $step->quiz_id }})"
                                                    class="px-4 py-1.5 rounded-md text-sm font-semibold text-white transition-colors
                                                        {{ $status === 'completed' ? 'bg-green-500 hover:bg-green-600' : 'bg-[#F97316] hover:bg-orange-600' }}">
                                                @if ($status === 'completed')
                                                    Selesai ✓
                                                @elseif ($status === 'in_progress')
                                                    <span class="flex items-center gap-1.5">
                                                        <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                                                        Lanjutkan
                                                    </span>
                                                @else
                                                    Mulai
                                                @endif
                                            </button>
                                        @elseif ($typeValue === 'tryout')
                                            <button wire:click="openTryOut({{ $step->quiz_id }})"
                                                    class="px-4 py-1.5 rounded-md text-sm font-semibold text-white transition-colors
                                                        {{ $status === 'completed' ? 'bg-green-500 hover:bg-green-600' : 'bg-[#F97316] hover:bg-orange-600' }}">
                                                @if ($status === 'completed')
                                                    Selesai ✓
                                                @elseif ($status === 'in_progress')
                                                    <span class="flex items-center gap-1.5">
                                                        <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                                                        Lanjutkan
                                                    </span>
                                                @else
                                                    Mulai
                                                @endif
                                            </button>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
