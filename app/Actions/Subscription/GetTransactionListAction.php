<?php

namespace App\Actions\Subscription;

use App\Models\Subscription;
use Illuminate\Pagination\LengthAwarePaginator;

class GetTransactionListAction
{
    public function execute(
        string $search = '',
        string $status = 'all',
        ?string $dateFrom = null,
        ?string $dateTo = null,
    ): LengthAwarePaginator {
        return Subscription::query()
            ->with(['user', 'plan', 'verifiedBy'])
            ->when($search, fn ($q) => $q
                ->where(fn ($inner) => $inner
                    ->whereHas('user', fn ($u) => $u
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                    )
                    ->orWhere('order_id', 'like', "%{$search}%")
                )
            )
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->when($dateFrom, fn ($q) => $q->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('created_at', '<=', $dateTo))
            ->latest()
            ->paginate(15);
    }
}
