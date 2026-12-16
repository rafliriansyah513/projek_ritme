<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivitySession;
use App\Models\AiRecommendation;
use App\Models\DailyMetric;
use App\Models\DigitalUsageLog;
use App\Models\DistractionLog;
use App\Models\Notification;
use App\Models\RecommendationFeedback;
use App\Models\WellbeingCheckin;
use App\Services\MetricsService;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly MetricsService $metricsService,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user()->load(['profile', 'preference']);
        $userId = (int) $user->user_id;
        $today = now()->toDateString();

        $hasTodayTransactions = $this->hasTransactionsOnDate($userId, $today);
        $latestDataDate = $this->findLatestUserDataDate($userId);

        if ($request->filled('date')) {
            try {
                $selectedDate = Carbon::parse((string) $request->input('date'))->toDateString();
            } catch (\Throwable) {
                $selectedDate = $hasTodayTransactions ? $today : ($latestDataDate ?? $today);
            }
        } else {
            $selectedDate = $hasTodayTransactions ? $today : ($latestDataDate ?? $today);
        }

        $isHistoricalFallback = ! $request->filled('date')
            && ! $hasTodayTransactions
            && $latestDataDate !== null
            && $latestDataDate !== $today;

        $hasSelectedDateTransactions = $this->hasTransactionsOnDate($userId, $selectedDate);

        if ($hasSelectedDateTransactions && (
            $selectedDate === $today
            || ! DailyMetric::query()->where('user_id', $userId)->whereDate('metric_date', $selectedDate)->exists()
        )) {
            $metric = $this->metricsService->syncDailyMetrics($userId, $selectedDate);
        } else {
            $metric = DailyMetric::query()
                ->where('user_id', $userId)
                ->whereDate('metric_date', $selectedDate)
                ->first();
        }

        if (! $metric) {
            $metric = new DailyMetric([
                'user_id' => $userId,
                'metric_date' => $selectedDate,
                'total_activities' => 0,
                'completed_activities' => 0,
                'task_completion_rate' => 0.00,
                'total_focus_minutes' => 0,
                'total_break_minutes' => 0,
                'total_digital_minutes' => 0,
                'average_stress_level' => null,
                'average_mood_score' => null,
            ]);
        }

        $activities = Activity::query()
            ->with('category')
            ->where('user_id', $userId)
            ->where(function ($query) use ($selectedDate) {
                $query->whereDate('scheduled_start', $selectedDate)
                    ->orWhere(function ($subQuery) use ($selectedDate) {
                        $subQuery->whereNull('scheduled_start')
                            ->whereDate('created_at', $selectedDate);
                    });
            })
            ->where('status', '!=', 'cancelled')
            ->orderByRaw("FIELD(priority, 'urgent', 'high', 'medium', 'low')")
            ->orderBy('scheduled_start')
            ->get();

        $todoActivities = $activities->whereIn('status', ['pending', 'in_progress'])->values();
        $completedActivities = $activities->where('status', 'completed')->values();

        $focusRatingRaw = ActivitySession::query()
            ->where('user_id', $userId)
            ->whereDate('started_at', $selectedDate)
            ->where('session_type', 'focus')
            ->whereNotNull('focus_rating')
            ->avg('focus_rating');

        $avgFocusRating = $focusRatingRaw !== null ? round((float) $focusRatingRaw, 1) : null;

        $distractionCount = DistractionLog::query()
            ->where('user_id', $userId)
            ->whereDate('occurred_at', $selectedDate)
            ->count();

        $focusEfficiency = $this->calculateFocusEfficiency(
            (int) $metric->total_focus_minutes,
            (int) $metric->total_digital_minutes,
            $avgFocusRating,
            $distractionCount
        );

        $balanceScore = $this->calculateDigitalBalanceScore($metric, $hasSelectedDateTransactions);

        $recommendations = AiRecommendation::query()
            ->with(['feedbacks' => fn ($q) => $q->where('user_id', $userId)->latest('created_at')])
            ->where('user_id', $userId)
            ->whereIn('status', ['pending', 'accepted'])
            ->orderByRaw("FIELD(priority, 'high', 'medium', 'low')")
            ->orderByDesc('generated_at')
            ->take(5)
            ->get();

        $chartData = $this->buildSevenDayChartData($userId, $selectedDate);

        $unreadNotificationsCount = Notification::query()
            ->where('user_id', $userId)
            ->where('is_read', false)
            ->count();

        return view('dashboard.index', [
            'user' => $user,
            'today' => $today,
            'selectedDate' => $selectedDate,
            'latestDataDate' => $latestDataDate,
            'hasTodayTransactions' => $hasTodayTransactions,
            'isHistoricalFallback' => $isHistoricalFallback,
            'metric' => $metric,
            'todoActivities' => $todoActivities,
            'completedActivities' => $completedActivities,
            'avgFocusRating' => $avgFocusRating,
            'distractionCount' => $distractionCount,
            'focusEfficiency' => $focusEfficiency,
            'balanceScore' => $balanceScore,
            'recommendations' => $recommendations,
            'chartData' => $chartData,
            'unreadNotificationsCount' => $unreadNotificationsCount,
        ]);
    }

    public function syncMetrics(Request $request): RedirectResponse
    {
        $date = $request->input('date', now()->toDateString());
        $targetDate = Carbon::parse((string) $date)->toDateString();

        $this->metricsService->syncDailyMetrics((int) $request->user()->user_id, $targetDate);

        return redirect()
            ->route('dashboard', ['date' => $targetDate])
            ->with('status', 'Metrik harian untuk tanggal ' . Carbon::parse($targetDate)->translatedFormat('d M Y') . ' berhasil disinkronkan.');
    }

    public function updateRecommendationStatus(Request $request, int $recommendationId): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:accepted,dismissed,completed'],
        ]);

        $recommendation = AiRecommendation::query()
            ->where('user_id', $request->user()->user_id)
            ->where('recommendation_id', $recommendationId)
            ->firstOrFail();

        $recommendation->update([
            'status' => $validated['status'],
        ]);

        $label = match ($validated['status']) {
            'accepted' => 'diterima',
            'completed' => 'diselesaikan',
            default => 'diabaikan',
        };

        return back()->with('status', "Rekomendasi \"{$recommendation->recommendation_title}\" telah {$label}.");
    }

    public function storeRecommendationFeedback(Request $request, int $recommendationId): RedirectResponse
    {
        $validated = $request->validate([
            'usefulness_rating' => ['required', 'integer', 'min:1', 'max:5'],
            'implementation_status' => ['required', 'in:not_started,in_progress,completed,skipped'],
            'feedback_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $userId = (int) $request->user()->user_id;

        $recommendation = AiRecommendation::query()
            ->where('user_id', $userId)
            ->where('recommendation_id', $recommendationId)
            ->firstOrFail();

        RecommendationFeedback::updateOrCreate(
            [
                'recommendation_id' => $recommendation->recommendation_id,
                'user_id' => $userId,
            ],
            [
                'usefulness_rating' => $validated['usefulness_rating'],
                'implementation_status' => $validated['implementation_status'],
                'feedback_notes' => $validated['feedback_notes'] ?? null,
            ]
        );

        return back()->with('status', "Umpan balik untuk \"{$recommendation->recommendation_title}\" berhasil disimpan.");
    }

    private function hasTransactionsOnDate(int $userId, string $date): bool
    {
        $hasActivities = Activity::query()
            ->where('user_id', $userId)
            ->where(function ($query) use ($date) {
                $query->whereDate('scheduled_start', $date)
                    ->orWhere(function ($subQuery) use ($date) {
                        $subQuery->whereNull('scheduled_start')
                            ->whereDate('created_at', $date);
                    });
            })
            ->exists();

        if ($hasActivities) {
            return true;
        }

        $hasSessions = ActivitySession::query()
            ->where('user_id', $userId)
            ->whereDate('started_at', $date)
            ->exists();

        if ($hasSessions) {
            return true;
        }

        $hasDigital = DigitalUsageLog::query()
            ->where('user_id', $userId)
            ->whereDate('usage_date', $date)
            ->exists();

        if ($hasDigital) {
            return true;
        }

        return WellbeingCheckin::query()
            ->where('user_id', $userId)
            ->whereDate('checkin_date', $date)
            ->exists();
    }

    private function findLatestUserDataDate(int $userId): ?string
    {
        $candidates = array_filter([
            DailyMetric::query()->where('user_id', $userId)->max('metric_date'),
            Activity::query()->where('user_id', $userId)->selectRaw('MAX(DATE(scheduled_start)) as d')->value('d'),
            ActivitySession::query()->where('user_id', $userId)->selectRaw('MAX(DATE(started_at)) as d')->value('d'),
            DigitalUsageLog::query()->where('user_id', $userId)->max('usage_date'),
            WellbeingCheckin::query()->where('user_id', $userId)->max('checkin_date'),
        ]);

        if ($candidates === []) {
            return null;
        }

        $normalized = array_map(
            fn ($d) => Carbon::parse((string) $d)->toDateString(),
            $candidates
        );

        rsort($normalized);

        return $normalized[0] ?? null;
    }

    private function calculateFocusEfficiency(
        int $focusMinutes,
        int $digitalMinutes,
        ?float $avgFocusRating,
        int $distractionCount
    ): int {
        if ($focusMinutes === 0 && $avgFocusRating === null) {
            return 0;
        }

        $ratingPart = $avgFocusRating !== null
            ? ($avgFocusRating / 5) * 65
            : ($focusMinutes > 0 ? 45 : 0);

        $totalScreen = $focusMinutes + $digitalMinutes;
        $focusShare = $totalScreen > 0
            ? ($focusMinutes / $totalScreen) * 35
            : ($focusMinutes > 0 ? 35 : 0);

        $distractionPenalty = min(25, $distractionCount * 6);

        return (int) round(max(10, min(100, $ratingPart + $focusShare - $distractionPenalty)));
    }

    private function calculateDigitalBalanceScore(DailyMetric $metric, bool $hasData): int
    {
        if (! $hasData && (int) $metric->total_activities === 0 && (int) $metric->total_focus_minutes === 0 && (int) $metric->total_digital_minutes === 0) {
            return 0;
        }

        $completionScore = ((float) $metric->task_completion_rate / 100) * 30;

        $focusMinutes = (int) $metric->total_focus_minutes;
        $digitalMinutes = (int) $metric->total_digital_minutes;
        $combined = $focusMinutes + $digitalMinutes;
        $focusRatioScore = $combined > 0 ? ($focusMinutes / $combined) * 30 : 15;

        $expectedBreak = $focusMinutes > 0 ? max(5, ($focusMinutes / 25) * 5) : 5;
        $breakScore = $focusMinutes > 0
            ? min(10, ((int) $metric->total_break_minutes / $expectedBreak) * 10)
            : ((int) $metric->total_break_minutes > 0 ? 10 : 5);

        $mood = $metric->average_mood_score;
        $stress = $metric->average_stress_level;
        if ($mood !== null && $stress !== null) {
            $wellbeingScore = (($mood / 5) * 15) + (((6 - $stress) / 5) * 15);
        } else {
            $wellbeingScore = 15;
        }

        return (int) round(max(0, min(100, $completionScore + $focusRatioScore + $breakScore + $wellbeingScore)));
    }

    private function buildSevenDayChartData(int $userId, string $endDateString): array
    {
        $endDate = Carbon::parse($endDateString)->startOfDay();
        $startDate = $endDate->copy()->subDays(6);

        $metricsByDate = DailyMetric::query()
            ->where('user_id', $userId)
            ->whereBetween('metric_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->get()
            ->keyBy(fn (DailyMetric $m) => $m->metric_date->toDateString());

        $sessionsByDate = ActivitySession::query()
            ->select(
                DB::raw('DATE(started_at) as session_date'),
                'session_type',
                DB::raw('SUM(duration_minutes) as total_minutes')
            )
            ->where('user_id', $userId)
            ->whereBetween(DB::raw('DATE(started_at)'), [$startDate->toDateString(), $endDate->toDateString()])
            ->where('session_status', 'completed')
            ->groupBy('session_date', 'session_type')
            ->get();

        $distractionsByDate = DistractionLog::query()
            ->select(
                DB::raw('DATE(occurred_at) as log_date'),
                DB::raw('COUNT(*) as total_count')
            )
            ->where('user_id', $userId)
            ->whereBetween(DB::raw('DATE(occurred_at)'), [$startDate->toDateString(), $endDate->toDateString()])
            ->groupBy('log_date')
            ->pluck('total_count', 'log_date');

        $checkinsByDate = WellbeingCheckin::query()
            ->select(
                'checkin_date',
                DB::raw('AVG(mood_score) as avg_mood'),
                DB::raw('AVG(stress_level) as avg_stress')
            )
            ->where('user_id', $userId)
            ->whereBetween('checkin_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->groupBy('checkin_date')
            ->get()
            ->keyBy(fn ($row) => Carbon::parse((string) $row->checkin_date)->toDateString());

        $labels = [];
        $focusSeries = [];
        $breakSeries = [];
        $distractionSeries = [];
        $moodSeries = [];
        $stressSeries = [];

        foreach (CarbonPeriod::create($startDate, $endDate) as $day) {
            $dateKey = $day->toDateString();
            $labels[] = $day->format('d M');

            $dailyMetric = $metricsByDate->get($dateKey);

            $focusFromSessions = (int) $sessionsByDate
                ->where('session_date', $dateKey)
                ->where('session_type', 'focus')
                ->sum('total_minutes');

            $breakFromSessions = (int) $sessionsByDate
                ->where('session_date', $dateKey)
                ->where('session_type', 'break')
                ->sum('total_minutes');

            $focusSeries[] = $dailyMetric ? (int) $dailyMetric->total_focus_minutes : $focusFromSessions;
            $breakSeries[] = $dailyMetric ? (int) $dailyMetric->total_break_minutes : $breakFromSessions;
            $distractionSeries[] = (int) ($distractionsByDate[$dateKey] ?? 0);

            $checkin = $checkinsByDate->get($dateKey);
            $moodSeries[] = $dailyMetric && $dailyMetric->average_mood_score !== null
                ? round((float) $dailyMetric->average_mood_score, 2)
                : ($checkin ? round((float) $checkin->avg_mood, 2) : null);

            $stressSeries[] = $dailyMetric && $dailyMetric->average_stress_level !== null
                ? round((float) $dailyMetric->average_stress_level, 2)
                : ($checkin ? round((float) $checkin->avg_stress, 2) : null);
        }

        return [
            'labels' => $labels,
            'focusMinutes' => $focusSeries,
            'breakMinutes' => $breakSeries,
            'distractions' => $distractionSeries,
            'moodScores' => $moodSeries,
            'stressLevels' => $stressSeries,
        ];
    }
}
