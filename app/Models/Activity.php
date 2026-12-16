<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activity extends Model
{
    protected $table = 'activities';

    protected $primaryKey = 'activity_id';

    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'priority',
        'complexity',
        'estimated_duration',
        'scheduled_start',
        'scheduled_end',
        'deadline',
        'status',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'estimated_duration' => 'integer',
            'scheduled_start' => 'datetime',
            'scheduled_end' => 'datetime',
            'deadline' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ActivityCategory::class, 'category_id', 'category_id');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(ActivitySession::class, 'activity_id', 'activity_id');
    }
}
