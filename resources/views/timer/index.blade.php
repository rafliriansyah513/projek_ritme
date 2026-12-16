@extends('layouts.app')

@section('title', 'Focus Timer & Distraction Log — RITME')

@section('content')
@php
    $distractionLabels = [
        'social_media' => 'Media Sosial',
        'notification' => 'Notifikasi',
        'phone_call' => 'Telepon / Chat',
        'environment' => 'Lingkungan',
        'multitasking' => 'Multitasking',
    ];

    $activeSessionData = $activeSession ? [
        'session_id' => $activeSession->session_id,
        'session_type' => $activeSession->session_type,
        'activity_id' => $activeSession->activity_id,
        'activity_title' => $activeSession->activity?->title,
        'session_status' => $activeSession->session_status,
        'started_at_iso' => $activeSession->started_at?->toIso8601String(),
        'elapsed_server_seconds' => $activeSession->started_at ? max(0, (int) $activeSession->started_at->diffInSeconds(now())) : 0,
        'distractions' => $activeSession->distractions->map(fn ($d) => [
            'distraction_id' => $d->distraction_id,
            'distraction_type' => $d->distraction_type,
            'description' => $d->description,
            'occurred_at' => $d->occurred_at?->format('H:i:s'),
        ])->values(),
    ] : null;
@endphp

<div
    class="space-y-6"
    x-data="ritmeTimer({
        defaultFocusMinutes: {{ $defaultFocusMinutes }},
        defaultBreakMinutes: {{ $defaultBreakMinutes }},
        initialActivityId: @js($selectedActivityId ? (string) $selectedActivityId : ''),
        activeSession: @js($activeSessionData),
        csrfToken: @js(csrf_token()),
        routes: {
            start: @js(route('timer.start')),
            base: @js(url('/timer'))
        }
    })"
    x-init="init()"
