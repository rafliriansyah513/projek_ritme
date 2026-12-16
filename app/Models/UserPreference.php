<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPreference extends Model
{
    protected $table = 'user_preferences';

    protected $primaryKey = 'preference_id';

    public const CREATED_AT = null;

    protected $fillable = [
        'user_id',
        'preferred_focus_duration',
        'preferred_break_duration',
        'reminder_enabled',
        'reminder_time',
        'daily_checkin_enabled',
        'weekly_report_enabled',
    ];

    protected function casts(): array
    {
        return [
            'preferred_focus_duration' => 'integer',
            'preferred_break_duration' => 'integer',
            'reminder_enabled' => 'boolean',
            'daily_checkin_enabled' => 'boolean',
            'weekly_report_enabled' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
