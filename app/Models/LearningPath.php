<?php

namespace App\Models;

use App\Enums\LearningPathType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningPath extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'title', 'description', 'order',
        'type', 'content_id', 'quiz_id', 'is_free_trial',
    ];

    protected $casts = [
        'type' => LearningPathType::class,
        'is_free_trial' => 'boolean',
        'order' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function content(): BelongsTo
    {
        return $this->belongsTo(Content::class);
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }
}
