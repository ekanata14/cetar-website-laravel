<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->foreignId('plan_id')->nullable()->after('parent_id')
                ->constrained('plans')->nullOnDelete();
            $table->string('thumbnail')->nullable()->after('is_published');
            $table->integer('estimated_hours')->nullable()->after('thumbnail');
            $table->integer('total_steps')->default(0)->after('estimated_hours');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropForeign(['plan_id']);
            $table->dropColumn(['plan_id', 'thumbnail', 'estimated_hours', 'total_steps']);
        });
    }
};
