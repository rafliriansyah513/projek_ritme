@extends('layouts.app')

@section('title', 'Daily Planner — RITME')

@section('content')
@php
    $priorityStyles = [
        'urgent' => 'bg-rose-500/15 text-rose-300 border-rose-500/30',
        'high' => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
        'medium' => 'bg-[#8B5CF6]/15 text-purple-300 border-[#8B5CF6]/30',
        'low' => 'bg-slate-500/15 text-slate-300 border-slate-500/30',
    ];

    $statusStyles = [
        'pending' => ['label' => 'Pending', 'class' => 'bg-slate-500/15 text-slate-300 border-slate-500/30'],
        'in_progress' => ['label' => 'Sedang Berjalan', 'class' => 'bg-[#06B6D4]/15 text-[#06B6D4] border-[#06B6D4]/30'],
        'completed' => ['label' => 'Selesai', 'class' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30'],
        'cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-rose-500/15 text-rose-300 border-rose-500/30'],
    ];

    $totalCount = $activities->count();
    $todoCount = $activities->whereIn('status', ['pending', 'in_progress'])->count();
    $doneCount = $activities->where('status', 'completed')->count();
@endphp

<div
    class="space-y-6"
    x-data="{
        editOpen: false,
        editAction: '',
        editForm: {
            title: '',
            description: '',
            category_id: '',
            priority: 'medium',
            complexity: 'medium',
            estimated_duration: 30,
            scheduled_start: '',
            scheduled_end: '',
            deadline: '',
            status: 'pending'
        },
        openEdit(item) {
            this.editAction = '{{ url('/planner') }}/' + item.activity_id;
            this.editForm = {
                title: item.title || '',
                description: item.description || '',
                category_id: String(item.category_id || ''),
                priority: item.priority || 'medium',
                complexity: item.complexity || 'medium',
                estimated_duration: item.estimated_duration || 30,
                scheduled_start: item.scheduled_start || '',
                scheduled_end: item.scheduled_end || '',
                deadline: item.deadline || '',
                status: item.status || 'pending'
            };
            this.editOpen = true;
        }
    }"
