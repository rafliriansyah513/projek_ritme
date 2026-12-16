@extends('layouts.guest')

@section('title', 'Masuk — RITME')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
    <!-- Brand Bento Card -->
    <div class="lg:col-span-5 bg-[#181B28] border border-[#252A3D] rounded-2xl p-8 flex flex-col justify-between">
        <div>
            <div class="inline-flex items-center gap-3 mb-6">
                <div class="h-11 w-11 rounded-xl bg-gradient-to-br from-[#8B5CF6] to-[#06B6D4] flex items-center justify-center shadow-lg shadow-[#8B5CF6]/20">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12h3l2.5-6 4 12 3-8 2 4H21" />
                    </svg>
                </div>
                <div>
                    <span class="font-display text-2xl font-bold tracking-tight text-white">RITME</span>
                    <p class="text-[11px] uppercase tracking-widest text-[#06B6D4]">Mindful Engagement</p>
                </div>
            </div>

            <h1 class="font-display text-2xl sm:text-3xl font-bold text-white leading-snug mb-3">
                Find Your Balance in a Digital World
            </h1>
            <p class="text-sm text-slate-400 leading-relaxed">
                Responsive Intelligent Technology for Mindful Engagement membantu Anda menjaga ritme fokus, memantau kebiasaan digital, dan menyelaraskan kesejahteraan harian.
            </p>
        </div>

        <div class="mt-8 space-y-3">
            <div class="p-3.5 rounded-xl bg-[#0F111A] border border-[#252A3D] flex items-start gap-3">
                <span class="mt-0.5 h-2.5 w-2.5 rounded-full bg-[#8B5CF6] shrink-0"></span>
                <div>
                    <p class="text-xs font-semibold text-slate-200">Focus &amp; Distraction Tracking</p>
                    <p class="text-xs text-slate-400">Kelola sesi fokus terstruktur sekaligus catat distraksi secara sadar.</p>
                </div>
            </div>
            <div class="p-3.5 rounded-xl bg-[#0F111A] border border-[#252A3D] flex items-start gap-3">
                <span class="mt-0.5 h-2.5 w-2.5 rounded-full bg-[#06B6D4] shrink-0"></span>
                <div>
                    <p class="text-xs font-semibold text-slate-200">AI Wellbeing Advisor</p>
                    <p class="text-xs text-slate-400">Rekomendasi personal berbasis metrik produktivitas dan mood check-in.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Login Form Bento Card -->
    <div class="lg:col-span-7 bg-[#181B28] border border-[#252A3D] rounded-2xl p-8 flex flex-col justify-center">
        <div class="mb-6">
            <h2 class="font-display text-xl font-bold text-white">Masuk ke Akun RITME</h2>
            <p class="text-sm text-slate-400 mt-1">Lanjutkan ritme produktif dan refleksi harian Anda.</p>
        </div>

        @if (session('status'))
            <div class="mb-5 rounded-xl bg-[#06B6D4]/10 border border-[#06B6D4]/30 px-4 py-3 text-sm text-[#06B6D4]">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-xl bg-rose-500/10 border border-rose-500/30 px-4 py-3 text-sm text-rose-300">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5" x-data="{ showPassword: false }">
            @csrf

            <div>
                <label for="email" class="block text-xs font-medium text-slate-300 mb-1.5">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="nama@ritme.test"
                    class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-[#8B5CF6] focus:ring-1 focus:ring-[#8B5CF6] transition"
                >
            </div>

            <div>
                <label for="password" class="block text-xs font-medium text-slate-300 mb-1.5">Kata Sandi</label>
                <div class="relative">
                    <input
                        id="password"
                        :type="showPassword ? 'text' : 'password'"
                        name="password"
                        required
                        placeholder="Masukkan kata sandi"
                        class="w-full rounded-xl bg-[#0F111A] border border-[#252A3D] px-4 py-3 pr-16 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-[#8B5CF6] focus:ring-1 focus:ring-[#8B5CF6] transition"
                    >
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-3 text-xs text-slate-400 hover:text-slate-200"
                        x-text="showPassword ? 'Sembunyi' : 'Lihat'"
                    ></button>
                </div>
            </div>

            <button
                type="submit"
                class="w-full rounded-xl bg-gradient-to-r from-[#8B5CF6] to-[#06B6D4] px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-[#8B5CF6]/20 hover:opacity-95 focus:outline-none focus:ring-2 focus:ring-[#8B5CF6]/50 transition cursor-pointer"
            >
                Masuk Sekarang
            </button>
        </form>

        <div class="mt-6 pt-6 border-t border-[#252A3D] flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
            <span>Belum punya akun RITME?</span>
            <a href="{{ route('register') }}" class="font-semibold text-[#06B6D4] hover:text-cyan-300 transition">
                Daftar &amp; Atur Profil Onboarding &rarr;
            </a>
        </div>
    </div>
</div>
@endsection
