<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyReview extends Model
{
    protected $table = 'daily_reviews';

    protected $primaryKey = 'review_id';

    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'review_date',
        'daily_achievement',
        'daily_challenges',
        'wellbeing_reflection',
        'satisfaction_rating',
        'improvement_plan',
    ];

    protected function casts(): array
    {
        return [
            'review_date' => 'date',
            'satisfaction_rating' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
