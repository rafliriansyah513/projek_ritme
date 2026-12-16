<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DigitalUsageLog extends Model
{
    protected $table = 'digital_usage_logs';

    protected $primaryKey = 'usage_id';

    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'application_name',
        'usage_category',
        'usage_date',
        'duration_minutes',
    ];

    protected function casts(): array
    {
        return [
            'usage_date' => 'date',
            'duration_minutes' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
