@extends('layouts.app')

@section('title', 'Dashboard — RITME')

@section('content')
@php
    $timezone = $user->profile?->timezone ?: config('app.timezone');
    try {
        $hour = now($timezone)->hour;
    } catch (\Throwable) {
        $hour = now()->hour;
    }
    $greeting = match (true) {
        $hour < 11 => 'Selamat Pagi',
        $hour < 15 => 'Selamat Siang',
        $hour < 19 => 'Selamat Sore',
        default => 'Selamat Malam',
    };

    $completionRate = (float) ($metric->task_completion_rate ?? 0);
    $totalActivities = (int) ($metric->total_activities ?? 0);
    $completedCount = (int) ($metric->completed_activities ?? 0);
    $focusMinutes = (int) ($metric->total_focus_minutes ?? 0);
    $breakMinutes = (int) ($metric->total_break_minutes ?? 0);
    $digitalMinutes = (int) ($metric->total_digital_minutes ?? 0);

    $scoreStatus = match (true) {
        $balanceScore === 0 => ['label' => 'Belum Ada Data', 'class' => 'text-slate-400 bg-slate-500/10 border-slate-500/30'],
        $balanceScore >= 75 => ['label' => 'Seimbang & Optimal', 'class' => 'text-emerald-300 bg-emerald-500/10 border-emerald-500/30'],
        $balanceScore >= 50 => ['label' => 'Cukup Terjaga', 'class' => 'text-[#06B6D4] bg-[#06B6D4]/10 border-[#06B6D4]/30'],
        default => ['label' => 'Perlu Pemulihan', 'class' => 'text-amber-300 bg-amber-500/10 border-amber-500/30'],
    };

    $priorityStyles = [
        'urgent' => 'bg-rose-500/15 text-rose-300 border-rose-500/30',
        'high' => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
        'medium' => 'bg-[#8B5CF6]/15 text-purple-300 border-[#8B5CF6]/30',
        'low' => 'bg-slate-500/15 text-slate-300 border-slate-500/30',
    ];

    $recTypeLabels = [
        'productivity' => 'Produktivitas',
        'wellbeing' => 'Kesejahteraan',
        'digital_habit' => 'Kebiasaan Digital',
        'rest' => 'Pemulihan',
    ];
@endphp

