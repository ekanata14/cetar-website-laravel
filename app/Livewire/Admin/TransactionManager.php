<?php

namespace App\Livewire\Admin;

use App\Actions\Subscription\GetTransactionListAction;
use App\Actions\Subscription\ManualVerifyTransactionAction;
use App\Actions\Subscription\RejectTransactionAction;
use App\Actions\Subscription\VerifyTransactionAction;
use App\DTOs\Subscription\ManualVerifyTransactionData;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

#[Layout('layouts.app')]
#[Title('Manajemen Transaksi')]
class TransactionManager extends Component
{
    use Toast, WithPagination;

    #[Url(history: true)]
    public string $search = '';

    #[Url(history: true)]
    public string $statusFilter = 'all';

    public string $dateFrom = '';

    public string $dateTo = '';

    public bool $showVerifyModal = false;

    public bool $showRejectModal = false;

    public bool $showCreateModal = false;

    public ?Subscription $selectedTransaction = null;

    public string $rejectionNotes = '';

    public int $createUserId = 0;

    public int $createPlanId = 0;

    public string $createPaymentMethod = 'bank_transfer';

    public string $createNotes = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function openVerifyModal(int $id): void
    {
        $this->selectedTransaction = Subscription::with(['user', 'plan', 'verifiedBy'])
            ->findOrFail($id);
        $this->showVerifyModal = true;
    }

    public function confirmVerify(): void
    {
        if (! $this->selectedTransaction) {
            return;
        }

        app(VerifyTransactionAction::class)->execute(
            $this->selectedTransaction,
            auth()->id()
        );

        $this->showVerifyModal = false;
        $this->selectedTransaction = null;
        $this->success('Transaksi berhasil diverifikasi.');
    }

    public function openRejectModal(int $id): void
    {
        $this->selectedTransaction = Subscription::with(['user', 'plan'])->findOrFail($id);
        $this->rejectionNotes = '';
        $this->showRejectModal = true;
    }

    public function confirmReject(): void
    {
        $this->validate([
            'rejectionNotes' => 'required|min:10',
        ], [
            'rejectionNotes.required' => 'Alasan penolakan wajib diisi.',
            'rejectionNotes.min' => 'Alasan penolakan minimal 10 karakter.',
        ]);

        if (! $this->selectedTransaction) {
            return;
        }

        app(RejectTransactionAction::class)->execute(
            $this->selectedTransaction,
            $this->rejectionNotes
        );

        $this->showRejectModal = false;
        $this->selectedTransaction = null;
        $this->rejectionNotes = '';
        $this->error('Transaksi ditolak.');
    }

    public function openCreateModal(): void
    {
        $this->reset(['createUserId', 'createPlanId', 'createNotes']);
        $this->createPaymentMethod = 'bank_transfer';
        $this->showCreateModal = true;
    }

    public function confirmCreate(): void
    {
        $this->validate([
            'createUserId' => 'required|integer|exists:users,id',
            'createPlanId' => 'required|integer|exists:plans,id',
            'createPaymentMethod' => 'required|in:bank_transfer,qris,cash,credit_card',
            'createNotes' => 'nullable|string|max:500',
        ], [
            'createUserId.required' => 'Pilih user terlebih dahulu.',
            'createPlanId.required' => 'Pilih paket terlebih dahulu.',
        ]);

        app(ManualVerifyTransactionAction::class)->execute(
            new ManualVerifyTransactionData(
                userId: $this->createUserId,
                planId: $this->createPlanId,
                paymentMethod: $this->createPaymentMethod,
                adminId: auth()->id(),
                notes: $this->createNotes,
            )
        );

        $this->showCreateModal = false;
        $this->success('Transaksi manual berhasil dibuat dan diaktifkan.');
    }

    public function render(): View
    {
        $transactions = app(GetTransactionListAction::class)->execute(
            search: $this->search,
            status: $this->statusFilter,
            dateFrom: $this->dateFrom ?: null,
            dateTo: $this->dateTo ?: null,
        );

        $users = User::orderBy('name')->get(['id', 'name', 'email']);
        $plans = Plan::where('is_active', true)->orderBy('name')->get(['id', 'name', 'type']);

        return view('livewire.admin.transaction-manager', [
            'transactions' => $transactions,
            'users' => $users,
            'plans' => $plans,
        ]);
    }
}
