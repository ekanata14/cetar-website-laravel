<div>
    <x-header title="{{ $quiz->title }}" subtitle="Baca peraturan sebelum memulai ujian" />

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        {{-- Info & Rules Card --}}
        <div class="lg:col-span-2 space-y-4">
            <x-card class="bg-base-100 rounded-xl shadow-sm">
                <x-slot:title>Informasi Ujian</x-slot:title>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-sm">
                    <div>
                        <p class="text-slate-500">Durasi</p>
                        <p class="font-semibold text-slate-800">{{ $quiz->duration_minutes }} menit</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Jumlah Soal</p>
                        <p class="font-semibold text-slate-800">{{ $totalQuestions }} soal</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Tipe</p>
                        <p class="font-semibold text-slate-800">{{ $quiz->is_free_trial ? 'Gratis' : 'Premium' }}</p>
                    </div>
                </div>
            </x-card>

            <x-card class="bg-base-100 rounded-xl shadow-sm">
                <x-slot:title>Peraturan Ujian</x-slot:title>

                <ul class="list-disc list-inside space-y-2 text-sm text-slate-700">
                    <li>Ujian akan dimulai segera setelah Anda menekan tombol <strong>Mulai Ujian</strong>.</li>
                    <li>Waktu ujian berjalan terus meskipun halaman ditutup atau di-refresh.</li>
                    <li>Jawaban tersimpan otomatis setiap kali Anda memilih opsi.</li>
                    <li>Tandai soal yang belum yakin dengan fitur <strong>Ragu-ragu</strong>.</li>
                    <li>Ujian akan otomatis dikumpulkan ketika waktu habis.</li>
                    <li>Pastikan koneksi internet Anda stabil selama ujian berlangsung.</li>
                </ul>
            </x-card>
        </div>

        {{-- Sub-test Breakdown + Start Button --}}
        <div class="space-y-4">
            @if ($subTestCounts->isNotEmpty())
                <x-card class="bg-base-100 rounded-xl shadow-sm">
                    <x-slot:title>Rincian Sub-test</x-slot:title>

                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-slate-500 border-b">
                                <th class="pb-2">Sub-test</th>
                                <th class="pb-2 text-right">Soal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($subTestCounts as $subTest => $count)
                                <tr>
                                    <td class="py-2 font-medium">{{ strtoupper($subTest) }}</td>
                                    <td class="py-2 text-right text-slate-600">{{ $count }}</td>
                                </tr>
                            @endforeach
                            <tr class="font-semibold">
                                <td class="py-2">Total</td>
                                <td class="py-2 text-right">{{ $totalQuestions }}</td>
                            </tr>
                        </tbody>
                    </table>
                </x-card>
            @endif

            <x-card class="bg-base-100 rounded-xl shadow-sm">
                <p class="text-sm text-slate-600 mb-4">
                    Dengan menekan tombol di bawah, Anda menyetujui peraturan ujian dan waktu akan langsung berjalan.
                </p>

                <x-button
                    wire:click="startAttempt"
                    wire:loading.attr="disabled"
                    class="btn bg-[#F97316] hover:bg-orange-600 text-white border-[#F97316] rounded-md w-full"
                >
                    <span wire:loading.remove wire:target="startAttempt">Mulai Ujian</span>
                    <span wire:loading wire:target="startAttempt">Memulai...</span>
                </x-button>
            </x-card>
        </div>
    </div>
</div>
