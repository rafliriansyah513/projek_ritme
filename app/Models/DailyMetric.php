<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyMetric extends Model
{
    protected $table = 'daily_metrics';

    protected $primaryKey = 'metric_id';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'metric_date',
        'total_activities',
        'completed_activities',
        'task_completion_rate',
        'total_focus_minutes',
        'total_break_minutes',
        'total_digital_minutes',
        'average_stress_level',
        'average_mood_score',
        'analysis_created_at',
    ];

    protected function casts(): array
    {
        return [
            'metric_date' => 'date',
            'total_activities' => 'integer',
            'completed_activities' => 'integer',
            'task_completion_rate' => 'float',
            'total_focus_minutes' => 'integer',
            'total_break_minutes' => 'integer',
            'total_digital_minutes' => 'integer',
            'average_stress_level' => 'float',
            'average_mood_score' => 'float',
            'analysis_created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
