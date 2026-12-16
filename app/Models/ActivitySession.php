<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ActivitySession extends Model
{
    protected $table = 'activity_sessions';

    protected $primaryKey = 'session_id';

    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'activity_id',
        'session_type',
        'started_at',
        'ended_at',
        'duration_minutes',
        'focus_rating',
        'session_status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
            'duration_minutes' => 'integer',
            'focus_rating' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class, 'activity_id', 'activity_id');
    }

    public function distractions(): HasMany
    {
        return $this->hasMany(DistractionLog::class, 'session_id', 'session_id');
    }
}
