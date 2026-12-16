<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminNotificationHistory extends Model
{
    protected $table = 'admin_notification_histories';
    protected $primaryKey = 'history_id';

    protected $fillable = [
        'admin_user_id', 'target', 'recipient_count', 'notification_type', 'title', 'message', 'sent_at',
    ];

    protected function casts(): array
    {
        return ['sent_at' => 'datetime'];
    }
}
