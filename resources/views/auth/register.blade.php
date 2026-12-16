@extends('layouts.guest')

@section('title', 'Daftar — RITME')

@section('content')
<div class="bg-[#181B28] border border-[#252A3D] rounded-2xl p-6 sm:p-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 mb-6 border-b border-[#252A3D]">
        <div class="flex items-center gap-3">
            <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-[#8B5CF6] to-[#06B6D4] flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12h3l2.5-6 4 12 3-8 2 4H21" />
                </svg>
            </div>
            <div>
                <h1 class="font-display text-xl font-bold text-white">Buat Akun &amp; Onboarding RITME</h1>
                <p class="text-xs text-slate-400">Profil &amp; preferensi fokus Anda akan otomatis disiapkan.</p>
                <p class="mt-1 text-xs text-[#06B6D4]">Akun yang didaftarkan memiliki role User secara otomatis.</p>
            </div>
        </div>
        <a href="{{ route('login') }}" class="text-xs font-medium text-[#06B6D4] hover:text-cyan-300 transition">
            &larr; Sudah punya akun? Masuk
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-xl bg-rose-500/10 border border-rose-500/30 px-4 py-3 text-sm text-rose-300">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.store') }}" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @csrf

        <!-- Kolom Kiri: Akun -->
        <div class="space-y-4 bg-[#0F111A] border border-[#252A3D] rounded-xl p-5">
            <h2 class="text-sm font-semibold text-white flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-[#8B5CF6]"></span>
                Informasi Akun
            </h2>

            <div>
                <label for="full_name" class="block text-xs font-medium text-slate-300 mb-1.5">Nama Lengkap</label>
                <input id="full_name" type="text" name="full_name" value="{{ old('full_name') }}" required maxlength="100"
                    placeholder="Contoh: Nadia Kusuma"
                    class="w-full rounded-xl bg-[#181B28] border border-[#252A3D] px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-[#8B5CF6]">
            </div>

            <div>
                <label for="email" class="block text-xs font-medium text-slate-300 mb-1.5">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="150"
                    placeholder="nadia@example.com"
                    class="w-full rounded-xl bg-[#181B28] border border-[#252A3D] px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-[#8B5CF6]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-medium text-slate-300 mb-1.5">Kata Sandi</label>
                    <input id="password" type="password" name="password" required minlength="8"
                        placeholder="Min. 8 karakter"
                        class="w-full rounded-xl bg-[#181B28] border border-[#252A3D] px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-[#8B5CF6]">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-medium text-slate-300 mb-1.5">Konfirmasi Sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8"
                        placeholder="Ulangi sandi"
                        class="w-full rounded-xl bg-[#181B28] border border-[#252A3D] px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-[#8B5CF6]">
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Onboarding Profil & Preferensi -->
        <div class="space-y-4 bg-[#0F111A] border border-[#252A3D] rounded-xl p-5">
            <h2 class="text-sm font-semibold text-white flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-[#06B6D4]"></span>
                Profil &amp; Ritme Awal
            </h2>

            <div>
                <label for="occupation" class="block text-xs font-medium text-slate-300 mb-1.5">Peran / Pekerjaan</label>
                <select id="occupation" name="occupation" required
                    class="w-full rounded-xl bg-[#181B28] border border-[#252A3D] px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-[#06B6D4]">
                    @foreach ($occupations as $occupation)
                        <option value="{{ $occupation->slug }}" @selected(old('occupation', 'other') === $occupation->slug)>{{ $occupation->label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="primary_goal" class="block text-xs font-medium text-slate-300 mb-1.5">Tujuan Utama (Opsional)</label>
                <input id="primary_goal" type="text" name="primary_goal" value="{{ old('primary_goal') }}" maxlength="150"
                    placeholder="Contoh: Mengurangi screen time malam &amp; menjaga fokus"
                    class="w-full rounded-xl bg-[#181B28] border border-[#252A3D] px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-[#06B6D4]">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="productive_start" class="block text-xs font-medium text-slate-300 mb-1.5">Jam Produktif Mulai</label>
                    <input id="productive_start" type="time" name="productive_start" value="{{ old('productive_start', '09:00') }}"
                        class="w-full rounded-xl bg-[#181B28] border border-[#252A3D] px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-[#06B6D4]">
                </div>
                <div>
                    <label for="productive_end" class="block text-xs font-medium text-slate-300 mb-1.5">Jam Produktif Selesai</label>
                    <input id="productive_end" type="time" name="productive_end" value="{{ old('productive_end', '17:00') }}"
                        class="w-full rounded-xl bg-[#181B28] border border-[#252A3D] px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-[#06B6D4]">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="preferred_focus_duration" class="block text-xs font-medium text-slate-300 mb-1.5">Durasi Fokus (menit)</label>
                    <input id="preferred_focus_duration" type="number" name="preferred_focus_duration" min="10" max="120"
                        value="{{ old('preferred_focus_duration', 25) }}"
                        class="w-full rounded-xl bg-[#181B28] border border-[#252A3D] px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-[#06B6D4]">
                </div>
                <div>
                    <label for="preferred_break_duration" class="block text-xs font-medium text-slate-300 mb-1.5">Durasi Istirahat (menit)</label>
                    <input id="preferred_break_duration" type="number" name="preferred_break_duration" min="3" max="60"
                        value="{{ old('preferred_break_duration', 5) }}"
                        class="w-full rounded-xl bg-[#181B28] border border-[#252A3D] px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-[#06B6D4]">
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 flex justify-end">
            <button type="submit"
                class="w-full sm:w-auto rounded-xl bg-gradient-to-r from-[#8B5CF6] to-[#06B6D4] px-8 py-3 text-sm font-semibold text-white shadow-lg shadow-[#8B5CF6]/20 hover:opacity-95 transition cursor-pointer">
                Daftar &amp; Mulai RITME
            </button>
        </div>
    </form>
</div>
@endsection
