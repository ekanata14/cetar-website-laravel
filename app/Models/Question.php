<?php

namespace App\Models;

use App\Enums\QuizSubTest;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id', 'sub_test', 'question_text',
        'opt_a', 'opt_b', 'opt_c', 'opt_d', 'opt_e',
        'correct_opt', 'short_explanation', 'detail_explanation',
    ];

    protected $casts = [
        'sub_test' => QuizSubTest::class,
    ];

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(UserQuizAnswer::class);
    }
}
