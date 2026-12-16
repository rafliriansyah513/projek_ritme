@extends('layouts.app')
@section('title', 'Ringkasan Sistem — RITME')
@section('content')
@php
    $doneRate = $totalActivities > 0 ? round(($completedActivities / $totalActivities) * 100, 1) : 0;
    $trendTotal = $daily->sum('focus') + $daily->sum('break');
    $ratingDisplay = $averageRating !== null ? number_format((float) $averageRating, 1) : '0.0';
    $dailyChartLabels = $daily->map(fn ($row) => \Carbon\Carbon::parse($row['date'])->format('d M'))->values();
@endphp
<div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div><p class="text-xs uppercase tracking-[.2em] text-[#06B6D4]">Admin Console · ritme_db</p><h1 class="text-2xl font-bold text-white">Ringkasan Sistem</h1><p class="text-sm text-slate-400">Monitoring agregat platform. Data kesejahteraan pribadi tidak ditampilkan.</p></div>
        <span class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1.5 text-xs font-semibold text-emerald-300">Sistem siap · terhubung</span>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-2xl border border-[#252A3D] bg-[#181B28] p-5"><p class="text-xs text-slate-400">Pengguna Terdaftar</p><p class="mt-2 text-3xl font-bold text-white">{{ number_format($usersTotal) }}</p><p class="mt-2 text-xs text-slate-400">Active {{ $userStatuses->get('active', 0) }} · Inactive {{ $userStatuses->get('inactive', 0) }} · Suspended {{ $userStatuses->get('suspended', 0) }}</p></article>
        <article class="rounded-2xl border border-[#252A3D] bg-[#181B28] p-5"><p class="text-xs text-slate-400">Aktivitas & Penyelesaian</p><p class="mt-2 text-3xl font-bold text-white">{{ number_format($totalActivities) }}</p><p class="mt-2 text-xs text-slate-400">{{ $doneRate }}% selesai · {{ number_format($completedActivities) }} tugas</p><p class="mt-2 text-xs leading-relaxed text-slate-500">Menghitung semua tugas yang dibuat dan persentase tugas yang sudah diselesaikan pengguna.</p></article>
        <article class="rounded-2xl border border-[#252A3D] bg-[#181B28] p-5"><p class="text-xs text-slate-400">Fokus & Penggunaan Digital</p><p class="mt-2 text-3xl font-bold text-white">{{ number_format($focusMinutes / 60, 1) }} jam fokus</p><p class="mt-2 text-xs text-slate-400">{{ number_format($focusMinutes) }} menit fokus · {{ number_format($digitalMinutes) }} menit layar tercatat</p></article>
        <article class="rounded-2xl border border-[#252A3D] bg-[#181B28] p-5"><p class="text-xs text-slate-400">Kualitas AI Advisor</p><p class="mt-2 text-3xl font-bold text-white">{{ number_format($recommendationTotal) }}</p><p class="mt-2 text-xs text-slate-400">Rekomendasi · rating {{ $ratingDisplay }} / 5</p></article>
    </div>

    <div class="grid gap-5 xl:grid-cols-2">
        <article class="rounded-2xl border border-[#252A3D] bg-[#181B28] p-5"><h2 class="font-semibold text-white">Distribusi Tugas per Kategori</h2><p class="mt-1 text-xs leading-relaxed text-slate-400">Menunjukkan jumlah tugas pada setiap kategori agar admin dapat melihat kategori yang paling banyak digunakan.</p>
            @if ($categoryLabels->sum('activities_count') > 0)
                <div class="mt-4 h-64"><canvas id="categoryChart"></canvas></div>
            @else
                <div class="mt-4 flex h-64 flex-col items-center justify-center rounded-xl border border-dashed border-[#252A3D] text-center"><span class="mb-3 flex h-11 w-11 items-center justify-center rounded-full bg-[#8B5CF6]/15 text-xl text-[#8B5CF6]">◌</span><p class="text-sm font-medium text-slate-300">Belum ada aktivitas pengguna yang tercatat</p><p class="mt-1 text-xs text-slate-500">Grafik akan terisi saat tugas mulai dibuat. Setiap bagian menunjukkan proporsi tugas dalam satu kategori.</p></div>
            @endif
        </article>
        <article class="rounded-2xl border border-[#252A3D] bg-[#181B28] p-5"><h2 class="font-semibold text-white">Tren Fokus & Istirahat · 7 Hari</h2><p class="mt-1 text-xs leading-relaxed text-slate-400">Membandingkan durasi fokus dan istirahat harian selama tujuh hari terakhir; sumbu waktu ditampilkan dalam menit.</p>
            @if ($trendTotal > 0)
                <div class="mt-4 h-64"><canvas id="dailyChart"></canvas></div>
            @else
                <div class="mt-4 flex h-64 flex-col items-center justify-center rounded-xl border border-dashed border-[#252A3D] text-center"><span class="mb-3 flex h-11 w-11 items-center justify-center rounded-full bg-[#06B6D4]/15 text-xl text-[#06B6D4]">◷</span><p class="text-sm font-medium text-slate-300">Belum ada sesi fokus atau istirahat</p><p class="mt-1 text-xs text-slate-500">Data tren akan muncul setelah sesi fokus atau istirahat selesai dicatat.</p></div>
            @endif
        </article>
    </div>

    <div class="grid gap-5 xl:grid-cols-3">
        <article class="rounded-2xl border border-[#252A3D] bg-[#181B28] p-5"><h2 class="font-semibold text-white">Status Master & Operasional</h2><div class="mt-4 space-y-3"><div class="flex justify-between text-sm"><span class="text-slate-400">Kategori aktif</span><strong>{{ $activeCategories }}</strong></div><div class="flex justify-between text-sm"><span class="text-slate-400">Notifikasi terkirim</span><strong>{{ number_format($sentNotifications) }}</strong></div><div class="flex justify-between text-sm"><span class="text-slate-400">Penyimpanan database</span><strong class="text-emerald-400">Terhubung</strong></div><div class="flex justify-between text-sm"><span class="text-slate-400">Audit logging</span><strong class="text-emerald-400">Aktif</strong></div></div></article>
        <article class="overflow-hidden rounded-2xl border border-[#252A3D] bg-[#181B28] xl:col-span-2"><div class="flex items-center justify-between border-b border-[#252A3D] p-5"><h2 class="font-semibold text-white">5 Log Audit Admin Terbaru</h2><a href="{{ route('admin.audit-logs') }}" class="text-xs font-semibold text-[#06B6D4] hover:underline">Lihat Semua Log →</a></div><div class="overflow-x-auto"><table class="w-full min-w-[560px] text-left text-sm"><thead class="text-xs text-slate-400"><tr><th class="p-4">Waktu</th><th class="p-4">Aktor</th><th class="p-4">Aksi</th><th class="p-4">Entitas</th></tr></thead><tbody>@forelse ($logs as $log)<tr class="border-t border-[#252A3D]"><td class="p-4 text-xs">{{ $log->created_at?->format('d M Y H:i') }}</td><td class="p-4">{{ $log->actor?->full_name ?? '—' }}</td><td class="p-4">{{ $log->action }}</td><td class="p-4">{{ $log->entity_name }}</td></tr>@empty<tr><td colspan="4" class="p-5 text-center text-sm text-slate-500">Belum ada log audit.</td></tr>@endforelse</tbody></table></div></article>
    </div>
