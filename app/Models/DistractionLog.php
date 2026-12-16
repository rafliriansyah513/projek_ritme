<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DistractionLog extends Model
{
    protected $table = 'distraction_logs';

    protected $primaryKey = 'distraction_id';

    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'session_id',
        'distraction_type',
        'description',
        'occurred_at',
    ];

    protected function casts(): array
    {
        return [
            'occurred_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(ActivitySession::class, 'session_id', 'session_id');
    }
}