>
    <!-- Header Bento -->
    <section class="bg-[#181B28] border border-[#252A3D] rounded-2xl p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-white">Focus Timer &amp; Distraction Log</h1>
            <p class="text-sm text-slate-400 mt-1">
                Durasi bawaan dari preferensi Anda: <span class="text-[#8B5CF6] font-semibold">{{ $defaultFocusMinutes }} mnt Fokus</span> &bull;
                <span class="text-[#06B6D4] font-semibold">{{ $defaultBreakMinutes }} mnt Istirahat</span>.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            @if ($latestSessionDate && $selectedDate !== $latestSessionDate)
                <a href="{{ route('timer.index', ['date' => $latestSessionDate]) }}"
                   class="rounded-xl bg-[#0F111A] border border-[#252A3D] hover:border-[#06B6D4]/50 px-3.5 py-2 text-xs font-medium text-[#06B6D4] transition">
                    Riwayat Terbaru ({{ \Carbon\Carbon::parse($latestSessionDate)->format('d M') }})
                </a>
            @endif
            @if ($selectedDate !== $today)
                <a href="{{ route('timer.index') }}"
                   class="rounded-xl bg-[#0F111A] border border-[#252A3D] hover:border-[#8B5CF6]/50 px-3.5 py-2 text-xs font-medium text-slate-200 transition">
                    Hari Ini
                </a>
            @endif
            <form method="GET" action="{{ route('timer.index') }}">
                <input type="date" name="date" value="{{ $selectedDate }}" onchange="this.form.submit()"
                    class="rounded-xl bg-[#0F111A] border border-[#252A3D] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#8B5CF6]">
            </form>
        </div>
    </section>

    <!-- Error / Status Alert for AJAX Actions -->
    <div x-show="errorMsg !== ''" x-transition class="rounded-xl bg-rose-500/10 border border-rose-500/30 px-4 py-3 text-sm text-rose-300" style="display: none;" x-text="errorMsg"></div>
    <div x-show="infoMsg !== ''" x-transition class="rounded-xl bg-[#06B6D4]/10 border border-[#06B6D4]/30 px-4 py-3 text-sm text-[#06B6D4]" style="display: none;" x-text="infoMsg"></div>

    <!-- Main 2-Column Bento Grid -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <!-- LEFT: Interactive Timer & Quick Distraction Logger -->
        <div class="xl:col-span-7 space-y-6">
            <!-- Timer Card -->
            <section class="bg-[#181B28] border border-[#252A3D] rounded-2xl p-6 sm:p-8 space-y-6">
                <!-- Mode & Activity Selector -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-2">Mode Sesi</label>
                        <div class="grid grid-cols-2 gap-2 rounded-xl bg-[#0F111A] border border-[#252A3D] p-1">
                            <button
                                type="button"
                                :disabled="sessionId !== null"
                                @click="switchMode('focus')"
                                :class="mode === 'focus' ? 'bg-[#8B5CF6] text-white shadow' : 'text-slate-400 hover:text-white'"
                                class="rounded-lg py-2 text-xs font-semibold transition disabled:opacity-60 cursor-pointer"
                            >
                                Focus ({{ $defaultFocusMinutes }}m)
                            </button>
                            <button
                                type="button"
                                :disabled="sessionId !== null"
                                @click="switchMode('break')"
                                :class="mode === 'break' ? 'bg-[#06B6D4] text-slate-950 shadow' : 'text-slate-400 hover:text-white'"
                                class="rounded-lg py-2 text-xs font-semibold transition disabled:opacity-60 cursor-pointer"
                            >
                                Break ({{ $defaultBreakMinutes }}m)
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="timer_activity" class="block text-xs font-medium text-slate-400 mb-2">Tautkan ke Aktivitas (Opsional)</label>
                        <select
                            id="timer_activity"
                            x-model="selectedActivityId"
                            :disabled="sessionId !== null"
                            class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-[#8B5CF6] disabled:opacity-60"
                        >
                            <option value="">Tanpa aktivitas spesifik</option>
                            @foreach ($activities as $act)
                                <option value="{{ $act->activity_id }}">
                                    [{{ ucfirst($act->priority) }}] {{ $act->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Countdown Clock Display -->
                <div class="rounded-2xl bg-[#0F111A] border border-[#252A3D] p-8 text-center space-y-4">
                    <div class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold border"
                         :class="status === 'running'
                            ? 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30'
                            : (status === 'paused'
                                ? 'bg-amber-500/15 text-amber-300 border-amber-500/30'
                                : 'bg-slate-500/15 text-slate-300 border-slate-500/30')">
                        <span class="h-2 w-2 rounded-full"
                              :class="status === 'running' ? 'bg-emerald-400 animate-ping' : (status === 'paused' ? 'bg-amber-400' : 'bg-slate-400')"></span>
                        <span x-text="status === 'running' ? (mode === 'focus' ? 'Fokus Berjalan' : 'Istirahat Berjalan') : (status === 'paused' ? 'Sesi Dijeda' : 'Siap Dimulai')"></span>
                    </div>

                    <div class="font-display text-6xl sm:text-7xl font-bold tracking-tight text-white tabular-nums" x-text="formattedRemaining"></div>

                    <div class="max-w-md mx-auto space-y-2">
                        <div class="w-full h-2 rounded-full bg-[#181B28] border border-[#252A3D] overflow-hidden">
                            <div
                                class="h-full rounded-full transition-all duration-300"
                                :class="mode === 'focus' ? 'bg-gradient-to-r from-[#8B5CF6] to-[#06B6D4]' : 'bg-[#06B6D4]'"
                                :style="'width: ' + progressPercent + '%'"
                            ></div>
                        </div>
                        <p class="text-xs text-slate-400">
                            Waktu berjalan: <span class="font-semibold text-white" x-text="formattedElapsed"></span>
                            <template x-if="activeActivityTitle">
                                <span> &bull; Tugas: <strong class="text-[#06B6D4]" x-text="activeActivityTitle"></strong></span>
                            </template>
                        </p>
                    </div>

                    <!-- Timer Controls -->
                    <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                        <template x-if="sessionId === null">
                            <button
                                type="button"
                                @click="startSession()"
                                :disabled="loading"
                                class="rounded-xl bg-gradient-to-r from-[#8B5CF6] to-[#06B6D4] px-8 py-3 text-sm font-semibold text-white shadow-lg shadow-[#8B5CF6]/20 hover:opacity-95 transition disabled:opacity-50 cursor-pointer"
                            >
                                Mulai Sesi
                            </button>
                        </template>

                        <template x-if="sessionId !== null && status === 'running'">
                            <button
                                type="button"
                                @click="pauseSession()"
                                :disabled="loading"
                                class="rounded-xl bg-amber-500/15 hover:bg-amber-500/25 border border-amber-500/40 px-6 py-3 text-sm font-semibold text-amber-300 transition cursor-pointer"
                            >
                                Jeda (Pause)
                            </button>
                        </template>

                        <template x-if="sessionId !== null && status === 'paused'">
                            <button
                                type="button"
                                @click="resumeSession()"
                                :disabled="loading"
                                class="rounded-xl bg-[#06B6D4]/15 hover:bg-[#06B6D4]/25 border border-[#06B6D4]/40 px-6 py-3 text-sm font-semibold text-[#06B6D4] transition cursor-pointer"
                            >
                                Lanjutkan (Resume)
                            </button>
                        </template>

                        <template x-if="sessionId !== null">
                            <button
                                type="button"
                                @click="openFinishModal()"
                                :disabled="loading"
                                class="rounded-xl bg-emerald-500/15 hover:bg-emerald-500/25 border border-emerald-500/40 px-6 py-3 text-sm font-semibold text-emerald-300 transition cursor-pointer"
                            >
                                Selesai &amp; Simpan
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Finish Session Panel -->
                <div x-show="finishOpen" x-transition class="rounded-2xl bg-[#0F111A] border border-[#8B5CF6]/40 p-5 space-y-4" style="display: none;">
                    <div class="flex items-center justify-between">
                        <h3 class="font-display text-sm font-semibold text-white">Selesaikan &amp; Evaluasi Sesi</h3>
                        <button type="button" @click="finishOpen = false" class="text-xs text-slate-400 hover:text-white cursor-pointer">Tutup</button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-300 mb-1">Durasi Tercatat (menit)</label>
                            <input type="number" min="1" max="600" x-model.number="finishForm.duration_minutes"
                                class="w-full rounded-xl bg-[#181B28] border border-[#252A3D] px-3.5 py-2 text-sm text-white">
                        </div>

                        <div x-show="mode === 'focus'">
                            <label class="block text-xs font-medium text-slate-300 mb-1">Rating Fokus (1&ndash;5)</label>
                            <div class="flex items-center gap-2 pt-0.5">
                                <template x-for="n in [1,2,3,4,5]" :key="n">
                                    <button
                                        type="button"
                                        @click="finishForm.focus_rating = n"
                                        :class="finishForm.focus_rating >= n ? 'bg-[#8B5CF6] text-white border-[#8B5CF6]' : 'bg-[#181B28] text-slate-400 border-[#252A3D]'"
                                        class="w-9 h-9 rounded-xl border text-xs font-bold transition cursor-pointer"
                                        x-text="n"
                                    ></button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Catatan Sesi (Opsional)</label>
                        <textarea rows="2" x-model="finishForm.notes" placeholder="Apa yang berhasil diselesaikan pada sesi ini?"
                            class="w-full rounded-xl bg-[#181B28] border border-[#252A3D] px-3.5 py-2 text-sm text-white placeholder-slate-500"></textarea>
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" @click="finishOpen = false" class="rounded-xl bg-[#181B28] border border-[#252A3D] px-4 py-2 text-xs text-slate-300 cursor-pointer">
                            Kembali
                        </button>
                        <button type="button" @click="finishSession()" :disabled="loading"
                            class="rounded-xl bg-gradient-to-r from-[#8B5CF6] to-[#06B6D4] px-5 py-2 text-xs font-semibold text-white cursor-pointer">
                            Simpan Sesi &amp; Sync Metrik
                        </button>
                    </div>
                </div>
            </section>

            <!-- Quick Distraction Logger -->
            <section class="bg-[#181B28] border border-[#252A3D] rounded-2xl p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="font-display text-base font-semibold text-white">Catat Gangguan (Quick Distraction Logger)</h2>
                        <p class="text-xs text-slate-400">Catat gangguan saat sesi berjalan agar pola distraksi Anda terukur.</p>
                    </div>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-rose-500/10 border border-rose-500/30 text-rose-300"
                          x-text="sessionDistractions.length + ' gangguan di sesi ini'"></span>
                </div>

                <template x-if="sessionId === null">
                    <div class="rounded-xl bg-[#0F111A] border border-dashed border-[#252A3D] p-5 text-center text-xs text-slate-400">
                        Mulai sesi Focus atau Break terlebih dahulu untuk mencatat gangguan secara langsung ke sesi aktif.
                    </div>
                </template>

                <template x-if="sessionId !== null">
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
                            @foreach ($distractionLabels as $typeKey => $typeLabel)
                                <button
                                    type="button"
                                    @click="distractionForm.distraction_type = '{{ $typeKey }}'"
                                    :class="distractionForm.distraction_type === '{{ $typeKey }}'
                                        ? 'bg-rose-500/20 border-rose-400 text-rose-200'
                                        : 'bg-[#0F111A] border-[#252A3D] text-slate-300 hover:border-slate-500'"
                                    class="rounded-xl border px-3 py-2 text-xs font-medium transition cursor-pointer"
                                >
                                    {{ $typeLabel }}
                                </button>
                            @endforeach
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3">
                            <input
                                type="text"
                                x-model="distractionForm.description"
                                placeholder="Keterangan singkat gangguan (opsional)..."
                                class="flex-1 rounded-xl bg-[#0F111A] border border-[#252A3D] px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-rose-400"
                            >
                            <button
                                type="button"
                                @click="logDistraction()"
                                :disabled="loading"
                                class="rounded-xl bg-rose-500/20 hover:bg-rose-500/30 border border-rose-500/40 px-5 py-2.5 text-xs font-semibold text-rose-200 transition cursor-pointer shrink-0"
                            >
                                Catat Gangguan
                            </button>
                        </div>

                        <div x-show="sessionDistractions.length > 0" class="space-y-2 pt-2 border-t border-[#252A3D]">
                            <p class="text-[11px] font-medium text-slate-400">Gangguan pada sesi aktif:</p>
                            <div class="space-y-1.5">
                                <template x-for="d in sessionDistractions" :key="d.distraction_id">
                                    <div class="rounded-lg bg-[#0F111A] border border-[#252A3D] px-3 py-2 flex items-center justify-between text-xs">
                                        <div>
                                            <span class="font-semibold text-rose-300" x-text="d.distraction_type"></span>
                                            <span class="text-slate-400 ml-2" x-text="d.description || '-'"></span>
                                        </div>
                                        <span class="text-[11px] text-slate-500" x-text="d.occurred_at"></span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </section>
        </div>

        <!-- RIGHT: Today's Sessions & Distraction History -->
        <div class="xl:col-span-5 space-y-6">
            <!-- Session History -->
            <section class="bg-[#181B28] border border-[#252A3D] rounded-2xl p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="font-display text-base font-semibold text-white">Riwayat Sesi</h2>
                        <p class="text-xs text-slate-400">{{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d M Y') }}</p>
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="px-2.5 py-1 rounded-lg bg-[#8B5CF6]/15 border border-[#8B5CF6]/30 text-purple-200 font-semibold">
                            {{ $sessions->where('session_type', 'focus')->where('session_status', 'completed')->sum('duration_minutes') }}m Fokus
                        </span>
                        <span class="px-2.5 py-1 rounded-lg bg-[#06B6D4]/15 border border-[#06B6D4]/30 text-[#06B6D4] font-semibold">
                            {{ $sessions->where('session_type', 'break')->where('session_status', 'completed')->sum('duration_minutes') }}m Break
                        </span>
                    </div>
                </div>

                <div class="space-y-2.5 max-h-[380px] overflow-y-auto pr-1">
                    @forelse ($sessions as $s)
                        <div class="rounded-xl bg-[#0F111A] border border-[#252A3D] p-3.5 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $s->session_type === 'focus' ? 'bg-[#8B5CF6]/15 text-purple-300 border border-[#8B5CF6]/30' : 'bg-[#06B6D4]/15 text-[#06B6D4] border border-[#06B6D4]/30' }}">
                                        {{ ucfirst($s->session_type) }}
                                    </span>
                                    <span class="text-xs font-medium text-slate-300">
                                        {{ $s->started_at?->format('H:i') }}
                                        @if ($s->ended_at)
                                            &ndash; {{ $s->ended_at->format('H:i') }}
                                        @endif
                                    </span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold text-white">{{ $s->duration_minutes }} mnt</span>
                                    @if ($s->session_status === 'completed')
                                        <form method="POST" action="{{ route('timer.sessions.delete', $s->session_id) }}" onsubmit="return confirm('Hapus sesi ini beserta catatan gangguannya? Metrik harian juga akan diperbarui.')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-rose-500/30 px-2 py-1 text-[10px] font-medium text-rose-300 hover:bg-rose-500/10">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                            @if ($s->activity)
                                <p class="text-xs font-semibold text-slate-200">{{ $s->activity->title }}</p>
                            @endif

                            @if ($s->notes)
                                <p class="text-[11px] text-slate-400">{{ $s->notes }}</p>
                            @endif

                            <div class="flex items-center justify-between text-[11px] text-slate-500">
                                <span>Status: <strong class="text-slate-300">{{ ucfirst($s->session_status) }}</strong></span>
                                <div class="flex items-center gap-3">
                                    @if ($s->focus_rating)
                                        <span class="text-[#8B5CF6] font-semibold">Rating: {{ $s->focus_rating }}/5</span>
                                    @endif
                                    <span>{{ $s->distractions->count() }} gangguan</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-xl bg-[#0F111A] border border-dashed border-[#252A3D] p-6 text-center text-xs text-slate-500">
                            Belum ada sesi pada tanggal ini.
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- Distraction History -->
            <section class="bg-[#181B28] border border-[#252A3D] rounded-2xl p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="font-display text-base font-semibold text-white">Daftar Gangguan</h2>
                        <p class="text-xs text-slate-400">{{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d M Y') }}</p>
                    </div>
                    <span class="text-xs font-semibold text-rose-300 bg-rose-500/10 border border-rose-500/30 px-2.5 py-1 rounded-lg">
                        {{ $distractions->count() }} total
                    </span>
                </div>

                <div class="space-y-2.5 max-h-[300px] overflow-y-auto pr-1">
                    @forelse ($distractions as $d)
                        <div class="rounded-xl bg-[#0F111A] border border-[#252A3D] p-3.5 space-y-1">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="font-semibold text-rose-300">
                                    {{ $distractionLabels[$d->distraction_type] ?? ucfirst($d->distraction_type) }}
                                </span>
                                <div class="flex items-center gap-2">
                                    <span class="text-[11px] text-slate-500">{{ $d->occurred_at?->format('H:i') }}</span>
                                    <form method="POST" action="{{ route('timer.distractions.delete', $d->distraction_id) }}" onsubmit="return confirm('Hapus catatan gangguan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-rose-500/30 px-2 py-1 text-[10px] font-medium text-rose-300 hover:bg-rose-500/10">Hapus</button>
                                    </form>
                                </div>
                            </div>
                            @if ($d->description)
                                <p class="text-xs text-slate-300">{{ $d->description }}</p>
                            @endif
                            @if ($d->session?->activity)
                                <p class="text-[11px] text-slate-500">Pada tugas: {{ $d->session->activity->title }}</p>
                            @endif
                        </div>
                    @empty
                        <div class="rounded-xl bg-[#0F111A] border border-dashed border-[#252A3D] p-6 text-center text-xs text-slate-500">
                            Tidak ada gangguan tercatat pada tanggal ini.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function ritmeTimer(config) {
    return {
        defaultFocusMinutes: config.defaultFocusMinutes,
        defaultBreakMinutes: config.defaultBreakMinutes,
        mode: config.activeSession ? config.activeSession.session_type : 'focus',
        selectedActivityId: config.activeSession && config.activeSession.activity_id
            ? String(config.activeSession.activity_id)
            : config.initialActivityId,
        activeActivityTitle: config.activeSession ? (config.activeSession.activity_title || '') : '',
        sessionId: config.activeSession ? config.activeSession.session_id : null,
        status: config.activeSession ? config.activeSession.session_status : 'idle',
        sessionDistractions: config.activeSession ? config.activeSession.distractions : [],
        elapsedSeconds: 0,
        intervalHandle: null,
        loading: false,
        errorMsg: '',
        infoMsg: '',
        finishOpen: false,
        finishForm: {
            duration_minutes: 1,
            focus_rating: 4,
            notes: ''
        },
        distractionForm: {
            distraction_type: 'notification',
            description: ''
        },

        init() {
            if (this.sessionId !== null) {
                const saved = this.loadLocalElapsed();
                if (saved !== null) {
                    this.elapsedSeconds = saved;
                } else if (config.activeSession && config.activeSession.elapsed_server_seconds) {
                    this.elapsedSeconds = config.activeSession.elapsed_server_seconds;
                }
                if (this.status === 'running') {
                    this.startTicking();
                }
            }
        },

        storageKey() {
            return 'ritme_timer_session_' + this.sessionId;
        },

        saveLocalElapsed() {
            if (this.sessionId === null) return;
            try {
                localStorage.setItem(this.storageKey(), JSON.stringify({
                    elapsedSeconds: this.elapsedSeconds,
                    updatedAt: Date.now(),
                    status: this.status
                }));
            } catch (e) {}
        },

        loadLocalElapsed() {
            if (this.sessionId === null) return null;
            try {
                const raw = localStorage.getItem(this.storageKey());
                if (!raw) return null;
                const parsed = JSON.parse(raw);
                let elapsed = Number(parsed.elapsedSeconds || 0);
                if (this.status === 'running' && parsed.status === 'running' && parsed.updatedAt) {
                    elapsed += Math.floor((Date.now() - parsed.updatedAt) / 1000);
                }
                return Math.max(0, elapsed);
            } catch (e) {
                return null;
            }
        },

        clearLocalElapsed() {
            if (this.sessionId === null) return;
            try {
                localStorage.removeItem(this.storageKey());
            } catch (e) {}
        },

        targetSeconds() {
            const mins = this.mode === 'focus' ? this.defaultFocusMinutes : this.defaultBreakMinutes;
            return Math.max(60, mins * 60);
        },

        get remainingSeconds() {
            return Math.max(0, this.targetSeconds() - this.elapsedSeconds);
        },

        get progressPercent() {
            return Math.min(100, Math.round((this.elapsedSeconds / this.targetSeconds()) * 100));
        },

        formatClock(totalSecs) {
            const m = Math.floor(totalSecs / 60);
            const s = totalSecs % 60;
            return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
        },

        get formattedRemaining() {
            return this.formatClock(this.remainingSeconds);
        },

        get formattedElapsed() {
            return this.formatClock(this.elapsedSeconds);
        },

        switchMode(newMode) {
            if (this.sessionId !== null) return;
            this.mode = newMode;
            this.elapsedSeconds = 0;
        },

        startTicking() {
            this.stopTicking();
            this.intervalHandle = setInterval(() => {
                if (this.status === 'running') {
                    this.elapsedSeconds += 1;
                    this.saveLocalElapsed();
                }
            }, 1000);
        },

        stopTicking() {
            if (this.intervalHandle !== null) {
                clearInterval(this.intervalHandle);
                this.intervalHandle = null;
            }
        },

        async requestJson(url, payload = {}) {
            this.errorMsg = '';
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': config.csrfToken
                },
                body: JSON.stringify(payload)
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok) {
                throw new Error(data.message || 'Terjadi kesalahan saat memproses sesi.');
            }
            return data;
        },

        async startSession() {
            this.loading = true;
            try {
                const data = await this.requestJson(config.routes.start, {
                    session_type: this.mode,
                    activity_id: this.selectedActivityId ? Number(this.selectedActivityId) : null
                });
                this.sessionId = data.session.session_id;
                this.status = 'running';
                this.elapsedSeconds = 0;
                this.sessionDistractions = [];
                this.activeActivityTitle = data.session.activity ? data.session.activity.title : '';
                this.saveLocalElapsed();
                this.startTicking();
                this.infoMsg = 'Sesi ' + this.mode + ' dimulai.';
            } catch (err) {
                this.errorMsg = err.message;
            } finally {
                this.loading = false;
            }
        },

        async pauseSession() {
            if (!this.sessionId) return;
            this.loading = true;
            try {
                await this.requestJson(config.routes.base + '/' + this.sessionId + '/pause');
                this.status = 'paused';
                this.stopTicking();
                this.saveLocalElapsed();
                this.infoMsg = 'Sesi dijeda.';
            } catch (err) {
                this.errorMsg = err.message;
            } finally {
                this.loading = false;
            }
        },

        async resumeSession() {
            if (!this.sessionId) return;
            this.loading = true;
            try {
                await this.requestJson(config.routes.base + '/' + this.sessionId + '/resume');
                this.status = 'running';
                this.saveLocalElapsed();
                this.startTicking();
                this.infoMsg = 'Sesi dilanjutkan.';
            } catch (err) {
                this.errorMsg = err.message;
            } finally {
                this.loading = false;
            }
        },

        openFinishModal() {
            this.finishForm.duration_minutes = Math.max(1, Math.round(this.elapsedSeconds / 60) || 1);
            this.finishOpen = true;
        },

        async finishSession() {
            if (!this.sessionId) return;
            this.loading = true;
            try {
                await this.requestJson(config.routes.base + '/' + this.sessionId + '/finish', {
                    duration_minutes: Math.max(1, Number(this.finishForm.duration_minutes || 1)),
                    focus_rating: this.mode === 'focus' ? Number(this.finishForm.focus_rating || 4) : null,
                    notes: this.finishForm.notes || null
                });
                this.stopTicking();
                this.clearLocalElapsed();
                window.location.href = config.routes.base;
            } catch (err) {
                this.errorMsg = err.message;
                this.loading = false;
            }
        },

        async logDistraction() {
            if (!this.sessionId) return;
            this.loading = true;
            try {
                const data = await this.requestJson(config.routes.base + '/' + this.sessionId + '/distractions', {
                    distraction_type: this.distractionForm.distraction_type,
                    description: this.distractionForm.description || null
                });
                this.sessionDistractions.unshift({
                    distraction_id: data.distraction.distraction_id,
                    distraction_type: data.distraction.distraction_type,
                    description: data.distraction.description,
                    occurred_at: new Date().toLocaleTimeString('id-ID', { hour12: false })
                });
                this.distractionForm.description = '';
                this.infoMsg = 'Gangguan dicatat ke sesi aktif.';
            } catch (err) {
                this.errorMsg = err.message;
            } finally {
                this.loading = false;
            }
        }
    };
}
</script>
@endpush