</div>
@endsection
@push('scripts')
@if ($categoryLabels->sum('activities_count') > 0 || $trendTotal > 0)
<script>
const chartColor = getComputedStyle(document.documentElement).getPropertyValue('--ritme-muted').trim() || '#94A3B8';
@if ($categoryLabels->sum('activities_count') > 0)
new Chart(document.getElementById('categoryChart'), {type:'doughnut',data:{labels:@json($categoryLabels->pluck('category_name')),datasets:[{data:@json($categoryLabels->pluck('activities_count')),backgroundColor:@json($categoryLabels->pluck('color_code'))}]},options:{maintainAspectRatio:false,plugins:{legend:{position:'bottom',labels:{color:chartColor,padding:18}}}}});
@endif
@if ($trendTotal > 0)
new Chart(document.getElementById('dailyChart'), {type:'bar',data:{labels:@json($dailyChartLabels),datasets:[{label:'Fokus (menit)',data:@json($daily->pluck('focus')),backgroundColor:'#8B5CF6',borderRadius:6},{label:'Istirahat (menit)',data:@json($daily->pluck('break')),backgroundColor:'#06B6D4',borderRadius:6}]},options:{maintainAspectRatio:false,scales:{x:{ticks:{color:chartColor},grid:{display:false}},y:{beginAtZero:true,ticks:{color:chartColor},grid:{color:'rgba(148,163,184,.12)'}}},plugins:{legend:{labels:{color:chartColor}}}}});
@endif
</script>
@endif
@endpush
