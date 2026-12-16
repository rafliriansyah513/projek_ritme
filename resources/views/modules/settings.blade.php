@extends('layouts.app')

@section('title', 'Pengaturan Akun — RITME')

@section('content')
<div class="max-w-3xl space-y-5">
    <div>
        <p class="text-xs uppercase tracking-widest text-[#06B6D4]">Akun</p>
        <h1 class="text-2xl font-bold">Pengaturan Akun</h1>
        <p class="mt-1 text-sm text-slate-400">Kelola foto profil, informasi, dan preferensi Anda.</p>
    </div>

    @if (session('status'))
        <div role="status" class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div role="alert" class="rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">{{ $errors->first() }}</div>
    @endif

    <section class="rounded-2xl border border-[#252A3D] bg-[#181B28] p-5 sm:p-6" aria-labelledby="photo-heading">
        <h2 id="photo-heading" class="font-semibold">Foto profil</h2>
        <p class="mt-1 text-sm text-slate-400">Pilih foto dari perangkat atau ambil foto menggunakan kamera.</p>
        <div class="mt-4 flex flex-col gap-5 sm:flex-row sm:items-center">
            @php
                $avatarInitials = collect(explode(' ', trim(auth()->user()->full_name)))
                    ->filter()->take(2)->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))->implode('');
            @endphp
            <div class="h-24 w-24 shrink-0 overflow-hidden rounded-2xl border border-[#8B5CF6]/40 bg-[#8B5CF6]/20">
                @if (auth()->user()->avatar_path)
                    <img id="avatar-preview" src="{{ url('/storage/' . auth()->user()->avatar_path) }}" alt="Foto profil saat ini" class="h-full w-full object-cover">
                @else
                    <div id="avatar-fallback" class="flex h-full w-full items-center justify-center text-2xl font-bold text-[#8B5CF6]">{{ $avatarInitials }}</div>
                    <img id="avatar-preview" alt="Pratinjau foto profil" class="hidden h-full w-full object-cover">
                @endif
            </div>
            <div class="space-y-3">
                <form id="avatar-form" method="POST" action="{{ route('settings.avatar') }}" enctype="multipart/form-data" class="flex flex-wrap gap-2">
                    @csrf
                    <input id="avatar-upload" type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="sr-only" required>
                    <button type="button" onclick="document.getElementById('avatar-file-picker').click()" class="rounded-xl border border-[#252A3D] px-4 py-2.5 text-sm font-medium hover:border-[#8B5CF6]">{{ auth()->user()->avatar_path ? 'Ganti dari file' : 'Pilih dari file' }}</button>
                    <button id="open-camera" type="button" class="rounded-xl bg-[#8B5CF6] px-4 py-2.5 text-sm font-medium text-white hover:bg-violet-600">{{ auth()->user()->avatar_path ? 'Ganti dengan kamera' : 'Ambil foto' }}</button>
                    <input id="avatar-file-picker" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" aria-label="Pilih foto dari file">
                </form>
                <p id="avatar-file-name" class="text-xs text-slate-400">JPG, PNG, atau WEBP · Maksimal 5 MB</p>
                <div class="flex flex-wrap gap-2">
                    <button id="avatar-save" type="submit" form="avatar-form" disabled class="hidden rounded-xl bg-[#06B6D4] px-4 py-2 text-sm font-semibold text-white disabled:cursor-not-allowed disabled:opacity-50">Simpan foto</button>
                    @if (auth()->user()->avatar_path)
                        <form method="POST" action="{{ route('settings.avatar.delete') }}" onsubmit="return confirm('Hapus foto profil saat ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="rounded-xl border border-rose-500/40 px-4 py-2 text-sm font-medium text-rose-300 hover:bg-rose-500/10">Hapus foto</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <form method="POST" action="{{ route('settings.update') }}" class="grid gap-4 rounded-2xl border border-[#252A3D] bg-[#181B28] p-5 sm:p-6 md:grid-cols-2">
        @csrf @method('PUT')
        <label class="text-sm">Nama lengkap<input name="full_name" required value="{{ old('full_name', auth()->user()->full_name) }}" class="mt-1 w-full rounded-xl bg-[#0F111A] p-3"></label>
        <label class="text-sm">Pekerjaan<select name="occupation" class="mt-1 w-full rounded-xl bg-[#0F111A] p-3">@foreach($occupations as $occupation)<option value="{{ $occupation->slug }}" @selected(old('occupation', $profile->occupation) == $occupation->slug)>{{ $occupation->label }}{{ !$occupation->is_active ? ' (nonaktif)' : '' }}</option>@endforeach</select></label>
        <label class="text-sm md:col-span-2">Tujuan utama<input name="primary_goal" value="{{ old('primary_goal', $profile->primary_goal) }}" class="mt-1 w-full rounded-xl bg-[#0F111A] p-3"></label>
        <label class="text-sm">Jam produktif mulai<input type="time" name="productive_start" value="{{ old('productive_start', substr((string) $profile->productive_start, 0, 5)) }}" class="mt-1 w-full rounded-xl bg-[#0F111A] p-3"></label>
        <label class="text-sm">Jam produktif berakhir<input type="time" name="productive_end" value="{{ old('productive_end', substr((string) $profile->productive_end, 0, 5)) }}" class="mt-1 w-full rounded-xl bg-[#0F111A] p-3"></label>
        <label class="text-sm">Zona waktu<input name="timezone" required value="{{ old('timezone', $profile->timezone ?? 'Asia/Jakarta') }}" class="mt-1 w-full rounded-xl bg-[#0F111A] p-3"></label>
        <label class="text-sm">Durasi fokus (menit)<input type="number" min="1" max="180" name="preferred_focus_duration" required value="{{ old('preferred_focus_duration', $preference->preferred_focus_duration ?? 25) }}" class="mt-1 w-full rounded-xl bg-[#0F111A] p-3"></label>
        <label class="text-sm">Durasi jeda (menit)<input type="number" min="1" max="60" name="preferred_break_duration" required value="{{ old('preferred_break_duration', $preference->preferred_break_duration ?? 5) }}" class="mt-1 w-full rounded-xl bg-[#0F111A] p-3"></label>
        <label class="text-sm">Waktu pengingat<input type="time" name="reminder_time" value="{{ old('reminder_time', substr((string) $preference->reminder_time, 0, 5)) }}" class="mt-1 w-full rounded-xl bg-[#0F111A] p-3"></label>
        @foreach(['reminder_enabled' => 'Aktifkan pengingat', 'daily_checkin_enabled' => 'Pengingat check-in harian', 'weekly_report_enabled' => 'Laporan mingguan'] as $n => $label)<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="{{ $n }}" value="1" @checked(old($n, $preference->$n ?? false))>{{ $label }}</label>@endforeach
        <button class="rounded-xl bg-[#8B5CF6] px-5 py-3 font-semibold text-white md:col-span-2">Simpan pengaturan</button>
    </form>
</div>

<dialog id="camera-dialog" class="w-[min(92vw,34rem)] rounded-2xl border border-[#252A3D] bg-[#181B28] p-0 text-slate-100 backdrop:bg-black/70">
    <div class="space-y-4 p-5">
        <div class="flex items-center justify-between gap-3">
            <h2 class="text-lg font-semibold">Ambil foto profil</h2>
            <button id="close-camera" type="button" class="rounded-lg px-3 py-1 text-slate-400 hover:bg-white/10 hover:text-white" aria-label="Tutup kamera">Tutup</button>
        </div>
        <video id="camera-video" autoplay playsinline class="aspect-video w-full rounded-xl bg-black object-cover"></video>
        <p id="camera-error" class="hidden text-sm text-rose-300" role="alert"></p>
        <div class="flex justify-end">
            <button id="capture-photo" type="button" disabled class="rounded-xl bg-[#8B5CF6] px-5 py-2.5 font-semibold text-white disabled:opacity-50">Jepret foto</button>
        </div>
    </div>
</dialog>

<script>
    (() => {
        const upload = document.getElementById('avatar-upload');
        const save = document.getElementById('avatar-save');
        const name = document.getElementById('avatar-file-name');
        const preview = document.getElementById('avatar-preview');
        const fallback = document.getElementById('avatar-fallback');
        const dialog = document.getElementById('camera-dialog');
        const video = document.getElementById('camera-video');
        const capture = document.getElementById('capture-photo');
        const cameraError = document.getElementById('camera-error');
        let previewUrl;
        let cameraStream;

        const stopCamera = () => {
            cameraStream?.getTracks().forEach((track) => track.stop());
            cameraStream = null;
            video.srcObject = null;
            capture.disabled = true;
        };

        const usePhoto = (file) => {
            if (!file) return;
            const transfer = new DataTransfer();
            transfer.items.add(file);
            upload.files = transfer.files;
            if (previewUrl) URL.revokeObjectURL(previewUrl);
            previewUrl = URL.createObjectURL(file);
            preview.src = previewUrl;
            preview.classList.remove('hidden');
            fallback?.classList.add('hidden');
            name.textContent = file.name;
            save.classList.remove('hidden');
            save.disabled = false;
        };

        document.getElementById('avatar-file-picker').addEventListener('change', (event) => usePhoto(event.target.files[0]));
        document.getElementById('open-camera').addEventListener('click', async () => {
            cameraError.textContent = '';
            cameraError.classList.add('hidden');
            if (!navigator.mediaDevices?.getUserMedia) {
                cameraError.textContent = 'Kamera langsung tidak tersedia. Pastikan halaman dibuka melalui HTTPS atau localhost, lalu coba pilih file gambar.';
                cameraError.classList.remove('hidden');
                dialog.showModal();
                return;
            }

            dialog.showModal();
            try {
                cameraStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false });
                video.srcObject = cameraStream;
                await video.play();
                capture.disabled = false;
            } catch (error) {
                stopCamera();
                cameraError.textContent = error.name === 'NotAllowedError'
                    ? 'Izin kamera ditolak. Izinkan akses kamera di browser untuk mengambil foto.'
                    : 'Kamera tidak dapat dibuka. Periksa kamera atau izin browser, atau pilih file gambar.';
                cameraError.classList.remove('hidden');
            }
        });

        document.getElementById('close-camera').addEventListener('click', () => {
            stopCamera();
            dialog.close();
        });
        dialog.addEventListener('close', stopCamera);
        capture.addEventListener('click', () => {
            if (!video.videoWidth || !video.videoHeight) return;
            const canvas = document.createElement('canvas');
            const scale = Math.min(1, 1600 / Math.max(video.videoWidth, video.videoHeight));
            canvas.width = Math.round(video.videoWidth * scale);
            canvas.height = Math.round(video.videoHeight * scale);
            canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
            canvas.toBlob((blob) => {
                if (!blob) {
                    cameraError.textContent = 'Foto gagal diambil. Silakan coba lagi.';
                    cameraError.classList.remove('hidden');
                    return;
                }
                usePhoto(new File([blob], `foto-profil-${Date.now()}.jpg`, { type: 'image/jpeg' }));
                stopCamera();
                dialog.close();
            }, 'image/jpeg', 0.85);
        });
    })();
</script>
@endsection
