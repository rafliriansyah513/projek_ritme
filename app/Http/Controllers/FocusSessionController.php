<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivitySession;
use App\Models\DistractionLog;
use App\Services\MetricsService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FocusSessionController extends Controller
{
    public function __construct(
        private readonly MetricsService $metricsService,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user()->load('preference');
        $userId = (int) $user->user_id;
        $today = now()->toDateString();

        $selectedDate = $request->filled('date')
            ? Carbon::parse((string) $request->input('date'))->toDateString()
            : $today;

        $selectedActivityId = $request->filled('activity_id')
            ? (int) $request->input('activity_id')
            : null;

        if ($selectedActivityId !== null) {
            $ownsActivity = Activity::query()
                ->where('user_id', $userId)
                ->where('activity_id', $selectedActivityId)
                ->exists();
            if (! $ownsActivity) {
                $selectedActivityId = null;
            }
        }

        $activities = Activity::query()
            ->with('category')
            ->where('user_id', $userId)
            ->where('status', '!=', 'cancelled')
            ->orderByRaw("FIELD(status, 'in_progress', 'pending', 'completed')")
            ->orderByRaw("FIELD(priority, 'urgent', 'high', 'medium', 'low')")
            ->get();

        $activeSession = ActivitySession::query()
            ->with(['activity.category', 'distractions' => fn ($q) => $q->latest('occurred_at')])
            ->where('user_id', $userId)
            ->whereIn('session_status', ['running', 'paused'])
            ->latest('started_at')
            ->first();

        $sessions = ActivitySession::query()
            ->with(['activity.category', 'distractions'])
            ->where('user_id', $userId)
            ->whereDate('started_at', $selectedDate)
            ->orderByDesc('started_at')
            ->get();

        $distractions = DistractionLog::query()
            ->with('session.activity')
            ->where('user_id', $userId)
            ->whereDate('occurred_at', $selectedDate)
            ->orderByDesc('occurred_at')
            ->get();

        $latestSessionDate = ActivitySession::query()
            ->where('user_id', $userId)
            ->selectRaw('MAX(DATE(started_at)) as d')
            ->value('d');

        return view('timer.index', [
            'user' => $user,
            'today' => $today,
            'selectedDate' => $selectedDate,
            'latestSessionDate' => $latestSessionDate ? Carbon::parse((string) $latestSessionDate)->toDateString() : null,
            'selectedActivityId' => $selectedActivityId,
            'activities' => $activities,
            'activeSession' => $activeSession,
            'sessions' => $sessions,
            'distractions' => $distractions,
            'defaultFocusMinutes' => (int) ($user->preference?->preferred_focus_duration ?? 25),
            'defaultBreakMinutes' => (int) ($user->preference?->preferred_break_duration ?? 5),
        ]);
    }

    public function start(Request $request): JsonResponse|RedirectResponse
    {
        $userId = (int) $request->user()->user_id;

        $validated = $request->validate([
            'session_type' => ['required', 'in:focus,break'],
            'activity_id' => ['nullable', 'integer'],
        ]);

        $activityId = $validated['activity_id'] ?? null;
        if ($activityId !== null) {
            $ownsActivity = Activity::query()
                ->where('user_id', $userId)
                ->where('activity_id', $activityId)
                ->exists();

            if (! $ownsActivity) {
                if ($request->expectsJson()) {
                    return response()->json(['message' => 'Aktivitas tidak valid untuk akun ini.'], 422);
                }

                return back()->withErrors(['activity_id' => 'Aktivitas tidak valid untuk akun ini.']);
            }
        }

        $existing = ActivitySession::query()
            ->where('user_id', $userId)
            ->whereIn('session_status', ['running', 'paused'])
            ->first();

        if ($existing) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Masih ada sesi yang aktif. Selesaikan sesi tersebut terlebih dahulu.',
                ], 422);
            }

            return back()->with('warning', 'Masih ada sesi yang aktif. Selesaikan sesi tersebut terlebih dahulu.');
        }

        $session = ActivitySession::create([
            'user_id' => $userId,
            'activity_id' => $activityId,
            'session_type' => $validated['session_type'],
            'started_at' => now(),
            'duration_minutes' => 0,
            'session_status' => 'running',
        ])->load(['activity.category', 'distractions']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Sesi dimulai.',
                'session' => $session,
            ], 201);
        }

        return back()->with('status', 'Sesi timer dimulai.');
    }

    public function pause(Request $request, int $sessionId): JsonResponse|RedirectResponse
    {
        $userId = (int) $request->user()->user_id;

        $session = ActivitySession::query()
            ->where('user_id', $userId)
            ->where('session_id', $sessionId)
            ->where('session_status', 'running')
            ->firstOrFail();

        $session->update(['session_status' => 'paused']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Sesi dijeda.',
                'session' => $session->fresh(['activity.category', 'distractions']),
            ]);
        }

        return back()->with('status', 'Sesi timer dijeda.');
    }

    public function resume(Request $request, int $sessionId): JsonResponse|RedirectResponse
    {
        $userId = (int) $request->user()->user_id;

        $session = ActivitySession::query()
            ->where('user_id', $userId)
            ->where('session_id', $sessionId)
            ->where('session_status', 'paused')
            ->firstOrFail();

        $session->update(['session_status' => 'running']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Sesi dilanjutkan.',
                'session' => $session->fresh(['activity.category', 'distractions']),
            ]);
        }

        return back()->with('status', 'Sesi timer dilanjutkan.');
    }

    public function finish(Request $request, int $sessionId): JsonResponse|RedirectResponse
    {
        $userId = (int) $request->user()->user_id;

        $session = ActivitySession::query()
            ->where('user_id', $userId)
            ->where('session_id', $sessionId)
            ->whereIn('session_status', ['running', 'paused'])
            ->firstOrFail();

        $validated = $request->validate([
            'duration_minutes' => ['nullable', 'integer', 'min:1', 'max:600'],
            'focus_rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $elapsedMinutes = $validated['duration_minutes']
            ?? max(1, (int) ceil($session->started_at->diffInSeconds(now()) / 60));

        $session->update([
            'ended_at' => now(),
            'duration_minutes' => (int) $elapsedMinutes,
            'focus_rating' => $validated['focus_rating'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'session_status' => 'completed',
        ]);

        $this->metricsService->syncDailyMetrics($userId, $session->started_at->toDateString());

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Sesi selesai dan metrik harian telah diperbarui.',
                'session' => $session->fresh(['activity.category', 'distractions']),
            ]);
        }

        return redirect()->route('timer.index')->with('status', 'Sesi selesai dan metrik harian telah diperbarui.');
    }

    public function logDistraction(Request $request, int $sessionId): JsonResponse|RedirectResponse
    {
        $userId = (int) $request->user()->user_id;

        $session = ActivitySession::query()
            ->where('user_id', $userId)
            ->where('session_id', $sessionId)
            ->whereIn('session_status', ['running', 'paused'])
            ->firstOrFail();

        $validated = $request->validate([
            'distraction_type' => ['required', 'in:social_media,notification,phone_call,environment,multitasking'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $distraction = DistractionLog::create([
            'user_id' => $userId,
            'session_id' => $session->session_id,
            'distraction_type' => $validated['distraction_type'],
            'description' => $validated['description'] ?? null,
            'occurred_at' => now(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Gangguan berhasil dicatat.',
                'distraction' => $distraction,
            ], 201);
        }

        return back()->with('status', 'Gangguan berhasil dicatat.');
    }

    public function deleteSession(Request $request, int $sessionId): RedirectResponse
    {
        $userId = (int) $request->user()->user_id;
        $session = ActivitySession::query()
            ->where('user_id', $userId)
            ->where('session_id', $sessionId)
            ->where('session_status', 'completed')
            ->firstOrFail();
        $date = $session->started_at->toDateString();

        DB::transaction(function () use ($session, $userId, $date) {
            $session->distractions()->delete();
            $session->delete();
            $this->metricsService->syncDailyMetrics($userId, $date);
        });

        return redirect()->route('timer.index', ['date' => $date])
            ->with('status', 'Riwayat sesi dan gangguan terkait berhasil dihapus. Metrik harian diperbarui.');
    }

    public function deleteDistraction(Request $request, int $distractionId): RedirectResponse
    {
        $distraction = DistractionLog::query()
            ->where('user_id', $request->user()->user_id)
            ->where('distraction_id', $distractionId)
            ->firstOrFail();
        $date = $distraction->occurred_at->toDateString();
        $distraction->delete();

        return redirect()->route('timer.index', ['date' => $date])
            ->with('status', 'Catatan gangguan berhasil dihapus. Focus Efficiency akan dihitung ulang.');
    }
}
