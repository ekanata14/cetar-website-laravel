<div>
    <x-header title="Manajemen Transaksi" separator>
        <x-slot:actions>
            <x-button label="+ Tambah Manual" wire:click="openCreateModal"
                class="btn-primary bg-[#F97316] border-[#F97316] hover:bg-orange-600 text-white" />
        </x-slot:actions>
    </x-header>

    {{-- Filter Bar --}}
    <div class="rounded-xl shadow-sm bg-white p-4 mb-6 space-y-4">
        <div class="flex flex-col md:flex-row gap-3">
            <div class="flex-1">
                <x-input placeholder="{{ __('Cari user, email, atau order ID...') }}"
                    wire:model.live.debounce.400ms="search"
                    icon="o-magnifying-glass"
                    clearable />
            </div>
            <div class="flex gap-2 items-center">
                <x-input type="date" wire:model.live="dateFrom" label="" />
                <span class="text-slate-400 text-sm">–</span>
                <x-input type="date" wire:model.live="dateTo" label="" />
            </div>
        </div>
        <div class="flex flex-wrap gap-2">
            @foreach (['all' => 'Semua', 'pending' => 'Pending', 'active' => 'Aktif', 'expired' => 'Expired', 'cancelled' => 'Ditolak'] as $key => $label)
                <button wire:click="$set('statusFilter', '{{ $key }}')"
                    class="px-3 py-1.5 rounded-full text-sm font-medium transition-colors
                        {{ $statusFilter === $key
                            ? 'bg-[#F97316] text-white'
                            : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    {{-- Table --}}
    <div class="rounded-xl shadow-sm bg-white overflow-hidden">
        @if ($transactions->isEmpty())
            <div class="flex flex-col items-center justify-center py-16 text-slate-400">
                <x-icon name="o-inbox" class="w-12 h-12 mb-3" />
                <p class="text-sm">Belum ada transaksi ditemukan.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="text-left px-4 py-3 text-slate-600 font-medium">No</th>
                            <th class="text-left px-4 py-3 text-slate-600 font-medium">User</th>
                            <th class="text-left px-4 py-3 text-slate-600 font-medium">Paket</th>
                            <th class="text-left px-4 py-3 text-slate-600 font-medium">Order ID</th>
                            <th class="text-left px-4 py-3 text-slate-600 font-medium">Jumlah</th>
                            <th class="text-left px-4 py-3 text-slate-600 font-medium">Metode</th>
                            <th class="text-left px-4 py-3 text-slate-600 font-medium">Status</th>
                            <th class="text-left px-4 py-3 text-slate-600 font-medium">Tanggal</th>
                            <th class="text-left px-4 py-3 text-slate-600 font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($transactions as $index => $trx)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-4 py-3 text-slate-500">
                                    {{ $transactions->firstItem() + $index }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-slate-800">{{ $trx->user->name ?? '-' }}</div>
                                    <div class="text-xs text-slate-400">{{ $trx->user->email ?? '' }}</div>
                                </td>
                                <td class="px-4 py-3 text-slate-700">{{ $trx->plan->name ?? '-' }}</td>
                                <td class="px-4 py-3 font-mono text-xs text-slate-600">
                                    {{ $trx->order_id ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-slate-700">
                                    Rp {{ number_format($trx->gross_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-slate-600 capitalize">
                                    {{ str_replace('_', ' ', $trx->payment_method ?? '-') }}
                                </td>
                                <td class="px-4 py-3">
                                    @php
                                        $badge = match($trx->status->value ?? '') {
                                            'pending'   => 'bg-yellow-100 text-yellow-700',
                                            'active'    => 'bg-green-100 text-green-700',
                                            'expired'   => 'bg-slate-100 text-slate-600',
                                            'cancelled' => 'bg-red-100 text-red-600',
                                            default     => 'bg-slate-100 text-slate-500',
                                        };
                                        $label = match($trx->status->value ?? '') {
                                            'pending'   => 'Pending',
                                            'active'    => 'Aktif',
                                            'expired'   => 'Expired',
                                            'cancelled' => 'Ditolak',
                                            default     => ucfirst($trx->status->value ?? ''),
                                        };
                                    @endphp
                                    <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $badge }}">
                                        {{ $label }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-slate-500 text-xs">
                                    {{ $trx->created_at->format('d M Y') }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-1">
                                        <button wire:click="openVerifyModal({{ $trx->id }})"
                                            class="inline-flex items-center gap-1 px-2 py-1 rounded text-xs border border-slate-300 text-slate-600 hover:bg-slate-50 transition-colors"
                                            title="Detail">
                                            <x-icon name="o-eye" class="w-3.5 h-3.5" />
                                        </button>
                                        @if ($trx->isPending())
                                            <button wire:click="openVerifyModal({{ $trx->id }})"
                                                class="inline-flex items-center gap-1 px-2 py-1 rounded text-xs border border-green-300 text-green-700 hover:bg-green-50 transition-colors">
                                                Verifikasi
                                            </button>
                                            <button wire:click="openRejectModal({{ $trx->id }})"
                                                class="inline-flex items-center gap-1 px-2 py-1 rounded text-xs border border-red-300 text-red-600 hover:bg-red-50 transition-colors">
                                                Tolak
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-slate-100">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>

    {{-- Verify Modal --}}
    <x-modal wire:model="showVerifyModal" title="Detail Transaksi">
        @if ($selectedTransaction)
            <div class="space-y-3 text-sm">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <p class="text-xs text-slate-400 mb-0.5">User</p>
                        <p class="font-medium text-slate-800">{{ $selectedTransaction->user->name ?? '-' }}</p>
                        <p class="text-xs text-slate-500">{{ $selectedTransaction->user->email ?? '' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 mb-0.5">Paket</p>
                        <p class="font-medium text-slate-800">{{ $selectedTransaction->plan->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 mb-0.5">Order ID</p>
                        <p class="font-mono text-slate-700">{{ $selectedTransaction->order_id ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 mb-0.5">Jumlah</p>
                        <p class="font-medium text-slate-800">
                            Rp {{ number_format($selectedTransaction->gross_amount, 0, ',', '.') }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 mb-0.5">Metode Pembayaran</p>
                        <p class="text-slate-700 capitalize">
                            {{ str_replace('_', ' ', $selectedTransaction->payment_method ?? '-') }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 mb-0.5">Status</p>
                        @php
                            $badge = match($selectedTransaction->status->value ?? '') {
                                'pending'   => 'bg-yellow-100 text-yellow-700',
                                'active'    => 'bg-green-100 text-green-700',
                                'expired'   => 'bg-slate-100 text-slate-600',
                                'cancelled' => 'bg-red-100 text-red-600',
                                default     => 'bg-slate-100 text-slate-500',
                            };
                        @endphp
                        <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $badge }}">
                            {{ ucfirst($selectedTransaction->status->value ?? '') }}
                        </span>
                    </div>
                </div>

                @if ($selectedTransaction->payment_proof)
                    <div>
                        <p class="text-xs text-slate-400 mb-1">Bukti Pembayaran</p>
                        <img src="{{ Storage::url($selectedTransaction->payment_proof) }}"
                            alt="Bukti pembayaran"
                            class="max-h-48 rounded-lg border border-slate-200 object-contain" />
                    </div>
                @else
                    <div class="rounded-lg bg-slate-50 px-3 py-2 text-xs text-slate-400">
                        Tidak ada bukti pembayaran yang diunggah.
                    </div>
                @endif

                @if ($selectedTransaction->notes)
                    <div>
                        <p class="text-xs text-slate-400 mb-0.5">Catatan</p>
                        <p class="text-slate-700">{{ $selectedTransaction->notes }}</p>
                    </div>
                @endif

                @if ($selectedTransaction->verified_at)
                    <div class="rounded-lg bg-green-50 px-3 py-2 text-xs text-green-700">
                        Diverifikasi pada {{ $selectedTransaction->verified_at->format('d M Y H:i') }}
                        @if ($selectedTransaction->verifiedBy)
                            oleh {{ $selectedTransaction->verifiedBy->name }}
                        @endif
                    </div>
                @endif
            </div>
        @endif

        <x-slot:actions>
            @if ($selectedTransaction && $selectedTransaction->isPending())
                <x-button label="Konfirmasi Verifikasi"
                    wire:click="confirmVerify"
                    wire:loading.attr="disabled"
                    wire:target="confirmVerify"
                    class="btn-success bg-[#10B981] border-[#10B981] hover:bg-emerald-600 text-white" />
            @endif
            <x-button label="Tutup" wire:click="$set('showVerifyModal', false)" class="btn-ghost" />
        </x-slot:actions>
    </x-modal>

    {{-- Reject Modal --}}
    <x-modal wire:model="showRejectModal" title="Tolak Transaksi">
        @if ($selectedTransaction)
            <div class="space-y-3 text-sm mb-2">
                <p class="text-slate-600">
                    Tolak transaksi untuk <strong>{{ $selectedTransaction->user->name ?? '-' }}</strong>
                    ({{ $selectedTransaction->order_id ?? '' }}).
                </p>
                <x-textarea
                    label="Alasan Penolakan"
                    wire:model="rejectionNotes"
                    placeholder="Jelaskan alasan penolakan (min. 10 karakter)..."
                    rows="3" />
                @error('rejectionNotes')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
        @endif

        <x-slot:actions>
            <x-button label="Tolak Transaksi"
                wire:click="confirmReject"
                wire:loading.attr="disabled"
                wire:target="confirmReject"
                class="btn-error bg-[#EF4444] border-[#EF4444] hover:bg-red-600 text-white" />
            <x-button label="Batal" wire:click="$set('showRejectModal', false)" class="btn-ghost" />
        </x-slot:actions>
    </x-modal>

    {{-- Create Manual Modal --}}
    <x-modal wire:model="showCreateModal" title="Tambah Transaksi Manual">
        <div class="space-y-4">
            <x-select
                label="User"
                wire:model="createUserId"
                placeholder="Pilih user..."
                :options="$users->map(fn($u) => ['id' => $u->id, 'name' => $u->name.' ('.$u->email.')'])->toArray()"
                option-value="id"
                option-label="name" />
            @error('createUserId')
                <p class="text-xs text-red-500 -mt-3">{{ $message }}</p>
            @enderror

            <x-select
                label="Paket"
                wire:model="createPlanId"
                placeholder="Pilih paket..."
                :options="$plans->map(fn($p) => ['id' => $p->id, 'name' => $p->name.' — '.ucfirst($p->type->value ?? $p->type)])->toArray()"
                option-value="id"
                option-label="name" />
            @error('createPlanId')
                <p class="text-xs text-red-500 -mt-3">{{ $message }}</p>
            @enderror

            <x-select
                label="Metode Pembayaran"
                wire:model="createPaymentMethod"
                :options="[
                    ['id' => 'bank_transfer', 'name' => 'Bank Transfer'],
                    ['id' => 'qris',          'name' => 'QRIS'],
                    ['id' => 'cash',          'name' => 'Cash / Tunai'],
                    ['id' => 'credit_card',   'name' => 'Kartu Kredit'],
                ]"
                option-value="id"
                option-label="name" />

            <x-textarea
                label="Catatan (opsional)"
                wire:model="createNotes"
                placeholder="Catatan tambahan..."
                rows="2" />
        </div>

        <x-slot:actions>
            <x-button label="Simpan & Aktifkan"
                wire:click="confirmCreate"
                wire:loading.attr="disabled"
                wire:target="confirmCreate"
                class="btn-primary bg-[#F97316] border-[#F97316] hover:bg-orange-600 text-white" />
            <x-button label="Batal" wire:click="$set('showCreateModal', false)" class="btn-ghost" />
        </x-slot:actions>
    </x-modal>
</div>