>
    <!-- Header & Filters -->
    <section class="bg-[#181B28] border border-[#252A3D] rounded-2xl p-6 space-y-5">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <h1 class="font-display text-2xl font-bold text-white">Daily Planner</h1>
                <p class="text-sm text-slate-400 mt-1">Rencanakan aktivitas harian, atur prioritas, dan pantau bentrok jadwal.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <div class="rounded-xl bg-[#0F111A] border border-[#252A3D] px-4 py-2 text-xs">
                    <span class="text-slate-400">Ditampilkan:</span>
                    <span class="font-bold text-white ml-1">{{ $totalCount }}</span>
                </div>
                <div class="rounded-xl bg-[#0F111A] border border-[#252A3D] px-4 py-2 text-xs">
                    <span class="text-slate-400">To Do:</span>
                    <span class="font-bold text-[#8B5CF6] ml-1">{{ $todoCount }}</span>
                </div>
                <div class="rounded-xl bg-[#0F111A] border border-[#252A3D] px-4 py-2 text-xs">
                    <span class="text-slate-400">Selesai:</span>
                    <span class="font-bold text-emerald-300 ml-1">{{ $doneCount }}</span>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <form method="GET" action="{{ route('planner.index') }}" class="pt-4 border-t border-[#252A3D] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            <div>
                <label class="block text-[11px] font-medium text-slate-400 mb-1">Filter Tanggal</label>
                <input
                    type="date"
                    name="date"
                    value="{{ $selectedDate }}"
                    class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#8B5CF6]"
                >
            </div>

            <div>
                <label class="block text-[11px] font-medium text-slate-400 mb-1">Kategori</label>
                <select name="category_id" class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#8B5CF6]">
                    <option value="">Semua Kategori</option>
                    @foreach ($allCategories as $cat)
                        <option value="{{ $cat->category_id }}" @selected($selectedCategoryId === (int) $cat->category_id)>
                            {{ $cat->category_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-medium text-slate-400 mb-1">Status</label>
                <select name="status" class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#8B5CF6]">
                    <option value="">Semua Status</option>
                    <option value="pending" @selected($selectedStatus === 'pending')>Pending</option>
                    <option value="in_progress" @selected($selectedStatus === 'in_progress')>Sedang Berjalan</option>
                    <option value="completed" @selected($selectedStatus === 'completed')>Selesai</option>
                    <option value="cancelled" @selected($selectedStatus === 'cancelled')>Dibatalkan</option>
                </select>
            </div>

            <div class="flex items-center gap-2 lg:col-span-2">
                <button type="submit" class="rounded-xl bg-[#8B5CF6] hover:bg-purple-500 px-4 py-2 text-xs font-semibold text-white transition cursor-pointer">
                    Terapkan Filter
                </button>
                <a href="{{ route('planner.index', ['date' => $today]) }}" class="rounded-xl bg-[#0F111A] border border-[#252A3D] hover:border-[#06B6D4]/50 px-3.5 py-2 text-xs font-medium text-[#06B6D4] transition">
                    Hari Ini
                </a>
                <a href="{{ route('planner.index') }}" class="rounded-xl bg-[#0F111A] border border-[#252A3D] hover:border-slate-500 px-3.5 py-2 text-xs font-medium text-slate-300 transition">
                    Reset
                </a>
            </div>
        </form>
    </section>

    <!-- Main Planner Bento Grid -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <!-- Left: Create Activity Form -->
        <section class="xl:col-span-4 bg-[#181B28] border border-[#252A3D] rounded-2xl p-6">
            <h2 class="font-display text-base font-semibold text-white mb-1">Tambah Aktivitas Baru</h2>
            <p class="text-xs text-slate-400 mb-5">Otomatis menyinkronkan metrik produktivitas harian.</p>

            <form method="POST" action="{{ route('planner.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="filter_date" value="{{ $selectedDate }}">

                <div>
                    <label for="title" class="block text-xs font-medium text-slate-300 mb-1">Judul Aktivitas *</label>
                    <input
                        id="title"
                        type="text"
                        name="title"
                        value="{{ old('title') }}"
                        required
                        maxlength="150"
                        placeholder="Contoh: Menyusun BAB 3 Metode Penelitian"
                        class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-[#8B5CF6]"
                    >
                </div>

                <div>
                    <label for="category_id" class="block text-xs font-medium text-slate-300 mb-1">Kategori *</label>
                    <select id="category_id" name="category_id" required class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-[#8B5CF6]">
                        <option value="">Pilih Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->category_id }}" @selected((int) old('category_id') === (int) $cat->category_id)>
                                {{ $cat->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="priority" class="block text-xs font-medium text-slate-300 mb-1">Prioritas *</label>
                        <select id="priority" name="priority" required class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-3 py-2.5 text-xs text-white focus:outline-none focus:border-[#8B5CF6]">
                            <option value="low" @selected(old('priority') === 'low')>Low</option>
                            <option value="medium" @selected(old('priority', 'medium') === 'medium')>Medium</option>
                            <option value="high" @selected(old('priority') === 'high')>High</option>
                            <option value="urgent" @selected(old('priority') === 'urgent')>Urgent</option>
                        </select>
                    </div>
                    <div>
                        <label for="complexity" class="block text-xs font-medium text-slate-300 mb-1">Kompleksitas *</label>
                        <select id="complexity" name="complexity" required class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-3 py-2.5 text-xs text-white focus:outline-none focus:border-[#8B5CF6]">
                            <option value="low" @selected(old('complexity') === 'low')>Low</option>
                            <option value="medium" @selected(old('complexity', 'medium') === 'medium')>Medium</option>
                            <option value="high" @selected(old('complexity') === 'high')>High</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="estimated_duration" class="block text-xs font-medium text-slate-300 mb-1">Estimasi Durasi (menit) *</label>
                    <input
                        id="estimated_duration"
                        type="number"
                        name="estimated_duration"
                        min="1"
                        max="1440"
                        value="{{ old('estimated_duration', 45) }}"
                        required
                        class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-[#8B5CF6]"
                    >
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="scheduled_start" class="block text-xs font-medium text-slate-300 mb-1">Jadwal Mulai</label>
                        <input
                            id="scheduled_start"
                            type="datetime-local"
                            name="scheduled_start"
                            value="{{ old('scheduled_start', ($selectedDate ?? $today) . 'T09:00') }}"
                            class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#06B6D4]"
                        >
                    </div>
                    <div>
                        <label for="scheduled_end" class="block text-xs font-medium text-slate-300 mb-1">Jadwal Selesai</label>
                        <input
                            id="scheduled_end"
                            type="datetime-local"
                            name="scheduled_end"
                            value="{{ old('scheduled_end', ($selectedDate ?? $today) . 'T10:00') }}"
                            class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#06B6D4]"
                        >
                    </div>
                </div>

                <div>
                    <label for="deadline" class="block text-xs font-medium text-slate-300 mb-1">Deadline (Opsional)</label>
                    <input
                        id="deadline"
                        type="datetime-local"
                        name="deadline"
                        value="{{ old('deadline') }}"
                        class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#06B6D4]"
                    >
                </div>

                <div>
                    <label for="description" class="block text-xs font-medium text-slate-300 mb-1">Deskripsi (Opsional)</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        placeholder="Catatan detail atau target output..."
                        class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-[#8B5CF6]"
                    >{{ old('description') }}</textarea>
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-gradient-to-r from-[#8B5CF6] to-[#06B6D4] px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-[#8B5CF6]/20 hover:opacity-95 transition cursor-pointer"
                >
                    Simpan ke Planner
                </button>
            </form>
        </section>

        <!-- Right: Activities List -->
        <section class="xl:col-span-8 bg-[#181B28] border border-[#252A3D] rounded-2xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-base font-semibold text-white">Daftar Aktivitas</h2>
                <span class="text-xs text-slate-400">
                    {{ $selectedDate ? \Carbon\Carbon::parse($selectedDate)->translatedFormat('d M Y') : 'Semua Tanggal' }}
                </span>
            </div>

            <div class="space-y-3">
                @forelse ($activities as $activity)
                    @php
                        $catColor = $activity->category?->color_code ?: '#64748B';
                        $pBadge = $priorityStyles[$activity->priority] ?? $priorityStyles['medium'];
                        $sBadge = $statusStyles[$activity->status] ?? $statusStyles['pending'];
                        $isOverlapping = in_array($activity->activity_id, $overlappingIds, true);
                        $editPayload = [
                            'activity_id' => $activity->activity_id,
                            'title' => $activity->title,
                            'description' => $activity->description,
                            'category_id' => $activity->category_id,
                            'priority' => $activity->priority,
                            'complexity' => $activity->complexity,
                            'estimated_duration' => $activity->estimated_duration,
                            'scheduled_start' => $activity->scheduled_start?->format('Y-m-d\TH:i'),
                            'scheduled_end' => $activity->scheduled_end?->format('Y-m-d\TH:i'),
                            'deadline' => $activity->deadline?->format('Y-m-d\TH:i'),
                            'status' => $activity->status,
                        ];
                    @endphp

                    <div class="rounded-xl bg-[#0F111A] border {{ $isOverlapping ? 'border-amber-500/50' : 'border-[#252A3D]' }} p-4 space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                            <div class="space-y-1.5 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($activity->category)
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border"
                                            style="background-color: {{ $catColor }}20; color: {{ $catColor }}; border-color: {{ $catColor }}40;"
                                        >
                                            {{ $activity->category->category_name }}
                                        </span>
                                    @endif

                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium border {{ $pBadge }}">
                                        Priority: {{ ucfirst($activity->priority) }}
                                    </span>

                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium border {{ $sBadge['class'] }}">
                                        {{ $sBadge['label'] }}
                                    </span>

                                    @if ($isOverlapping)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-500/15 text-amber-300 border border-amber-500/40">
                                            Bentrok Jadwal
                                        </span>
                                    @endif
                                </div>

                                <h3 class="text-base font-semibold {{ $activity->status === 'completed' ? 'text-slate-400 line-through' : 'text-white' }}">
                                    {{ $activity->title }}
                                </h3>

                                @if ($activity->description)
                                    <p class="text-xs text-slate-400 leading-relaxed">{{ $activity->description }}</p>
                                @endif
                            </div>

                            <div class="flex sm:flex-col items-end gap-1.5 shrink-0">
                                <span class="text-xs font-semibold text-white bg-[#181B28] border border-[#252A3D] px-2.5 py-1 rounded-lg">
                                    {{ $activity->estimated_duration }} mnt
                                </span>
                                <span class="text-[11px] text-slate-500">
                                    Kompleksitas: {{ ucfirst($activity->complexity) }}
                                </span>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-[#252A3D]/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="text-[11px] text-slate-400 space-x-3">
                                @if ($activity->scheduled_start)
                                    <span>
                                        Jadwal: <strong class="text-slate-200">{{ $activity->scheduled_start->format('d M Y, H:i') }}</strong>
                                        @if ($activity->scheduled_end)
                                            &ndash; <strong class="text-slate-200">{{ $activity->scheduled_end->format('H:i') }}</strong>
                                        @endif
                                    </span>
                                @else
                                    <span>Tanpa jadwal jam</span>
                                @endif

                                @if ($activity->deadline)
                                    <span class="text-amber-300/90">Deadline: {{ $activity->deadline->format('d M Y, H:i') }}</span>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center gap-1.5">
                                @if ($activity->status === 'pending')
                                    <form method="POST" action="{{ route('planner.status', $activity->activity_id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="in_progress">
                                        <button type="submit" class="rounded-lg bg-[#06B6D4]/15 hover:bg-[#06B6D4]/25 border border-[#06B6D4]/30 px-2.5 py-1 text-[11px] font-semibold text-[#06B6D4] cursor-pointer">
                                            Kerjakan
                                        </button>
                                    </form>
                                @endif

                                @if (in_array($activity->status, ['pending', 'in_progress'], true))
                                    <form method="POST" action="{{ route('planner.status', $activity->activity_id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit" class="rounded-lg bg-emerald-500/15 hover:bg-emerald-500/25 border border-emerald-500/30 px-2.5 py-1 text-[11px] font-semibold text-emerald-300 cursor-pointer">
                                            Selesai
                                        </button>
                                    </form>

                                    <a href="{{ route('timer.index', ['activity_id' => $activity->activity_id]) }}" class="rounded-lg bg-[#8B5CF6]/15 hover:bg-[#8B5CF6]/25 border border-[#8B5CF6]/40 px-2.5 py-1 text-[11px] font-semibold text-purple-200">
                                        Mulai Fokus
                                    </a>
                                @endif

                                <button
                                    type="button"
                                    @click='openEdit(@json($editPayload))'
                                    class="rounded-lg bg-[#181B28] hover:border-[#06B6D4]/50 border border-[#252A3D] px-2.5 py-1 text-[11px] font-medium text-slate-300 cursor-pointer"
                                >
                                    Edit
                                </button>

                                <form method="POST" action="{{ route('planner.destroy', $activity->activity_id) }}" onsubmit="return confirm('Hapus aktivitas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg bg-[#181B28] hover:border-rose-500/50 border border-[#252A3D] px-2.5 py-1 text-[11px] font-medium text-rose-300 cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-xl bg-[#0F111A] border border-dashed border-[#252A3D] p-10 text-center">
                        <p class="text-sm font-medium text-slate-300">Belum ada aktivitas sesuai filter saat ini.</p>
                        <p class="text-xs text-slate-500 mt-1">Gunakan formulir di sebelah kiri untuk menambahkan aktivitas baru.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    <!-- Edit Activity Modal -->
    <div
        x-show="editOpen"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm p-4"
        style="display: none;"
    >
        <div @click.outside="editOpen = false" class="w-full max-w-xl rounded-2xl bg-[#181B28] border border-[#252A3D] p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between pb-3 border-b border-[#252A3D]">
                <h3 class="font-display text-lg font-bold text-white">Edit Aktivitas</h3>
                <button type="button" @click="editOpen = false" class="text-slate-400 hover:text-white cursor-pointer">&times;</button>
            </div>

            <form method="POST" :action="editAction" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1">Judul Aktivitas *</label>
                    <input type="text" name="title" x-model="editForm.title" required maxlength="150"
                        class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-3.5 py-2.5 text-sm text-white">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Kategori *</label>
                        <select name="category_id" x-model="editForm.category_id" required
                            class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-3 py-2.5 text-xs text-white">
                            @foreach ($allCategories as $cat)
                                <option value="{{ $cat->category_id }}">{{ $cat->category_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Status *</label>
                        <select name="status" x-model="editForm.status" required
                            class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-3 py-2.5 text-xs text-white">
                            <option value="pending">Pending</option>
                            <option value="in_progress">Sedang Berjalan</option>
                            <option value="completed">Selesai</option>
                            <option value="cancelled">Dibatalkan</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Prioritas</label>
                        <select name="priority" x-model="editForm.priority" required class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-3 py-2 text-xs text-white">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Kompleksitas</label>
                        <select name="complexity" x-model="editForm.complexity" required class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-3 py-2 text-xs text-white">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Durasi (mnt)</label>
                        <input type="number" name="estimated_duration" x-model="editForm.estimated_duration" min="1" max="1440" required
                            class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-3 py-2 text-xs text-white">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Jadwal Mulai</label>
                        <input type="datetime-local" name="scheduled_start" x-model="editForm.scheduled_start"
                            class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-3 py-2 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Jadwal Selesai</label>
                        <input type="datetime-local" name="scheduled_end" x-model="editForm.scheduled_end"
                            class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-3 py-2 text-xs text-white">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1">Deadline</label>
                    <input type="datetime-local" name="deadline" x-model="editForm.deadline"
                        class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-3 py-2 text-xs text-white">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1">Deskripsi</label>
                    <textarea name="description" x-model="editForm.description" rows="3"
                        class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-3.5 py-2 text-sm text-white"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="editOpen = false" class="rounded-xl bg-[#0F111A] border border-[#252A3D] px-4 py-2 text-xs text-slate-300 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="rounded-xl bg-gradient-to-r from-[#8B5CF6] to-[#06B6D4] px-5 py-2 text-xs font-semibold text-white cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
