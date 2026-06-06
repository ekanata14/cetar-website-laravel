<?php

namespace App\Models;

use App\Enums\LearningPathType;
use App\Enums\LearningProgressStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserLearningProgress extends Model
{
    use HasFactory;

    protected $table = 'user_learning_progress';

    protected $fillable = [
        'user_id', 'content_id', 'quiz_id',
        'type', 'status', 'score',
        'last_accessed_at', 'completed_at',
    ];

    protected $casts = [
        'type' => LearningPathType::class,
        'status' => LearningProgressStatus::class,
        'score' => 'decimal:2',
        'last_accessed_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function content(): BelongsTo
    {
        return $this->belongsTo(Content::class);
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public static function progressFor(User $user, LearningPathType $type, int $id): ?self
    {
        $field = $type === LearningPathType::Materi ? 'content_id' : 'quiz_id';

        return self::where('user_id', $user->id)
            ->where('type', $type)
            ->where($field, $id)
            ->first();
    }
}
