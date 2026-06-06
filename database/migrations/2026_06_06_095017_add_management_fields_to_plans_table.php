<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
            $table->text('description')->nullable()->after('price');
            $table->json('features')->nullable()->after('description');
            $table->integer('max_users')->nullable()->after('features');
            $table->integer('trial_days')->default(0)->after('max_users');
            $table->string('highlight_label')->nullable()->after('trial_days');
            $table->boolean('is_highlighted')->default(false)->after('highlight_label');
            $table->integer('order')->default(0)->after('is_highlighted');
        });
    }

    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->dropColumn([
                'slug', 'description', 'features', 'max_users',
                'trial_days', 'highlight_label', 'is_highlighted', 'order',
            ]);
        });
    }
};
