<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProfile extends Model
{
    protected $table = 'user_profiles';

    protected $primaryKey = 'profile_id';

    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'occupation',
        'primary_goal',
        'productive_start',
        'productive_end',
        'timezone',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function occupationOption(): BelongsTo
    {
        return $this->belongsTo(OccupationOption::class, 'occupation', 'slug');
    }
}
