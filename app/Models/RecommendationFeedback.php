<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecommendationFeedback extends Model
{
    protected $table = 'recommendation_feedback';

    protected $primaryKey = 'feedback_id';

    public const UPDATED_AT = null;

    protected $fillable = [
        'recommendation_id',
        'user_id',
        'usefulness_rating',
        'implementation_status',
        'feedback_notes',
    ];

    protected function casts(): array
    {
        return [
            'usefulness_rating' => 'integer',
        ];
    }

    public function recommendation(): BelongsTo
    {
        return $this->belongsTo(AiRecommendation::class, 'recommendation_id', 'recommendation_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
