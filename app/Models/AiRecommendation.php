<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AiRecommendation extends Model
{
    protected $table = 'ai_recommendations';

    protected $primaryKey = 'recommendation_id';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'recommendation_type',
        'recommendation_title',
        'recommendation_content',
        'recommendation_reason',
        'priority',
        'source_date',
        'model_name',
        'status',
        'generated_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'source_date' => 'date',
            'generated_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function feedbacks(): HasMany
    {
        return $this->hasMany(RecommendationFeedback::class, 'recommendation_id', 'recommendation_id');
    }
}
