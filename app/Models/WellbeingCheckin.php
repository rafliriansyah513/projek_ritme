<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WellbeingCheckin extends Model
{
    protected $table = 'wellbeing_checkins';

    protected $primaryKey = 'checkin_id';

    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'mood_score',
        'stress_level',
        'energy_level',
        'sleep_quality',
        'concentration_level',
        'personal_notes',
        'checkin_date',
    ];

    protected function casts(): array
    {
        return [
            'mood_score' => 'integer',
            'stress_level' => 'integer',
            'energy_level' => 'integer',
            'sleep_quality' => 'integer',
            'concentration_level' => 'integer',
            'checkin_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
