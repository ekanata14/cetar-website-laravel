<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscriptions', function (Blueprint $table): void {
            $table->string('invoice_number')->unique()->nullable()->after('notes');
            $table->timestamp('invoice_sent_at')->nullable()->after('invoice_number');
            $table->string('doku_order_id')->unique()->nullable()->after('invoice_sent_at');
            $table->text('doku_payment_url')->nullable()->after('doku_order_id');
            $table->string('doku_session_id')->nullable()->after('doku_payment_url');
            $table->json('doku_notification_payload')->nullable()->after('doku_session_id');
            $table->timestamp('paid_at')->nullable()->after('doku_notification_payload');
            $table->string('payment_channel')->nullable()->after('paid_at');
            $table->integer('amount_paid')->nullable()->after('payment_channel');
        });
    }

    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table): void {
            $table->dropColumn([
                'invoice_number', 'invoice_sent_at', 'doku_order_id',
                'doku_payment_url', 'doku_session_id', 'doku_notification_payload',
                'paid_at', 'payment_channel', 'amount_paid',
            ]);
        });
    }
};
