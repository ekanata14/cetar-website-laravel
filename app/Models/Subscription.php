<?php

namespace App\Models;

use App\Enums\SubscriptionStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'plan_id', 'status', 'expires_at',
        'order_id', 'payment_method', 'payment_proof',
        'verified_at', 'verified_by', 'notes', 'gross_amount',
        'invoice_number', 'invoice_sent_at', 'doku_order_id',
        'doku_payment_url', 'doku_session_id', 'doku_notification_payload',
        'paid_at', 'payment_channel', 'amount_paid',
    ];

    protected $casts = [
        'status' => SubscriptionStatus::class,
        'expires_at' => 'datetime',
        'verified_at' => 'datetime',
        'invoice_sent_at' => 'datetime',
        'paid_at' => 'datetime',
        'doku_notification_payload' => 'array',
    ];

    public static function generateInvoiceNumber(): string
    {
        return 'INV-CETAR-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function invoiceLog(): HasOne
    {
        return $this->hasOne(InvoiceLog::class);
    }

    public function isPending(): bool
    {
        return $this->status === SubscriptionStatus::Pending;
    }

    public function isActive(): bool
    {
        return $this->status === SubscriptionStatus::Active;
    }

    public function isExpired(): bool
    {
        return $this->status === SubscriptionStatus::Expired;
    }
}
