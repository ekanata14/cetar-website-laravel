<div>
    <x-header title="Import Soal" subtitle="Upload file Excel/CSV untuk menambahkan soal secara massal" />

    @if ($status === 'processing')
        <x-card class="bg-base-100 rounded-xl shadow-sm mb-4">
            <div class="flex items-center gap-4 py-4">
                <span class="loading loading-spinner loading-md text-orange-500"></span>
                <div>
                    <p class="font-semibold text-slate-700">Sedang memproses file...</p>
                    <p class="text-sm text-slate-500 mt-0.5">
                        Import berjalan di background. Anda akan mendapat notifikasi setelah selesai.
                        Anda bisa menutup halaman ini.
                    </p>
                </div>
            </div>
            <x-button
                wire:click="resetImport"
                class="btn bg-[#F97316] hover:bg-orange-600 text-white border-[#F97316] rounded-md mt-2"
            >
                Import File Lain
            </x-button>
        </x-card>
    @else
        <x-card class="bg-base-100 rounded-xl shadow-sm mb-4">
            <x-slot:title>Upload File</x-slot:title>

            <x-form wire:submit="import">
                <x-select
                    label="Pilih Kuis"
                    wire:model="quizId"
                    :options="$quizzes"
                    option-value="id"
                    option-label="title"
                    placeholder="-- Pilih kuis tujuan --"
                    required
                />

                <x-file
                    label="File Excel / CSV"
                    wire:model="file"
                    hint="Format: .xlsx, .xls, .csv — maks. 20 MB"
                    accept=".xlsx,.xls,.csv"
                />

                @error('file')
                    <p class="text-sm text-red-500 -mt-2">{{ $message }}</p>
                @enderror

                <x-slot:actions>
                    <x-button
                        type="submit"
                        wire:loading.attr="disabled"
                        wire:target="import"
                        class="btn bg-[#F97316] hover:bg-orange-600 text-white border-[#F97316] rounded-md disabled:opacity-50"
                    >
                        <span wire:loading.remove wire:target="import">Proses Import</span>
                        <span wire:loading wire:target="import">Mengunggah...</span>
                    </x-button>
                </x-slot:actions>
            </x-form>
        </x-card>

        <x-card class="bg-base-100 rounded-xl shadow-sm">
            <x-slot:title>Format File</x-slot:title>

            <p class="text-sm text-slate-600 mb-3">
                Baris pertama harus berisi nama kolom berikut (huruf kecil, snake_case):
            </p>
            <div class="overflow-x-auto">
                <table class="text-xs w-full border-collapse">
                    <thead>
                        <tr class="bg-slate-100 text-slate-600">
                            <th class="border border-slate-200 px-3 py-2 text-left">Kolom</th>
                            <th class="border border-slate-200 px-3 py-2 text-left">Wajib</th>
                            <th class="border border-slate-200 px-3 py-2 text-left">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="text-slate-700">
                        @foreach ([
                            ['question_text', 'Ya', 'Teks pertanyaan'],
                            ['opt_a – opt_e', 'Ya', 'Pilihan jawaban A sampai E'],
                            ['correct_opt', 'Ya', 'Kunci jawaban: A, B, C, D, atau E (tidak case-sensitive)'],
                            ['sub_test', 'Tidak', 'Sub-test: twk, tiu, atau tkp'],
                            ['short_explanation', 'Tidak', 'Penjelasan singkat'],
                            ['detail_explanation', 'Tidak', 'Pembahasan lengkap'],
                        ] as [$col, $req, $desc])
                            <tr class="even:bg-slate-50">
                                <td class="border border-slate-200 px-3 py-2 font-mono">{{ $col }}</td>
                                <td class="border border-slate-200 px-3 py-2">{{ $req }}</td>
                                <td class="border border-slate-200 px-3 py-2">{{ $desc }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="text-xs text-slate-400 mt-3">
                Catatan: kolom <code>quiz_id</code> tidak diperlukan — kuis dipilih dari dropdown di atas.
                Baris dengan <code>correct_opt</code> kosong atau di luar A–E akan otomatis dilewati.
            </p>
        </x-card>
    @endif
</div>
