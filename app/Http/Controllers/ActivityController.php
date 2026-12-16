<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityCategory;
use App\Services\MetricsService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function __construct(
        private readonly MetricsService $metricsService,
    ) {}

    public function index(Request $request): View
    {
        $userId = (int) $request->user()->user_id;
        $selectedDate = $request->filled('date')
            ? Carbon::parse((string) $request->input('date'))->toDateString()
            : null;
        $selectedCategoryId = $request->filled('category_id')
            ? (int) $request->input('category_id')
            : null;
        $selectedStatus = $request->filled('status')
            ? (string) $request->input('status')
            : null;

        $query = Activity::query()
            ->with('category')
            ->where('user_id', $userId);

        if ($selectedDate !== null) {
            $query->where(function ($q) use ($selectedDate) {
                $q->whereDate('scheduled_start', $selectedDate)
                    ->orWhere(function ($sub) use ($selectedDate) {
                        $sub->whereNull('scheduled_start')
                            ->whereDate('created_at', $selectedDate);
                    });
            });
        }

        if ($selectedCategoryId !== null) {
            $query->where('category_id', $selectedCategoryId);
        }

        if ($selectedStatus !== null && in_array($selectedStatus, ['pending', 'in_progress', 'completed', 'cancelled'], true)) {
            $query->where('status', $selectedStatus);
        }

        $activities = $query
            ->orderByRaw("FIELD(status, 'in_progress', 'pending', 'completed', 'cancelled')")
            ->orderByRaw("FIELD(priority, 'urgent', 'high', 'medium', 'low')")
            ->orderByDesc('scheduled_start')
            ->orderByDesc('created_at')
            ->get();

        $categories = ActivityCategory::query()
            ->where('is_active', true)
            ->orderBy('category_name')
            ->get();

        $allCategories = ActivityCategory::query()
            ->orderBy('category_name')
            ->get();

        $overlappingIds = $this->findOverlappingActivityIds($userId, $activities);

        return view('planner.index', [
            'activities' => $activities,
            'categories' => $categories,
            'allCategories' => $allCategories,
            'selectedDate' => $selectedDate,
            'selectedCategoryId' => $selectedCategoryId,
            'selectedStatus' => $selectedStatus,
            'overlappingIds' => $overlappingIds,
            'today' => now()->toDateString(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $userId = (int) $request->user()->user_id;

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'category_id' => ['required', 'integer', 'exists:activity_categories,category_id'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
            'complexity' => ['required', 'in:low,medium,high'],
            'estimated_duration' => ['required', 'integer', 'min:1', 'max:1440'],
            'scheduled_start' => ['nullable', 'date', 'required_with:scheduled_end'],
            'scheduled_end' => ['nullable', 'date', 'after:scheduled_start'],
            'deadline' => ['nullable', 'date'],
        ], [
            'scheduled_end.after' => 'Waktu selesai harus lebih besar dari waktu mulai.',
            'scheduled_start.required_with' => 'Waktu mulai wajib diisi jika waktu selesai ditentukan.',
        ]);

        $categoryActive = ActivityCategory::query()
            ->where('category_id', $validated['category_id'])
            ->where('is_active', true)
            ->exists();

        if (! $categoryActive) {
            return back()
                ->withErrors(['category_id' => 'Kategori yang dipilih sudah tidak aktif.'])
                ->withInput();
        }

        $scheduledStart = ! empty($validated['scheduled_start']) ? Carbon::parse($validated['scheduled_start']) : null;
        $scheduledEnd = ! empty($validated['scheduled_end']) ? Carbon::parse($validated['scheduled_end']) : null;
        $deadline = ! empty($validated['deadline']) ? Carbon::parse($validated['deadline']) : null;

        $conflicts = $this->detectScheduleConflicts($userId, $scheduledStart, $scheduledEnd);

        $activity = Activity::create([
            'user_id' => $userId,
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'priority' => $validated['priority'],
            'complexity' => $validated['complexity'],
            'estimated_duration' => (int) $validated['estimated_duration'],
            'scheduled_start' => $scheduledStart,
            'scheduled_end' => $scheduledEnd,
            'deadline' => $deadline,
            'status' => 'pending',
        ]);

        $syncDate = $this->resolveActivityMetricDate($activity);
        $this->metricsService->syncDailyMetrics($userId, $syncDate);

        $redirect = redirect()->route('planner.index', array_filter([
            'date' => $request->input('filter_date'),
        ]))->with('status', "Aktivitas \"{$activity->title}\" berhasil ditambahkan.");

        if ($conflicts->isNotEmpty()) {
            $titles = $conflicts->pluck('title')->implode(', ');
            $redirect->with('warning', "Peringatan bentrok jadwal: waktu aktivitas ini bertabrakan dengan {$titles}.");
        }

        return $redirect;
    }

    public function update(Request $request, int $activityId): RedirectResponse
    {
        $userId = (int) $request->user()->user_id;

        $activity = Activity::query()
            ->where('user_id', $userId)
            ->where('activity_id', $activityId)
            ->firstOrFail();

        $oldDate = $this->resolveActivityMetricDate($activity);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'category_id' => ['required', 'integer', 'exists:activity_categories,category_id'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
            'complexity' => ['required', 'in:low,medium,high'],
            'estimated_duration' => ['required', 'integer', 'min:1', 'max:1440'],
            'scheduled_start' => ['nullable', 'date', 'required_with:scheduled_end'],
            'scheduled_end' => ['nullable', 'date', 'after:scheduled_start'],
            'deadline' => ['nullable', 'date'],
            'status' => ['required', 'in:pending,in_progress,completed,cancelled'],
        ], [
            'scheduled_end.after' => 'Waktu selesai harus lebih besar dari waktu mulai.',
            'scheduled_start.required_with' => 'Waktu mulai wajib diisi jika waktu selesai ditentukan.',
        ]);

        $scheduledStart = ! empty($validated['scheduled_start']) ? Carbon::parse($validated['scheduled_start']) : null;
        $scheduledEnd = ! empty($validated['scheduled_end']) ? Carbon::parse($validated['scheduled_end']) : null;
        $deadline = ! empty($validated['deadline']) ? Carbon::parse($validated['deadline']) : null;

        $conflicts = $this->detectScheduleConflicts($userId, $scheduledStart, $scheduledEnd, $activity->activity_id);

        $completedAt = $validated['status'] === 'completed'
            ? ($activity->completed_at ?? now())
            : null;

        $activity->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'priority' => $validated['priority'],
            'complexity' => $validated['complexity'],
            'estimated_duration' => (int) $validated['estimated_duration'],
            'scheduled_start' => $scheduledStart,
            'scheduled_end' => $scheduledEnd,
            'deadline' => $deadline,
            'status' => $validated['status'],
            'completed_at' => $completedAt,
        ]);

        $newDate = $this->resolveActivityMetricDate($activity->fresh());
        $this->metricsService->syncDailyMetrics($userId, $oldDate);
        if ($newDate !== $oldDate) {
            $this->metricsService->syncDailyMetrics($userId, $newDate);
        }

        $redirect = back()->with('status', "Aktivitas \"{$activity->title}\" berhasil diperbarui.");

        if ($conflicts->isNotEmpty()) {
            $titles = $conflicts->pluck('title')->implode(', ');
            $redirect->with('warning', "Peringatan bentrok jadwal: waktu aktivitas ini bertabrakan dengan {$titles}.");
        }

        return $redirect;
    }

    public function updateStatus(Request $request, int $activityId): RedirectResponse
    {
        $userId = (int) $request->user()->user_id;

        $validated = $request->validate([
            'status' => ['required', 'in:pending,in_progress,completed,cancelled'],
        ]);

        $activity = Activity::query()
            ->where('user_id', $userId)
            ->where('activity_id', $activityId)
            ->firstOrFail();

        $activity->update([
            'status' => $validated['status'],
            'completed_at' => $validated['status'] === 'completed' ? now() : null,
        ]);

        $this->metricsService->syncDailyMetrics($userId, $this->resolveActivityMetricDate($activity));

        $label = match ($validated['status']) {
            'in_progress' => 'sedang berjalan',
            'completed' => 'selesai',
            'cancelled' => 'dibatalkan',
            default => 'tertunda',
        };

        return back()->with('status', "Status \"{$activity->title}\" diubah menjadi {$label}.");
    }

    public function destroy(Request $request, int $activityId): RedirectResponse
    {
        $userId = (int) $request->user()->user_id;

        $activity = Activity::query()
            ->where('user_id', $userId)
            ->where('activity_id', $activityId)
            ->firstOrFail();

        $title = $activity->title;
        $metricDate = $this->resolveActivityMetricDate($activity);

        $activity->delete();

        $this->metricsService->syncDailyMetrics($userId, $metricDate);

        return back()->with('status', "Aktivitas \"{$title}\" telah dihapus.");
    }

    private function resolveActivityMetricDate(Activity $activity): string
    {
        if ($activity->scheduled_start) {
            return $activity->scheduled_start->toDateString();
        }

        if ($activity->created_at) {
            return $activity->created_at->toDateString();
        }

        return now()->toDateString();
    }

    private function detectScheduleConflicts(
        int $userId,
        ?Carbon $start,
        ?Carbon $end,
        ?int $ignoreActivityId = null
    ) {
        if (! $start || ! $end) {
            return collect();
        }

        return Activity::query()
            ->where('user_id', $userId)
            ->where('status', '!=', 'cancelled')
            ->whereNotNull('scheduled_start')
            ->whereNotNull('scheduled_end')
            ->when($ignoreActivityId !== null, fn ($q) => $q->where('activity_id', '!=', $ignoreActivityId))
            ->whereDate('scheduled_start', $start->toDateString())
            ->where('scheduled_start', '<', $end)
            ->where('scheduled_end', '>', $start)
            ->get(['activity_id', 'title', 'scheduled_start', 'scheduled_end']);
    }

    private function findOverlappingActivityIds(int $userId, $displayedActivities): array
    {
        $scheduled = Activity::query()
            ->where('user_id', $userId)
            ->where('status', '!=', 'cancelled')
            ->whereNotNull('scheduled_start')
            ->whereNotNull('scheduled_end')
            ->get(['activity_id', 'scheduled_start', 'scheduled_end']);

        $overlapping = [];
        $displayedIds = $displayedActivities->pluck('activity_id')->flip();

        foreach ($scheduled as $a) {
            if (! $displayedIds->has($a->activity_id)) {
                continue;
            }
            foreach ($scheduled as $b) {
                if ($a->activity_id === $b->activity_id) {
                    continue;
                }
                if (
                    $a->scheduled_start->toDateString() === $b->scheduled_start->toDateString()
                    && $a->scheduled_start->lt($b->scheduled_end)
                    && $a->scheduled_end->gt($b->scheduled_start)
                ) {
                    $overlapping[] = $a->activity_id;
                    break;
                }
            }
        }

        return $overlapping;
    }
}
