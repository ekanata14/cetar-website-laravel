<div class="space-y-6">

    {{-- Back button --}}
    <div>
        <button wire:click="goBack"
                class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 transition-colors">
            <x-icon name="o-arrow-left" class="w-4 h-4" />
            Kembali ke Roadmap
        </button>
    </div>

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-slate-400">
        <a href="{{ route('user.dashboard') }}" class="hover:text-slate-600 transition-colors">Dashboard</a>
        <x-icon name="o-chevron-right" class="w-3.5 h-3.5" />
        <a href="{{ route('learning.packages') }}" class="hover:text-slate-600 transition-colors">Paket Belajar</a>
        @if ($content->category)
            <x-icon name="o-chevron-right" class="w-3.5 h-3.5" />
            <a href="{{ route('learning.roadmap', $content->category_id) }}"
               class="hover:text-slate-600 transition-colors">{{ $content->category->name }}</a>
        @endif
        <x-icon name="o-chevron-right" class="w-3.5 h-3.5" />
        <span class="text-slate-600 font-medium truncate max-w-[200px]">{{ $content->title }}</span>
    </nav>

    {{-- Content title --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-800">{{ $content->title }}</h1>
        @if ($content->category)
            <p class="mt-1 text-sm text-slate-400">
                <span class="inline-flex items-center gap-1">
                    <x-icon name="o-folder" class="w-3.5 h-3.5" />
                    {{ $content->category->name }}
                </span>
            </p>
        @endif
    </div>

    {{-- Content area --}}
    <div class="rounded-xl bg-white shadow-sm p-6">

        @if ($content->type->value === 'video_url')
            @php
                $videoUrl = $content->source_url ?? '';
                // Convert youtube watch?v= to embed URL
                preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $videoUrl, $m);
                $embedUrl = isset($m[1]) ? 'https://www.youtube.com/embed/'.$m[1] : $videoUrl;
            @endphp
            <div class="aspect-video rounded-lg overflow-hidden bg-slate-900">
                @if ($embedUrl)
                    <iframe
                        src="{{ $embedUrl }}"
                        class="w-full h-full"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen>
                    </iframe>
                @else
                    <div class="flex items-center justify-center h-full text-white/50 text-sm">
                        URL video tidak tersedia.
                    </div>
                @endif
            </div>

        @elseif ($content->type->value === 'pdf')
            @if ($content->source_url)
                <div class="rounded-lg overflow-hidden border border-slate-200">
                    <iframe
                        src="{{ $content->source_url }}"
                        class="w-full"
                        style="min-height: 600px;"
                        frameborder="0">
                    </iframe>
                </div>
                <div class="mt-3 text-center">
                    <a href="{{ $content->source_url }}" target="_blank"
                       class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-orange-600 transition-colors">
                        <x-icon name="o-arrow-down-tray" class="w-4 h-4" />
                        Unduh PDF
                    </a>
                </div>
            @else
                <p class="text-sm text-slate-400 text-center py-8">File PDF tidak tersedia.</p>
            @endif

        @elseif ($content->type->value === 'word')
            <div class="flex flex-col items-center justify-center py-12 gap-4">
                <div class="w-16 h-16 rounded-xl bg-blue-50 flex items-center justify-center">
                    <x-icon name="o-document-text" class="w-8 h-8 text-blue-600" />
                </div>
                <div class="text-center">
                    <p class="font-medium text-slate-700">{{ $content->title }}</p>
                    <p class="text-sm text-slate-400 mt-0.5">Dokumen Word</p>
                </div>
                @if ($content->source_url)
                    <a href="{{ $content->source_url }}" download
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-slate-700 text-white text-sm font-medium hover:bg-slate-800 transition-colors">
                        <x-icon name="o-arrow-down-tray" class="w-4 h-4" />
                        Unduh Dokumen
                    </a>
                @endif
            </div>
        @endif

    </div>

    {{-- Bottom action bar --}}
    <div class="sticky bottom-4 z-20">
        <div class="flex items-center justify-between gap-3 bg-white rounded-xl shadow-lg border border-slate-100 p-4">
            <button wire:click="goBack"
                    class="px-4 py-2 rounded-md border border-slate-200 text-slate-600 text-sm font-medium hover:bg-slate-50 transition-colors">
                ← Kembali
            </button>

            <div class="flex items-center gap-3">
                @if ($isCompleted)
                    <span class="inline-flex items-center gap-1.5 text-sm font-medium text-green-600">
                        <x-icon name="o-check-circle" class="w-4 h-4" />
                        Sudah Diselesaikan
                    </span>
                    <button wire:click="goBack"
                            class="px-5 py-2 rounded-md bg-[#F97316] text-white text-sm font-semibold hover:bg-orange-600 transition-colors">
                        Langkah Berikutnya →
                    </button>
                @else
                    <button wire:click="markComplete"
                            wire:loading.attr="disabled"
                            wire:target="markComplete"
                            class="inline-flex items-center gap-2 px-5 py-2 rounded-md bg-green-600 text-white text-sm font-semibold
                                   hover:bg-green-700 transition-colors disabled:opacity-60">
                        <span wire:loading.remove wire:target="markComplete">
                            <x-icon name="o-check" class="w-4 h-4 inline" />
                            Tandai Selesai
                        </span>
                        <span wire:loading wire:target="markComplete" class="flex items-center gap-2">
                            <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                            </svg>
                            Menyimpan...
                        </span>
                    </button>
                @endif
            </div>
        </div>
    </div>

</div>