<div class="ritme-dashboard space-y-6">
    <!-- Header Bento Card -->
    <section class="dashboard-welcome relative overflow-hidden bg-[#181B28] border border-[#252A3D] rounded-[1.75rem] p-6 sm:p-8">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div>
                <div class="flex flex-wrap items-center gap-2.5 mb-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#8B5CF6]/15 border border-[#8B5CF6]/30 px-3 py-1 text-[11px] font-semibold text-[#8B5CF6]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#8B5CF6]"></span>
                        {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('l, d M Y') }}
                    </span>

                    @if ($isHistoricalFallback)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#06B6D4]/10 border border-[#06B6D4]/30 px-3 py-1 text-[11px] font-medium text-[#06B6D4]">
                            Ringkasan data historis terbaru (belum ada transaksi hari ini)
                        </span>
                    @endif
                </div>

                <h1 class="font-display text-2xl sm:text-3xl font-bold text-white tracking-tight">
                    {{ $greeting }}, {{ $user->full_name }}
                </h1>
                <p class="text-sm text-slate-300 mt-2 max-w-2xl leading-relaxed">
                    {{ $user->profile?->primary_goal ?: 'Jaga ritme fokus, jeda istirahat, dan keseimbangan digital Anda hari ini.' }}
                </p>
            </div>

            <!-- Date Switcher & Sync -->
            <div class="flex flex-wrap items-center gap-2.5">
                @if ($latestDataDate && $selectedDate !== $latestDataDate)
                    <a
                        href="{{ route('dashboard', ['date' => $latestDataDate]) }}"
                        class="rounded-xl bg-[#0F111A] border border-[#252A3D] hover:border-[#06B6D4]/50 px-3.5 py-2 text-xs font-medium text-[#06B6D4] transition"
                    >
                        Data Terbaru ({{ \Carbon\Carbon::parse($latestDataDate)->format('d M') }})
                    </a>
                @endif

                @if ($selectedDate !== $today)
                    <a
                        href="{{ route('dashboard', ['date' => $today]) }}"
                        class="rounded-xl bg-[#0F111A] border border-[#252A3D] hover:border-[#8B5CF6]/50 px-3.5 py-2 text-xs font-medium text-slate-200 transition"
                    >
                        Hari Ini
                    </a>
                @endif

                <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <input
                        type="date"
                        name="date"
                        value="{{ $selectedDate }}"
                        onchange="this.form.submit()"
                        class="rounded-xl bg-[#0F111A] border border-[#252A3D] px-3 py-2 text-xs text-slate-200 focus:outline-none focus:border-[#8B5CF6]"
                    >
                </form>

                <form method="POST" action="{{ route('dashboard.sync-metrics') }}">
                    @csrf
                    <input type="hidden" name="date" value="{{ $selectedDate }}">
                    <button
                        type="submit"
                        class="rounded-xl bg-[#8B5CF6]/15 hover:bg-[#8B5CF6]/25 border border-[#8B5CF6]/40 px-3.5 py-2 text-xs font-semibold text-purple-200 transition cursor-pointer"
                    >
                        Sync Metrik
                    </button>
                </form>
            </div>
        </div>

        <!-- Today's Progress Bar -->
        <div class="mt-6 pt-5 border-t border-[#252A3D]/80">
            <div class="flex items-center justify-between text-xs mb-2">
                <span class="font-medium text-slate-300">
                    Progres Aktivitas ({{ $completedCount }} dari {{ $totalActivities }} tugas selesai)
                </span>
                <span class="font-semibold text-[#06B6D4]">{{ number_format($completionRate, 1) }}%</span>
            </div>
            <div class="w-full h-2.5 rounded-full bg-[#0F111A] border border-[#252A3D] overflow-hidden">
                <div
                    class="h-full rounded-full bg-linear-to-r from-[#8B5CF6] to-[#06B6D4] transition-all duration-500"
                    data-progress="{{ min(100, max(0, $completionRate)) }}%"
                    x-init="$el.style.width = $el.dataset.progress"
                ></div>
            </div>
        </div>
    </section>

    <!-- Main 3-Column Bento Grid -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">

        <!-- COLUMN 1 (LEFT): Balance Score + Spent Time Breakdown -->
        <div class="dashboard-summary xl:col-span-3 space-y-6">
            <!-- Kiri Atas: Digital Balance & Productivity Score -->
            <div class="balance-score-card bg-[#181B28] border border-[#252A3D] rounded-2xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-display text-sm font-semibold text-slate-200">Digital Balance Score</h2>
                    <span class="text-[11px] px-2.5 py-0.5 rounded-full border {{ $scoreStatus['class'] }}">
                        {{ $scoreStatus['label'] }}
                    </span>
                </div>

                <div class="flex items-end gap-2 my-3">
                    <span class="font-display text-5xl font-bold text-white leading-none">{{ $balanceScore }}</span>
                    <span class="text-sm text-slate-400 mb-1">/ 100</span>
                </div>

                <p class="text-xs text-slate-400 leading-relaxed mb-5">
                    Indeks keseimbangan gabungan dari rasio fokus, jeda pemulihan, penyelesaian tugas, serta check-in mood &amp; stres.
                </p>

                <details class="mb-5 rounded-xl border border-[#252A3D] bg-[#0F111A]/50 px-3 py-2 text-xs text-slate-300">
                    <summary class="cursor-pointer font-medium text-[#06B6D4]">Petunjuk membaca skor</summary>
                    <div class="mt-2 space-y-2 leading-relaxed text-slate-400">
                        <p>Skor makin tinggi berarti rutinitas digital dan pemulihan hari ini makin seimbang. Nilainya dihitung dari penyelesaian tugas (30%), porsi waktu fokus (30%), jeda (10%), serta check-in mood dan stres (30%).</p>
                        <p>Untuk meningkatkannya, selesaikan tugas yang direncanakan, ambil jeda di antara sesi fokus, dan isi check-in mood serta stres.</p>
                    </div>
                </details>

                <div class="mb-5 h-2.5 overflow-hidden rounded-full bg-[#0F111A] border border-white/5" role="progressbar" aria-label="Skor keseimbangan digital" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $balanceScore }}">
                    <div class="h-full rounded-full bg-linear-to-r from-violet-600 via-purple-500 to-cyan-400 shadow-[0_0_18px_rgba(139,92,246,.45)] transition-all duration-700" data-progress="{{ min(100, max(0, $balanceScore)) }}%" x-init="$el.style.width = $el.dataset.progress"></div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-4 border-t border-[#252A3D]">
                    <div class="rounded-xl bg-[#0F111A] border border-[#252A3D] p-3">
                        <p class="text-[11px] text-slate-400">Mood Rata-rata</p>
                        <p class="text-lg font-bold text-[#06B6D4] mt-0.5">
                            {{ $metric->average_mood_score !== null ? number_format($metric->average_mood_score, 1) . ' / 5' : '—' }}
                        </p>
                    </div>
                    <div class="rounded-xl bg-[#0F111A] border border-[#252A3D] p-3">
                        <p class="text-[11px] text-slate-400">Stres Rata-rata</p>
                        <p class="text-lg font-bold text-amber-300 mt-0.5">
                            {{ $metric->average_stress_level !== null ? number_format($metric->average_stress_level, 1) . ' / 5' : '—' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Kiri Bawah: Spent Time Breakdown -->
            <div class="bg-[#181B28] border border-[#252A3D] rounded-2xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-display text-sm font-semibold text-slate-200">Spent Time Breakdown</h2>
                    <span class="text-[11px] text-slate-400">Menit &amp; Sesi</span>
                </div>

                <div class="space-y-3">
                    <div class="rounded-xl bg-[#0F111A] border border-[#252A3D] p-3.5 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#8B5CF6]"></span>
                            <div>
                                <p class="text-xs font-medium text-slate-200">Total Fokus</p>
                                <p class="text-[11px] text-slate-500">Sesi fokus selesai</p>
                            </div>
                        </div>
                        <span class="text-sm font-bold text-white">{{ $focusMinutes }} mnt</span>
                    </div>

                    <div class="rounded-xl bg-[#0F111A] border border-[#252A3D] p-3.5 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#06B6D4]"></span>
                            <div>
                                <p class="text-xs font-medium text-slate-200">Total Istirahat</p>
                                <p class="text-[11px] text-slate-500">Jeda pemulihan</p>
                            </div>
                        </div>
                        <span class="text-sm font-bold text-white">{{ $breakMinutes }} mnt</span>
                    </div>

                    <div class="rounded-xl bg-[#0F111A] border border-[#252A3D] p-3.5 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                            <div>
                                <p class="text-xs font-medium text-slate-200">Penggunaan Digital</p>
                                <p class="text-[11px] text-slate-500">Catatan layar harian</p>
                            </div>
                        </div>
                        <span class="text-sm font-bold text-white">{{ $digitalMinutes }} mnt</span>
                    </div>

                    <div class="rounded-xl bg-[#0F111A] border border-[#252A3D] p-3.5 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="h-2.5 w-2.5 rounded-full bg-rose-400"></span>
                            <div>
                                <p class="text-xs font-medium text-slate-200">Distraksi Tercatat</p>
                                <p class="text-[11px] text-slate-500">Gangguan saat sesi</p>
                            </div>
                        </div>
                        <span class="text-sm font-bold text-rose-300">{{ $distractionCount }} kali</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- COLUMN 2 (CENTER): Priority Task Board -->
        <div class="xl:col-span-5 bg-[#181B28] border border-[#252A3D] rounded-2xl p-6" x-data="{ tab: 'todo' }">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="font-display text-base font-semibold text-white">Priority Task Board</h2>
                        <a href="{{ route('planner.index') }}" class="text-[11px] font-medium text-[#06B6D4] hover:text-cyan-300">
                            Kelola &rarr;
                        </a>
                    </div>
                    <p class="text-xs text-slate-400">Ubah status langsung atau mulai sesi fokus</p>
                </div>

                <!-- Alpine Tabs -->
                <div class="inline-flex rounded-xl bg-[#0F111A] border border-[#252A3D] p-1">
                    <button
                        type="button"
                        @click="tab = 'todo'"
                        :class="tab === 'todo' ? 'bg-[#8B5CF6] text-white shadow' : 'text-slate-400 hover:text-white'"
                        class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer"
                    >
                        To Do ({{ $todoActivities->count() }})
                    </button>
                    <button
                        type="button"
                        @click="tab = 'completed'"
                        :class="tab === 'completed' ? 'bg-[#06B6D4] text-slate-950 shadow' : 'text-slate-400 hover:text-white'"
                        class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer"
                    >
                        Completed ({{ $completedActivities->count() }})
                    </button>
                </div>
            </div>

            <!-- To Do List -->
            <div x-show="tab === 'todo'" class="space-y-3">
                @forelse ($todoActivities as $activity)
                    @php
                        $catColor = $activity->category?->color_code ?: '#64748B';
                        $priorityBadge = $priorityStyles[$activity->priority] ?? $priorityStyles['medium'];
                    @endphp
                    <div class="rounded-xl bg-[#0F111A] border border-[#252A3D] hover:border-[#8B5CF6]/40 p-4 transition">
                        <div class="flex items-start justify-between gap-3">
                            <div class="space-y-1.5 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($activity->category)
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border"
                                            data-category-color="{{ $catColor }}"
                                            :style="'background-color: ' + $el.dataset.categoryColor + '20; color: ' + $el.dataset.categoryColor + '; border-color: ' + $el.dataset.categoryColor + '40'"
                                        >
                                            {{ $activity->category->category_name }}
                                        </span>
                                    @endif

                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium border {{ $priorityBadge }}">
                                        {{ ucfirst($activity->priority) }}
                                    </span>

                                    @if ($activity->status === 'in_progress')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-[#06B6D4]/15 text-[#06B6D4] border border-[#06B6D4]/30">
                                            Sedang Berjalan
                                        </span>
                                    @endif
                                </div>

                                <h3 class="text-sm font-semibold text-white">{{ $activity->title }}</h3>

                                @if ($activity->description)
                                    <p class="text-xs text-slate-400 line-clamp-2">{{ $activity->description }}</p>
                                @endif
                            </div>

                            <span class="shrink-0 text-xs font-medium text-slate-400 bg-[#181B28] border border-[#252A3D] px-2.5 py-1 rounded-lg">
                                {{ $activity->estimated_duration }} mnt
                            </span>
                        </div>

                        <div class="mt-3 pt-3 border-t border-[#252A3D]/80 flex flex-wrap items-center justify-between gap-2">
                            <div class="text-[11px] text-slate-500">
                                @if ($activity->scheduled_start)
                                    Jadwal: {{ $activity->scheduled_start->format('H:i') }}
                                    @if ($activity->scheduled_end)
                                        &ndash; {{ $activity->scheduled_end->format('H:i') }}
                                    @endif
                                @else
                                    Belum dijadwalkan
                                @endif
                                @if ($activity->deadline)
                                    <span class="ml-2 text-amber-300/80">DL: {{ $activity->deadline->format('d M H:i') }}</span>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center gap-1.5">
                                @if ($activity->status === 'pending')
                                    <form method="POST" action="{{ route('planner.status', $activity->activity_id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="in_progress">
                                        <button type="submit" class="rounded-lg bg-[#06B6D4]/15 hover:bg-[#06B6D4]/25 border border-[#06B6D4]/30 px-2.5 py-1 text-[11px] font-semibold text-[#06B6D4] transition cursor-pointer">
                                            Kerjakan
                                        </button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('planner.status', $activity->activity_id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="rounded-lg bg-emerald-500/15 hover:bg-emerald-500/25 border border-emerald-500/30 px-2.5 py-1 text-[11px] font-semibold text-emerald-300 transition cursor-pointer">
                                        Selesai
                                    </button>
                                </form>

                                <a
                                    href="{{ route('timer.index', ['activity_id' => $activity->activity_id]) }}"
                                    class="rounded-lg bg-[#8B5CF6]/15 hover:bg-[#8B5CF6]/25 border border-[#8B5CF6]/40 px-2.5 py-1 text-[11px] font-semibold text-purple-200 transition"
                                >
                                    Mulai Fokus
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-xl bg-[#0F111A] border border-dashed border-[#252A3D] p-8 text-center">
                        <p class="text-sm font-medium text-slate-300">Tidak ada tugas tertunda pada tanggal ini.</p>
                        <p class="text-xs text-slate-500 mt-1 mb-4">Tambah tugas baru di Daily Planner untuk mulai merencanakan hari Anda.</p>
                        <a href="{{ route('planner.index') }}" class="inline-flex items-center rounded-xl bg-[#8B5CF6] px-4 py-2 text-xs font-semibold text-white">
                            Buka Daily Planner
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- Completed List -->
            <div x-show="tab === 'completed'" class="space-y-3" style="display: none;">
                @forelse ($completedActivities as $activity)
                    @php
                        $catColor = $activity->category?->color_code ?: '#64748B';
                    @endphp
                    <div class="rounded-xl bg-[#0F111A] border border-[#252A3D] p-4 opacity-90">
                        <div class="flex items-start justify-between gap-3">
                            <div class="space-y-1.5 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($activity->category)
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border"
                                            data-category-color="{{ $catColor }}"
                                            :style="'background-color: ' + $el.dataset.categoryColor + '20; color: ' + $el.dataset.categoryColor + '; border-color: ' + $el.dataset.categoryColor + '40'"
                                        >
                                            {{ $activity->category->category_name }}
                                        </span>
                                    @endif
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">
                                        Selesai
                                    </span>
                                </div>

                                <h3 class="text-sm font-semibold text-slate-200 line-through decoration-slate-500">
                                    {{ $activity->title }}
                                </h3>
                                @if ($activity->description)
                                    <p class="text-xs text-slate-500">{{ $activity->description }}</p>
                                @endif
                            </div>

                            <span class="shrink-0 text-xs font-medium text-emerald-300 bg-emerald-500/10 border border-emerald-500/20 px-2.5 py-1 rounded-lg">
                                {{ $activity->estimated_duration }} mnt
                            </span>
                        </div>

                        <div class="mt-3 pt-2.5 border-t border-[#252A3D]/80 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500">
                            <span>
                                {{ $activity->completed_at ? 'Selesai: ' . $activity->completed_at->format('d M Y, H:i') : 'Status: Completed' }}
                            </span>
                            <form method="POST" action="{{ route('planner.status', $activity->activity_id) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="pending">
                                <button type="submit" class="text-[11px] text-slate-400 hover:text-slate-200 underline cursor-pointer">
                                    Buka kembali
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="rounded-xl bg-[#0F111A] border border-dashed border-[#252A3D] p-8 text-center">
                        <p class="text-sm font-medium text-slate-300">Belum ada tugas yang selesai pada tanggal ini.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- COLUMN 3 (RIGHT): Focus Gauge + AI Advisor + 2 Charts -->
        <div class="xl:col-span-4 space-y-6">
            <!-- Kanan Atas 1: Focus Efficiency Donut Gauge -->
            <div class="bg-[#181B28] border border-[#252A3D] rounded-2xl p-6">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h2 class="font-display text-sm font-semibold text-white">Focus Efficiency</h2>
                        <p class="text-xs text-slate-400">Kualitas sesi fokus &amp; rasio distraksi</p>
                    </div>
                    <span class="text-xs font-semibold text-[#8B5CF6] bg-[#8B5CF6]/15 border border-[#8B5CF6]/30 px-2.5 py-1 rounded-lg">
                        Rating: {{ $avgFocusRating !== null ? $avgFocusRating . ' / 5' : '—' }}
                    </span>
                </div>

                <details class="mb-3 rounded-xl border border-[#252A3D] bg-[#0F111A]/50 px-3 py-2 text-xs text-slate-300">
                    <summary class="cursor-pointer font-medium text-[#8B5CF6]">Petunjuk meningkatkan efisiensi</summary>
                    <div class="mt-2 space-y-2 leading-relaxed text-slate-400">
                        <p>Nilai dipengaruhi rating sesi fokus, perbandingan menit fokus dengan waktu digital, dan jumlah distraksi yang dicatat. Rating sesi menyumbang hingga 65 poin, porsi fokus hingga 35 poin, lalu distraksi mengurangi skor.</p>
                        <p>Mulai sesi lewat Focus Timer, beri rating setelah sesi selesai, dan catat distraksi agar Anda bisa mengenali serta mengurangi pemicunya.</p>
                    </div>
                </details>

                <div class="relative h-44 flex items-center justify-center">
                    <canvas id="focusGaugeChart"></canvas>
                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none pt-4">
                        <span class="font-display text-3xl font-bold text-white">{{ $focusEfficiency }}%</span>
                        <span class="text-[11px] text-slate-400">Efisiensi Fokus</span>
                    </div>
                </div>
            </div>

            <!-- Kanan Atas 2: AI Wellbeing Advisor -->
            <div class="bg-[#181B28] border border-[#252A3D] rounded-2xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#06B6D4] animate-pulse"></span>
                        <h2 class="font-display text-sm font-semibold text-white">AI Wellbeing Advisor</h2>
                    </div>
                    <span class="text-[11px] text-slate-400">{{ $recommendations->count() }} aktif</span>
                </div>

                <div class="space-y-3">
                    @forelse ($recommendations as $rec)
                        @php $existingFeedback = $rec->feedbacks->first(); @endphp
                        <div class="rounded-xl bg-[#0F111A] border border-[#252A3D] p-4 space-y-2.5" x-data="{ showFeedback: false, rating: {{ $existingFeedback?->usefulness_rating ?? 5 }} }">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-[#8B5CF6]/15 text-purple-300 border border-[#8B5CF6]/30">
                                    {{ $recTypeLabels[$rec->recommendation_type] ?? ucfirst($rec->recommendation_type) }}
                                </span>
                                <span class="text-[11px] font-medium px-2 py-0.5 rounded-full {{ $rec->status === 'accepted' ? 'bg-[#06B6D4]/15 text-[#06B6D4] border border-[#06B6D4]/30' : 'bg-amber-500/15 text-amber-300 border border-amber-500/30' }}">
                                    {{ $rec->status === 'accepted' ? 'Diterima' : 'Menunggu' }}
                                </span>
                            </div>

                            <h3 class="text-sm font-semibold text-white">{{ $rec->recommendation_title }}</h3>
                            <p class="text-xs text-slate-300 leading-relaxed">{{ $rec->recommendation_content }}</p>

                            @if ($rec->recommendation_reason)
                                <p class="text-[11px] text-slate-400 bg-[#181B28] border border-[#252A3D] rounded-lg px-2.5 py-2">
                                    <span class="font-semibold text-[#06B6D4]">Alasan:</span> {{ $rec->recommendation_reason }}
                                </p>
                            @endif

                            @if ($existingFeedback)
                                <p class="text-[11px] text-emerald-300/90">
                                    Penilaian Anda: {{ $existingFeedback->usefulness_rating }}/5 &bull; {{ str_replace('_', ' ', $existingFeedback->implementation_status) }}
                                </p>
                            @endif

                            <div class="flex flex-wrap items-center gap-2 pt-1">
                                @if ($rec->status === 'pending')
                                    <form method="POST" action="{{ route('recommendations.status', $rec->recommendation_id) }}">
                                        @csrf
                                        <input type="hidden" name="status" value="accepted">
                                        <button type="submit" class="rounded-lg bg-[#06B6D4]/15 hover:bg-[#06B6D4]/25 border border-[#06B6D4]/40 px-3 py-1.5 text-xs font-semibold text-[#06B6D4] transition cursor-pointer">
                                            Terima
                                        </button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('recommendations.status', $rec->recommendation_id) }}">
                                    @csrf
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="rounded-lg bg-emerald-500/15 hover:bg-emerald-500/25 border border-emerald-500/40 px-3 py-1.5 text-xs font-semibold text-emerald-300 transition cursor-pointer">
                                        Selesai
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('recommendations.status', $rec->recommendation_id) }}">
                                    @csrf
                                    <input type="hidden" name="status" value="dismissed">
                                    <button type="submit" class="rounded-lg bg-[#181B28] hover:border-rose-500/40 border border-[#252A3D] px-3 py-1.5 text-xs font-medium text-slate-400 hover:text-rose-300 transition cursor-pointer">
                                        Abaikan
                                    </button>
                                </form>

                                <button
                                    type="button"
                                    @click="showFeedback = !showFeedback"
                                    class="ml-auto text-[11px] font-medium text-purple-300 hover:text-purple-200 cursor-pointer"
                                >
                                    {{ $existingFeedback ? 'Ubah Nilai' : 'Beri Nilai' }}
                                </button>
                            </div>

                            <!-- Brief Feedback Form -->
                            <form
                                x-show="showFeedback"
                                x-transition
                                method="POST"
                                action="{{ route('recommendations.feedback', $rec->recommendation_id) }}"
                                class="mt-3 pt-3 border-t border-[#252A3D] space-y-2.5"
                                style="display: none;"
                            >
                                @csrf
                                <div>
                                    <label class="block text-[11px] text-slate-400 mb-1">Penilaian Manfaat (1&ndash;5)</label>
                                    <div class="flex items-center gap-1.5">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <button
                                                type="button"
                                                @click="rating = {{ $i }}"
                                                :class="rating >= {{ $i }} ? 'bg-[#8B5CF6] text-white border-[#8B5CF6]' : 'bg-[#181B28] text-slate-400 border-[#252A3D]'"
                                                class="w-7 h-7 rounded-lg border text-xs font-bold transition cursor-pointer"
                                            >
                                                {{ $i }}
                                            </button>
                                        @endfor
                                        <input type="hidden" name="usefulness_rating" :value="rating">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[11px] text-slate-400 mb-1">Status Penerapan</label>
                                    <select name="implementation_status" class="w-full rounded-lg bg-[#181B28] border border-[#252A3D] px-2.5 py-1.5 text-xs text-white">
                                        <option value="not_started" @selected($existingFeedback?->implementation_status === 'not_started')>Belum dimulai</option>
                                        <option value="in_progress" @selected(($existingFeedback?->implementation_status ?? 'in_progress') === 'in_progress')>Sedang dijalankan</option>
                                        <option value="completed" @selected($existingFeedback?->implementation_status === 'completed')>Sudah diterapkan</option>
                                        <option value="skipped" @selected($existingFeedback?->implementation_status === 'skipped')>Dilewati</option>
                                    </select>
                                </div>

                                <div>
                                    <textarea
                                        name="feedback_notes"
                                        rows="2"
                                        placeholder="Catatan umpan balik (opsional)..."
                                        class="w-full rounded-lg bg-[#181B28] border border-[#252A3D] px-2.5 py-1.5 text-xs text-white placeholder-slate-500"
                                    >{{ $existingFeedback?->feedback_notes }}</textarea>
                                </div>

                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="showFeedback = false" class="px-2.5 py-1 text-[11px] text-slate-400 cursor-pointer">Batal</button>
                                    <button type="submit" class="rounded-lg bg-[#8B5CF6] px-3 py-1 text-[11px] font-semibold text-white cursor-pointer">Simpan Feedback</button>
                                </div>
                            </form>
                        </div>
                    @empty
                        <div class="rounded-xl bg-[#0F111A] border border-dashed border-[#252A3D] p-5 text-center text-xs text-slate-400">
                            Belum ada rekomendasi AI aktif saat ini.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Kanan Bawah 1: Focus Performance Bar Chart -->
            <div class="bg-[#181B28] border border-[#252A3D] rounded-2xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="font-display text-sm font-semibold text-white">Focus Performance</h2>
                        <p class="text-xs text-slate-400">Focus vs Break vs Distractions (7 hari)</p>
                    </div>
                </div>
                <div class="h-48">
                    <canvas id="focusPerformanceChart"></canvas>
                </div>
            </div>

            <!-- Kanan Bawah 2: Mind & Work Balance Line Chart -->
            <div class="bg-[#181B28] border border-[#252A3D] rounded-2xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="font-display text-sm font-semibold text-white">Mind &amp; Work Balance Trend</h2>
                        <p class="text-xs text-slate-400">Tren Mood vs Stress (skala 1&ndash;5)</p>
                    </div>
                </div>
                <div class="h-48">
                    <canvas id="mindBalanceChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<div id="dashboard-chart-data" class="hidden" data-chart="{{ json_encode($chartData) }}" data-focus-efficiency="{{ $focusEfficiency }}"></div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const chartPayload = document.getElementById('dashboard-chart-data');
    const chartData = JSON.parse(chartPayload.dataset.chart);
    const focusEfficiency = Number(chartPayload.dataset.focusEfficiency);

    const applyChartTheme = (theme = window.ritmeTheme()) => {
        const light = theme === 'light';
        const tick = light ? '#64748B' : '#94A3B8';
        const grid = light ? '#E2E8F0' : '#252A3D';
        Chart.defaults.color = tick;
        Object.values(Chart.instances).forEach(chart => {
            if (chart.config.type === 'doughnut') chart.data.datasets[0].backgroundColor = ['#7C3AED', grid];
            Object.values(chart.options.scales || {}).forEach(scale => {
                if (scale.ticks) scale.ticks.color = tick;
                if (scale.grid && scale.grid.display !== false) scale.grid.color = grid;
            });
            chart.update('none');
        });
    };
    applyChartTheme();
    window.addEventListener('ritme-theme-change', event => applyChartTheme(event.detail.theme));
    Chart.defaults.font.family = 'Inter, sans-serif';

    // 1. Focus Efficiency Donut Gauge
    const gaugeCtx = document.getElementById('focusGaugeChart');
    if (gaugeCtx) {
        new Chart(gaugeCtx, {
            type: 'doughnut',
            data: {
                labels: ['Efisiensi', 'Sisa'],
                datasets: [{
                    data: [focusEfficiency, Math.max(0, 100 - focusEfficiency)],
                    backgroundColor: ['#8B5CF6', '#252A3D'],
                    borderWidth: 0,
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                rotation: -110,
                circumference: 220,
                cutout: '78%',
                plugins: {
                    legend: { display: false },
                    tooltip: { enabled: false }
                }
            }
        });
    }

    // 2. Focus vs Break vs Distraction Bar Chart
    const focusCtx = document.getElementById('focusPerformanceChart');
    if (focusCtx) {
        new Chart(focusCtx, {
            type: 'bar',
            data: {
                labels: chartData.labels,
                datasets: [
                    {
                        label: 'Focus (mnt)',
                        data: chartData.focusMinutes,
                        backgroundColor: '#8B5CF6',
                        borderRadius: 6,
                        yAxisID: 'y',
                    },
                    {
                        label: 'Break (mnt)',
                        data: chartData.breakMinutes,
                        backgroundColor: '#06B6D4',
                        borderRadius: 6,
                        yAxisID: 'y',
                    },
                    {
                        label: 'Distractions',
                        data: chartData.distractions,
                        backgroundColor: '#F43F5E',
                        borderRadius: 6,
                        yAxisID: 'y1',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: {
                        labels: { boxWidth: 10, font: { size: 11 } }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 10 } }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#252A3D' },
                        ticks: { font: { size: 10 } }
                    },
                    y1: {
                        beginAtZero: true,
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        ticks: { stepSize: 1, font: { size: 10 } }
                    }
                }
            }
        });
    }

    // 3. Mood vs Stress Line Chart
    const mindCtx = document.getElementById('mindBalanceChart');
    if (mindCtx) {
        new Chart(mindCtx, {
            type: 'line',
            data: {
                labels: chartData.labels,
                datasets: [
                    {
                        label: 'Mood Score',
                        data: chartData.moodScores,
                        borderColor: '#06B6D4',
                        backgroundColor: 'rgba(6, 182, 212, 0.15)',
                        tension: 0.35,
                        spanGaps: true,
                        fill: true,
                        pointRadius: 4,
                        pointBackgroundColor: '#06B6D4',
                    },
                    {
                        label: 'Stress Level',
                        data: chartData.stressLevels,
                        borderColor: '#F59E0B',
                        backgroundColor: 'rgba(245, 158, 11, 0.1)',
                        tension: 0.35,
                        spanGaps: true,
                        fill: false,
                        pointRadius: 4,
                        pointBackgroundColor: '#F59E0B',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: {
                        labels: { boxWidth: 10, font: { size: 11 } }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 10 } }
                    },
                    y: {
                        min: 0,
                        max: 5,
                        ticks: { stepSize: 1, font: { size: 10 } },
                        grid: { color: '#252A3D' }
                    }
                }
            }
        });
    }
    applyChartTheme();
});
</script>
@endpush
