<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained()->cascadeOnDelete();
            $table->longText('question_text');
            $table->text('opt_a');
            $table->text('opt_b');
            $table->text('opt_c');
            $table->text('opt_d');
            $table->text('opt_e');
            $table->char('correct_opt', 1);
            $table->text('short_explanation')->nullable();
            $table->longText('detail_explanation')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
