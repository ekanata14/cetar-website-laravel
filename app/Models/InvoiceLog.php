<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceLog extends Model
{
    protected $fillable = [
        'subscription_id', 'user_id', 'invoice_number',
        'email_recipient', 'email_sent_at', 'email_status', 'payload',
    ];

    protected $casts = [
        'email_sent_at' => 'datetime',
        'payload' => 'array',
    ];

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
