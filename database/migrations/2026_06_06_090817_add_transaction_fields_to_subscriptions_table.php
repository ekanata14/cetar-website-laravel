<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->string('order_id')->nullable()->unique()->after('plan_id');
            $table->string('payment_method')->nullable()->after('order_id');
            $table->string('payment_proof')->nullable()->after('payment_method');
            $table->timestamp('verified_at')->nullable()->after('expires_at');
            $table->foreignId('verified_by')->nullable()->after('verified_at')
                ->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable()->after('verified_by');
            $table->integer('gross_amount')->default(0)->after('notes');
        });
    }

    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);
            $table->dropColumn([
                'order_id', 'payment_method', 'payment_proof',
                'verified_at', 'verified_by', 'notes', 'gross_amount',
            ]);
        });
    }
};
