<div class="space-y-6">

    {{-- Page header --}}
    <x-header title="Analitik per Paket" separator>
        <x-slot:actions>
            <x-select wire:model.live="selectedPlanId"
                :options="collect([['id'=>'all','name'=>'Semua Paket']])->concat($plans->map(fn($p)=>['id'=>(string)$p->id,'name'=>$p->name]))->toArray()"
                option-value="id" option-label="name" />
        </x-slot:actions>
    </x-header>

    {{-- Top stats row --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php
            $globalStats = [
                ['label' => 'Total Paket Aktif',     'value' => $analyticsData['total_plans'] ?? 0,       'icon' => 'o-tag',              'color' => 'text-orange-500', 'bg' => 'bg-orange-50'],
                ['label' => 'Total Subscriber Aktif','value' => $analyticsData['total_subscribers'] ?? 0, 'icon' => 'o-users',            'color' => 'text-blue-500',   'bg' => 'bg-blue-50'],
                ['label' => 'Total Langkah Belajar', 'value' => $analyticsData['total_steps'] ?? 0,       'icon' => 'o-book-open',        'color' => 'text-purple-500', 'bg' => 'bg-purple-50'],
                ['label' => 'Rata-rata Penyelesaian','value' => round($analyticsData['avg_completion'] ?? 0, 1).'%', 'icon' => 'o-chart-bar', 'color' => 'text-green-500', 'bg' => 'bg-green-50'],
            ];
        @endphp
        @foreach ($globalStats as $stat)
            <div class="bg-white rounded-xl shadow-sm p-5 flex items-center gap-4 border border-slate-100">
                <div class="w-11 h-11 rounded-xl {{ $stat['bg'] }} flex items-center justify-center shrink-0">
                    <x-icon name="{{ $stat['icon'] }}" class="w-5 h-5 {{ $stat['color'] }}" />
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ $stat['value'] }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $stat['label'] }}</p>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Per-plan cards --}}
    @if (($analyticsData['per_plan'] ?? collect())->isEmpty())
        <div class="bg-white rounded-xl shadow-sm flex flex-col items-center justify-center py-16 text-slate-400">
            <x-icon name="o-chart-bar" class="w-12 h-12 mb-3" />
            <p class="text-sm">Tidak ada data analitik tersedia.</p>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach ($analyticsData['per_plan'] as $row)
                @php
                    $plan = $row['plan'];
                    $completion = $row['avg_completion'];
                    $completionColor = $completion >= 70 ? 'bg-green-500' : ($completion >= 40 ? 'bg-yellow-500' : 'bg-red-400');
                    $textColor = $completion >= 70 ? 'text-green-600' : ($completion >= 40 ? 'text-yellow-600' : 'text-red-500');
                @endphp
                <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">

                    {{-- Plan card header --}}
                    <div class="px-5 py-4 border-b border-slate-100 flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-bold text-slate-800">{{ $plan->name }}</h3>
                            <span class="inline-block mt-1 text-xs font-medium px-2 py-0.5 rounded-full
                                {{ $plan->type->value === 'monthly' ? 'bg-blue-50 text-blue-600' : 'bg-purple-50 text-purple-600' }}">
                                {{ $plan->type->value === 'monthly' ? 'Bulanan' : 'Tahunan' }}
                            </span>
                        </div>
                        <div class="text-right">
                            <p class="text-xl font-bold text-[#F97316]">Rp {{ number_format($plan->price, 0, ',', '.') }}</p>
                            <p class="text-xs text-slate-400">/{{ $plan->type->value === 'monthly' ? 'bulan' : 'tahun' }}</p>
                        </div>
                    </div>

                    {{-- Stats grid --}}
                    <div class="grid grid-cols-3 divide-x divide-slate-100 border-b border-slate-100">
                        <div class="px-4 py-3 text-center">
                            <p class="text-xl font-bold text-slate-800">{{ $row['active_subscribers'] }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">Subscriber</p>
                        </div>
                        <div class="px-4 py-3 text-center">
                            <p class="text-xl font-bold text-slate-800">{{ $row['category_count'] }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">Kategori</p>
                        </div>
                        <div class="px-4 py-3 text-center">
                            <p class="text-xl font-bold text-slate-800">{{ $row['total_steps'] }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">Langkah</p>
                        </div>
                    </div>

                    {{-- Completion progress --}}
                    <div class="px-5 py-4 space-y-3">
                        <div>
                            <div class="flex justify-between items-center mb-1.5">
                                <span class="text-xs font-medium text-slate-600">Rata-rata Penyelesaian</span>
                                <span class="text-sm font-bold {{ $textColor }}">{{ $completion }}%</span>
                            </div>
                            <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="{{ $completionColor }} h-full rounded-full transition-all"
                                    style="width: {{ min($completion, 100) }}%"></div>
                            </div>
                        </div>

                        {{-- Top & weakest category --}}
                        <div class="grid grid-cols-2 gap-3 text-xs">
                            <div class="bg-green-50 rounded-lg px-3 py-2">
                                <p class="text-green-700 font-semibold mb-0.5 flex items-center gap-1">
                                    <x-icon name="o-arrow-trending-up" class="w-3 h-3" />
                                    Tertinggi
                                </p>
                                @if ($row['top_category'])
                                    <p class="text-slate-700 font-medium truncate">{{ $row['top_category']['category']->name }}</p>
                                    <p class="text-green-600">{{ $row['top_category']['rate'] }}% selesai</p>
                                @else
                                    <p class="text-slate-400 italic">Belum ada data</p>
                                @endif
                            </div>
                            <div class="bg-red-50 rounded-lg px-3 py-2">
                                <p class="text-red-600 font-semibold mb-0.5 flex items-center gap-1">
                                    <x-icon name="o-arrow-trending-down" class="w-3 h-3" />
                                    Terlemah
                                </p>
                                @if ($row['weakest_category'])
                                    <p class="text-slate-700 font-medium truncate">{{ $row['weakest_category']['category']->name }}</p>
                                    <p class="text-red-500">Rata-rata skor {{ $row['weakest_category']['avg'] }}</p>
                                @else
                                    <p class="text-slate-400 italic">Belum ada data</p>
                                @endif
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex gap-2 pt-1">
                            <a href="{{ route('admin.roadmap', $plan->id) }}"
                                class="flex-1 text-center px-3 py-1.5 rounded-md bg-[#F97316] text-white text-xs font-semibold hover:bg-orange-600 transition-colors">
                                Kelola Roadmap
                            </a>
                            <a href="{{ route('admin.plans') }}"
                                class="flex-1 text-center px-3 py-1.5 rounded-md border border-slate-300 text-slate-600 text-xs font-medium hover:bg-slate-50 transition-colors">
                                Detail Paket
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Comparison table --}}
        @if (($analyticsData['per_plan'] ?? collect())->count() > 1)
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100">
                    <h3 class="font-semibold text-slate-800">Perbandingan Paket</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="text-left px-5 py-3 text-slate-500 font-medium">Paket</th>
                                <th class="text-right px-4 py-3 text-slate-500 font-medium">Harga</th>
                                <th class="text-right px-4 py-3 text-slate-500 font-medium">Subscriber</th>
                                <th class="text-right px-4 py-3 text-slate-500 font-medium">Kategori</th>
                                <th class="text-right px-4 py-3 text-slate-500 font-medium">Langkah</th>
                                <th class="text-right px-5 py-3 text-slate-500 font-medium">Penyelesaian</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($analyticsData['per_plan'] as $row)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-5 py-3">
                                        <div>
                                            <p class="font-semibold text-slate-800">{{ $row['plan']->name }}</p>
                                            <p class="text-xs text-slate-400">
                                                {{ $row['plan']->type->value === 'monthly' ? 'Bulanan' : 'Tahunan' }}
                                            </p>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-right font-medium text-slate-700">
                                        Rp {{ number_format($row['plan']->price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-right font-bold text-slate-800">
                                        {{ $row['active_subscribers'] }}
                                    </td>
                                    <td class="px-4 py-3 text-right text-slate-600">{{ $row['category_count'] }}</td>
                                    <td class="px-4 py-3 text-right text-slate-600">{{ $row['total_steps'] }}</td>
                                    <td class="px-5 py-3 text-right">
                                        @php
                                            $c = $row['avg_completion'];
                                            $badgeBg = $c >= 70 ? 'bg-green-100 text-green-700' : ($c >= 40 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-600');
                                        @endphp
                                        <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $badgeBg }}">
                                            {{ $c }}%
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @endif

</div>
