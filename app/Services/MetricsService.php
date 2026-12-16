<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\ActivitySession;
use App\Models\DailyMetric;
use App\Models\DigitalUsageLog;
use App\Models\WellbeingCheckin;
use Carbon\Carbon;

class MetricsService
{
    /**
     * Recalculate and upsert daily metrics for a user on a given date
     * without removing or modifying historical metrics on other dates.
     */
    public function syncDailyMetrics(int $userId, string $date): DailyMetric
    {
        $targetDate = Carbon::parse($date)->toDateString();

        $activities = Activity::query()
            ->where('user_id', $userId)
            ->where(function ($query) use ($targetDate) {
                $query->whereDate('scheduled_start', $targetDate)
                    ->orWhere(function ($subQuery) use ($targetDate) {
                        $subQuery->whereNull('scheduled_start')
                            ->whereDate('created_at', $targetDate);
                    });
            })
            ->where('status', '!=', 'cancelled')
            ->get(['activity_id', 'status']);

        $totalActivities = $activities->count();
        $completedActivities = $activities->where('status', 'completed')->count();
        $taskCompletionRate = $totalActivities > 0
            ? round(($completedActivities / $totalActivities) * 100, 2)
            : 0.00;

        $sessions = ActivitySession::query()
            ->where('user_id', $userId)
            ->whereDate('started_at', $targetDate)
            ->where('session_status', 'completed')
            ->get(['session_type', 'duration_minutes']);

        $totalFocusMinutes = (int) $sessions
            ->where('session_type', 'focus')
            ->sum('duration_minutes');

        $totalBreakMinutes = (int) $sessions
            ->where('session_type', 'break')
            ->sum('duration_minutes');

        $totalDigitalMinutes = (int) DigitalUsageLog::query()
            ->where('user_id', $userId)
            ->whereDate('usage_date', $targetDate)
            ->sum('duration_minutes');

        $checkins = WellbeingCheckin::query()
            ->where('user_id', $userId)
            ->whereDate('checkin_date', $targetDate)
            ->get(['stress_level', 'mood_score']);

        $averageStress = $checkins->isNotEmpty()
            ? round((float) $checkins->avg('stress_level'), 2)
            : null;

        $averageMood = $checkins->isNotEmpty()
            ? round((float) $checkins->avg('mood_score'), 2)
            : null;

        return DailyMetric::updateOrCreate(
            [
                'user_id' => $userId,
                'metric_date' => $targetDate,
            ],
            [
                'total_activities' => $totalActivities,
                'completed_activities' => $completedActivities,
                'task_completion_rate' => $taskCompletionRate,
                'total_focus_minutes' => $totalFocusMinutes,
                'total_break_minutes' => $totalBreakMinutes,
                'total_digital_minutes' => $totalDigitalMinutes,
                'average_stress_level' => $averageStress,
                'average_mood_score' => $averageMood,
                'analysis_created_at' => now(),
            ]
        );
    }
}
