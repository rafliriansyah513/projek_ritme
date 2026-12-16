<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /** @var string */
    protected $table = 'users';

    /** @var string */
    protected $primaryKey = 'user_id';

    /** @var bool */
    public $timestamps = true;

    /** @var string */
    protected $authPasswordName = 'password_hash';

    /** @var string|null */
    protected $rememberTokenName = null;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'full_name',
        'avatar_path',
        'email',
        'password_hash',
        'role',
        'account_status',
        'email_verified_at',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password_hash',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
        ];
    }

    /**
     * Override default password getter so Auth::attempt() reads password_hash.
     */
    public function getAuthPassword(): string
    {
        return (string) $this->password_hash;
    }

    /**
     * Disable remember_token lookups because users table has no remember_token column.
     */
    public function getRememberTokenName(): ?string
    {
        return null;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isActive(): bool
    {
        return $this->account_status === 'active';
    }

    public function profile(): HasOne
    {
        return $this->hasOne(UserProfile::class, 'user_id', 'user_id');
    }

    public function preference(): HasOne
    {
        return $this->hasOne(UserPreference::class, 'user_id', 'user_id');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class, 'user_id', 'user_id');
    }

    public function activitySessions(): HasMany
    {
        return $this->hasMany(ActivitySession::class, 'user_id', 'user_id');
    }

    public function distractionLogs(): HasMany
    {
        return $this->hasMany(DistractionLog::class, 'user_id', 'user_id');
    }

    public function digitalUsageLogs(): HasMany
    {
        return $this->hasMany(DigitalUsageLog::class, 'user_id', 'user_id');
    }

    public function wellbeingCheckins(): HasMany
    {
        return $this->hasMany(WellbeingCheckin::class, 'user_id', 'user_id');
    }

    public function dailyReviews(): HasMany
    {
        return $this->hasMany(DailyReview::class, 'user_id', 'user_id');
    }

    public function dailyMetrics(): HasMany
    {
        return $this->hasMany(DailyMetric::class, 'user_id', 'user_id');
    }

    public function aiRecommendations(): HasMany
    {
        return $this->hasMany(AiRecommendation::class, 'user_id', 'user_id');
    }

    public function recommendationFeedbacks(): HasMany
    {
        return $this->hasMany(RecommendationFeedback::class, 'user_id', 'user_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'user_id', 'user_id');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AdminAuditLog::class, 'actor_user_id', 'user_id');
    }
}
