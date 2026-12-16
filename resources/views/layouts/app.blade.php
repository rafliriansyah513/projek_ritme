<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>(function(){var t=localStorage.getItem('ritme-theme');if(t!=='light'&&t!=='dark')t='dark';document.documentElement.classList.remove('dark','light');document.documentElement.classList.add(t);})();</script>
    <style>
        :root{color-scheme:dark;--ritme-bg:#0F111A;--ritme-card:#181B28;--ritme-border:#252A3D;--ritme-text:#F8FAFC;--ritme-muted:#94A3B8;--ritme-purple:#8B5CF6;--ritme-cyan:#06B6D4}
        html:not(.light) body{background-color:#030611!important;background-image:radial-gradient(ellipse 72% 95% at 0% 52%,rgba(10,28,145,.48),transparent 72%),linear-gradient(108deg,#080d3b 0%,#050923 44%,#030611 100%)!important;background-attachment:fixed!important}
        html.light{color-scheme:light;--ritme-bg:#F4F6FB;--ritme-card:#FFFFFF;--ritme-border:#E2E8F0;--ritme-text:#0F172A;--ritme-muted:#475569;--ritme-purple:#7C3AED;--ritme-cyan:#0891B2}
        html.light body,html.light body>.min-h-screen,html.light body>.min-h-screen>.flex-1,html.light main{background-color:#F4F6FB!important;background-image:none!important;color:#0F172A!important}
        html.light [class~="bg-[#0F111A]"],html.light [class~="bg-[#0F111A]/60"]{background-color:#F8FAFC!important}
        html.light body[class~="bg-[#0F111A]"]{background-color:#F4F6FB!important}
        html.light [class~="bg-[#141724]"],html.light [class~="bg-[#141724]/90"],html.light [class~="bg-[#181B28]"]{background-color:#FFFFFF!important;box-shadow:0 1px 3px rgb(15 23 42 / .06)}
        html.light [class~="border-[#252A3D]"],html.light [class~="border-[#252A3D]/30"]{border-color:#E2E8F0!important}
        html.light [class~="text-[#8B5CF6]"],html.light [class~="text-purple-200"],html.light [class~="text-purple-300"],html.light [class~="text-violet-400"]{color:#5B21B6!important}
        html.light [class~="text-[#06B6D4]"]{color:#0891B2!important}
        html.light [class~="bg-[#8B5CF6]/10"],html.light [class~="bg-[#8B5CF6]/15"],html.light [class~="bg-[#8B5CF6]/20"],html.light [class~="bg-[#8B5CF6]/25"],html.light [class~="bg-[#8B5CF6]/30"],html.light [class~="bg-purple-500/10"],html.light [class~="bg-violet-500/15"],html.light [class~="bg-violet-500/20"]{background-color:#EDE9FE!important;border-color:#DDD6FE!important;color:#5B21B6!important}
        html.light [class~="bg-gradient-to-r"][class~="from-[#8B5CF6]/20"]{background-image:none!important;background-color:#EDE9FE!important;border-color:#DDD6FE!important;color:#5B21B6!important}
        html.light [class~="bg-[#06B6D4]/10"],html.light [class~="bg-[#06B6D4]/15"],html.light [class~="bg-[#06B6D4]/20"]{background-color:#CFFAFE!important;border-color:#A5F3FC!important;color:#155E75!important}
        html.light [class~="bg-[#8B5CF6]"],html.light [class~="bg-violet-600"],html.light [class~="bg-purple-600"]{background-color:#7C3AED!important}
        html.light [class~="bg-[#06B6D4]"],html.light [class~="bg-cyan-600"]{background-color:#0891B2!important}
        html.light [class~="border-[#8B5CF6]"],html.light [class~="border-[#8B5CF6]/30"],html.light [class~="border-[#8B5CF6]/40"]{border-color:#DDD6FE!important}
        html.light [class~="border-[#06B6D4]"]{border-color:#0891B2!important}
        html.light [class~="text-slate-100"],html.light [class~="text-slate-200"],html.light [class~="text-slate-300"],html.light [class~="text-white"]:not(button):not(svg){color:#0F172A!important}
        html.light [class~="bg-[#8B5CF6]"][class~="bg-[#8B5CF6]"],html.light [class~="bg-[#8B5CF6]"][class~="bg-[#8B5CF6]"] *,html.light [class~="bg-violet-600"][class~="bg-violet-600"],html.light [class~="bg-violet-600"][class~="bg-violet-600"] *,html.light [class~="bg-purple-600"][class~="bg-purple-600"],html.light [class~="bg-purple-600"][class~="bg-purple-600"] *,html.light [class~="bg-cyan-600"][class~="bg-cyan-600"],html.light [class~="bg-cyan-600"][class~="bg-cyan-600"] *,html.light [class~="bg-[#06B6D4]"][class~="bg-[#06B6D4]"],html.light [class~="bg-[#06B6D4]"][class~="bg-[#06B6D4]"] *,html.light [class~="bg-gradient-to-r"][class~="from-[#8B5CF6]"][class~="from-[#8B5CF6]"],html.light [class~="bg-gradient-to-r"][class~="from-[#8B5CF6]"][class~="from-[#8B5CF6]"] *{color:#FFFFFF!important}
        html.light [class~="text-slate-400"],html.light [class~="text-slate-500"]{color:#475569!important}
        html.light input,html.light textarea,html.light select{background-color:#FFFFFF!important;border-color:#CBD5E1!important;color:#0F172A!important}
        html.light input::placeholder,html.light textarea::placeholder{color:#64748B!important}
        html.light main article>div button{background-color:#F8FAFC!important;border-color:#CBD5E1!important;color:#1E293B!important}
        html.light main article>div button:hover{background-color:#EDE9FE!important;border-color:#DDD6FE!important;color:#5B21B6!important}
        html.light aside{background-color:#FFFFFF!important}
        html.light aside nav a:hover,html.light aside nav a:focus-visible{background-color:#EDE9FE!important;color:#5B21B6!important;border-color:#DDD6FE!important}
        html.light aside nav a:hover svg,html.light aside nav a:focus-visible svg{color:#6D28D9!important}
        html.light header{background-color:rgb(255 255 255 / .92)!important}
        html.light .theme-moon{color:#4C1D95!important}
        .ritme-dashboard{position:relative;isolation:isolate}
        .ritme-dashboard:before{content:"";position:absolute;z-index:-1;inset:-2rem -1rem auto;height:28rem;pointer-events:none;background:radial-gradient(ellipse at 12% 0%,rgba(91,33,182,.22),transparent 58%),radial-gradient(ellipse at 88% 12%,rgba(8,145,178,.12),transparent 44%)}
        .ritme-dashboard .dashboard-welcome{background:linear-gradient(115deg,rgba(26,30,62,.98),rgba(20,24,48,.96) 58%,rgba(12,44,71,.92));border-color:rgba(124,58,237,.38);box-shadow:0 24px 70px rgba(3,7,25,.22)}
        .ritme-dashboard .dashboard-welcome:after{content:"";position:absolute;width:22rem;height:22rem;right:-8rem;top:-14rem;border-radius:50%;background:radial-gradient(circle,rgba(6,182,212,.18),transparent 68%);pointer-events:none}
        .ritme-dashboard .dashboard-welcome>*{position:relative;z-index:1}
        .ritme-dashboard .balance-score-card{background:linear-gradient(145deg,rgba(35,35,82,.96),rgba(24,27,52,.98));border-color:rgba(124,58,237,.42);box-shadow:inset 0 1px rgba(255,255,255,.04),0 18px 45px rgba(3,7,25,.18)}
        .ritme-dashboard .balance-score-card .text-5xl{background:linear-gradient(110deg,#fff 35%,#c4b5fd 76%,#67e8f9);background-clip:text;-webkit-background-clip:text;color:transparent}
        .ritme-dashboard .balance-score-card .border-t{border-color:rgba(148,163,184,.17)}
        .ritme-dashboard .rounded-2xl.border{transition:border-color .2s ease,transform .2s ease,box-shadow .2s ease}
        .ritme-dashboard .rounded-2xl.border:hover{border-color:rgba(139,92,246,.38)}
        html.light .ritme-dashboard:before{opacity:.35}
        html.light .ritme-dashboard .dashboard-welcome{background:linear-gradient(115deg,#fff,#f5f3ff 60%,#ecfeff);border-color:#ddd6fe;box-shadow:0 18px 45px rgba(76,29,149,.08)}
        html.light .ritme-dashboard .balance-score-card{background:linear-gradient(145deg,#fff,#f5f3ff);border-color:#ddd6fe;box-shadow:0 12px 30px rgba(76,29,149,.07)}
        html.light .ritme-dashboard .balance-score-card .text-5xl{background:linear-gradient(110deg,#4c1d95,#7c3aed 60%,#0891b2);background-clip:text;-webkit-background-clip:text;color:transparent}
        @media (min-width:1024px){
            aside.sidebar-collapsed{width:84px!important}
            aside.sidebar-collapsed>.sidebar-main{padding:12px!important}
            aside.sidebar-collapsed .sidebar-brand-copy,aside.sidebar-collapsed .sidebar-profile-copy,aside.sidebar-collapsed .sidebar-footer-copy{display:none!important}
            aside.sidebar-collapsed .sidebar-profile{justify-content:center;padding:8px!important}
            aside.sidebar-collapsed nav a{justify-content:center!important;gap:0!important;padding:12px 8px!important;font-size:0!important}
            aside.sidebar-collapsed nav a>span{font-size:0!important;gap:0!important}
            aside.sidebar-collapsed nav a svg{flex:none!important}
            aside.sidebar-collapsed .sidebar-footer{padding:12px!important}
            aside.sidebar-collapsed .sidebar-logout{padding:12px 8px!important;font-size:0!important}
            aside.sidebar-collapsed .sidebar-logout svg{flex:none!important}
            aside.sidebar-collapsed .sidebar-resize-handle{display:none!important}
        }
    </style>
    <title>@yield('title', 'Dashboard — RITME')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                darkMode: 'class',
                theme: {
                    extend: {
                        colors: {
                            ritme: {
                                bg: '#0F111A',
                                card: '#181B28',
                                border: '#252A3D',
                                purple: '#8B5CF6',
                                cyan: '#06B6D4',
                            }
                        },
                        fontFamily: {
                            sans: ['Inter', 'sans-serif'],
                            display: ['Plus Jakarta Sans', 'Inter', 'sans-serif'],
                        }
                    }
                }
            }
        </script>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body
    class="min-h-screen bg-[#0F111A] text-slate-100 font-sans antialiased selection:bg-[#8B5CF6]/30 selection:text-white"
    x-data="{ sidebarOpen: false, sidebarCollapsed: localStorage.getItem('ritme-sidebar-collapsed') === 'true', sidebarWidth: Number(localStorage.getItem('ritme-sidebar-width')) || 256, resizingSidebar: false, toastMessage: '', showToast(msg) { this.toastMessage = msg; setTimeout(() => this.toastMessage = '', 3000); }, toggleSidebar() { this.sidebarCollapsed = !this.sidebarCollapsed; localStorage.setItem('ritme-sidebar-collapsed', this.sidebarCollapsed ? 'true' : 'false'); }, setSidebarWidth(width) { this.sidebarWidth = Math.min(420, Math.max(220, width)); localStorage.setItem('ritme-sidebar-width', this.sidebarWidth); }, startSidebarResize(event) { this.resizingSidebar = true; document.body.classList.add('select-none'); event.currentTarget.setPointerCapture?.(event.pointerId); }, resizeSidebar(event) { if (this.resizingSidebar) this.setSidebarWidth(event.clientX); }, stopSidebarResize() { this.resizingSidebar = false; document.body.classList.remove('select-none'); } }"
    @pointermove.window="resizeSidebar($event)"
    @pointerup.window="stopSidebarResize()"
    @pointercancel.window="stopSidebarResize()"
>
    @php
        $authUser = auth()->user()?->loadMissing('profile');
        $occupationLabels = [
            'student' => 'Student',
            'employee' => 'Employee',
            'freelancer' => 'Freelancer',
            'other' => 'Member',
        ];
        $occupationText = $occupationLabels[$authUser?->profile?->occupation ?? 'other'] ?? 'Member';
        $initials = collect(explode(' ', trim($authUser?->full_name ?? 'R')))
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
            ->implode('');

        $notificationsList = $headerNotifications ?? collect();
        $unreadBadge = $unreadNotificationsCount ?? 0;
    @endphp

    <!-- Mobile Backdrop -->
    <div
        x-show="sidebarOpen"
        x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-black/60 backdrop-blur-sm lg:hidden"
        style="display: none;"
    ></div>

    <div class="min-h-screen flex">
        <!-- Left Sidebar -->
        <aside
            id="ritme-sidebar"
            :class="[sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0', sidebarCollapsed ? 'sidebar-collapsed' : '']"
            :style="window.innerWidth >= 1024 ? 'width:' + (sidebarCollapsed ? 84 : sidebarWidth) + 'px' : 'width:16rem'"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-[#141724] border-r border-[#252A3D] flex flex-col justify-between transition-transform duration-200 ease-out lg:static lg:shrink-0"
        >
            <div class="sidebar-main p-5 space-y-6">
                <!-- Brand -->
                <div class="flex items-center justify-between">
                    <a href="{{ request()->routeIs('admin.*') ? route('admin.dashboard') : route('dashboard') }}" class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-[#8B5CF6] to-[#06B6D4] flex items-center justify-center shadow-lg shadow-[#8B5CF6]/20">
                            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12h3l2.5-6 4 12 3-8 2 4H21" />
                            </svg>
                        </div>
                        <div class="sidebar-brand-copy">
                            <span class="font-display text-lg font-bold tracking-tight text-white block leading-none">RITME</span>
                            <span class="text-[10px] uppercase tracking-widest text-[#06B6D4]">Digital Balance</span>
                        </div>
                    </a>
                    <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- User Profile Card -->
                <div class="sidebar-profile rounded-xl bg-[#181B28] border border-[#252A3D] p-3.5 flex items-center gap-3">
                    @if ($authUser?->avatar_path)
                        <img src="{{ url('/storage/' . $authUser->avatar_path) }}" alt="Foto profil {{ $authUser->full_name }}" class="h-10 w-10 rounded-xl object-cover border border-[#8B5CF6]/40 shrink-0">
                    @else
                        <div class="h-10 w-10 rounded-xl bg-[#8B5CF6]/20 border border-[#8B5CF6]/40 flex items-center justify-center text-sm font-bold text-[#8B5CF6] shrink-0">{{ $initials }}</div>
                    @endif
                    <div class="sidebar-profile-copy min-w-0">
                        <p class="text-sm font-semibold text-white truncate">{{ $authUser?->full_name }}</p>
                        @if ($authUser?->role === 'admin')
                            <p class="text-xs text-slate-400 truncate">Member &bull; Admin</p>
                        @else
                            <p class="text-xs text-slate-400 truncate">{{ $occupationText }} &bull; Member</p>
                        @endif
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="space-y-1">
                    @php
                        $isAdminView = request()->routeIs('admin.*');
                        $activeNav = [];
                        $upcomingNav = [];
                    @endphp
                    @if ($authUser?->role === 'admin')
                        @php
                            $adminNav = [
                                ['admin.dashboard', 'admin.dashboard', 'Ringkasan Sistem', 'M4 6h16M4 12h16M4 18h16'],
                                ['admin.users', 'admin.users*', 'Kelola Pengguna', 'M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m7-10a4 4 0 100-8 4 4 0 000 8zm7-3h6m-3-3v6'],
                                ['admin.occupations', 'admin.occupations*', 'Peran Pekerjaan', 'M4 6h16M4 12h16M4 18h16'],
                                ['admin.categories', 'admin.categories*', 'Kategori Aktivitas', 'M4 7h16M4 12h16M4 17h16'],
                                ['admin.notifications', 'admin.notifications*', 'Notifikasi Sistem', 'M15 17h5l-1-1v-4a6 6 0 00-12 0v4l-1 1h5'],
                                ['admin.ai-monitor', 'admin.ai-monitor', 'Monitoring AI Advisor', 'M13 10V3L4 14h7v7l9-11h-7z'],
                                ['admin.audit-logs', 'admin.audit-logs', 'Audit Logs', 'M9 5h6m-6 4h6m-6 4h6m-9 6h18V3H3v16z'],
                            ];
                        @endphp
                        @foreach ($adminNav as [$routeName,$pattern,$label,$icon])
                            @php
                                $isActive = request()->routeIs($pattern);
                            @endphp
                            <a href="{{ route($routeName) }}" title="{{ $label }}" aria-label="{{ $label }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium {{ $isActive ? 'bg-gradient-to-r from-[#8B5CF6]/20 to-[#06B6D4]/10 text-white border border-[#8B5CF6]/40' : 'text-slate-300 hover:text-white hover:bg-[#181B28]' }}">
                                <svg class="w-4 h-4 text-[#06B6D4]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>{{ $label }}
                            </a>
                        @endforeach
                        <div class="px-3.5 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-slate-500">Pengaturan</div>
                        <a href="{{ route('settings.index') }}" title="Pengaturan Akun" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('settings.*') ? 'bg-gradient-to-r from-[#8B5CF6]/20 to-[#06B6D4]/10 text-white border border-[#8B5CF6]/40' : 'text-slate-300 hover:text-white hover:bg-[#181B28]' }}"><svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8a4 4 0 100 8 4 4 0 000-8zM19.4 15a1.7 1.7 0 00.34 1.88l.06.06-1.7 2.94-.08-.02a1.7 1.7 0 00-1.77.67l-.05.07h-3.4l-.04-.08a1.7 1.7 0 00-1.54-1h-.1l-2.95-1.7.02-.09a1.7 1.7 0 00-.67-1.77l-.07-.05v-3.4l.08-.04a1.7 1.7 0 001-1.54v-.1l1.7-2.95.09.02a1.7 1.7 0 001.77-.67l.05-.07h3.4l.04.08a1.7 1.7 0 001.54 1h.1l2.95 1.7-.02.09a1.7 1.7 0 00.67 1.77l.07.05v3.4l-.08.04a1.7 1.7 0 00-1 1.54z"/></svg>Pengaturan Akun</a>
                    @else
                    @php
                        $activeNav = [
                            [
                                'route' => 'dashboard',
                                'pattern' => 'dashboard',
                                'label' => 'Dashboard',
                                'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z',
                            ],
                            [
                                'route' => 'planner.index',
                                'pattern' => 'planner.*',
                                'label' => 'Daily Planner',
                                'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
                            ],
                            [
                                'route' => 'timer.index',
                                'pattern' => 'timer.*',
                                'label' => 'Focus Timer',
                                'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                            ],
                        ];

                        $upcomingNav = [
                            ['route'=>'checkin.index','pattern'=>'checkin.*','label'=>'Mood Check-in','icon'=>'M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                            ['route'=>'digital.index','pattern'=>'digital.*','label'=>'Digital Habits','icon'=>'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                            ['route'=>'advisor.index','pattern'=>'advisor.*','label'=>'AI Advisor','icon'=>'M13 10V3L4 14h7v7l9-11h-7z'],
                            ['route'=>'reviews.index','pattern'=>'reviews.*','label'=>'Daily Review','icon'=>'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z'],
                        ];
                    @endphp

                    @if ($authUser?->role !== 'admin')
                    @foreach ($activeNav as $item)
                        @php $isActive = request()->routeIs($item['pattern']); @endphp
                        <a
                            href="{{ route($item['route']) }}"
                            title="{{ $item['label'] }}"
                            aria-label="{{ $item['label'] }}"
                            class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ $isActive ? 'bg-gradient-to-r from-[#8B5CF6]/20 to-[#06B6D4]/10 text-white border border-[#8B5CF6]/40' : 'text-slate-300 hover:text-white hover:bg-[#181B28]' }}"
                        >
                            <span class="flex items-center gap-3">
                                <svg class="w-4 h-4 {{ $isActive ? 'text-[#8B5CF6]' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                                </svg>
                                {{ $item['label'] }}
                            </span>
                            @if ($isActive)
                                <span class="h-1.5 w-1.5 rounded-full bg-[#06B6D4]"></span>
                            @endif
                        </a>
                    @endforeach

                    @foreach ($upcomingNav as $item)
                        @php $isActive = request()->routeIs($item['pattern']); @endphp
                        <a href="{{ route($item['route']) }}" title="{{ $item['label'] }}" aria-label="{{ $item['label'] }}" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ $isActive ? 'bg-gradient-to-r from-[#8B5CF6]/20 to-[#06B6D4]/10 text-white border border-[#8B5CF6]/40' : 'text-slate-300 hover:text-white hover:bg-[#181B28]' }}">
                            <span class="flex items-center gap-3">
                                <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                                </svg>
                                {{ $item['label'] }}
                            </span>
                        </a>
                    @endforeach
                    <a href="{{ route('settings.index') }}" title="Settings" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:text-white hover:bg-[#181B28]"><svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8a4 4 0 100 8 4 4 0 000-8zm7 4a7 7 0 00-.1-1.2l1.2-.9-1.2-2.1-1.4.5a7 7 0 00-2.1-1.2L15.2 5h-2.4l-.3 1.5a7 7 0 00-2.1 1.2L9 7.2 7.8 9.3l1.2.9a7 7 0 000 2.4l-1.2.9L9 15.6l1.4-.5a7 7 0 002.1 1.2l.3 1.5h2.4l.3-1.5a7 7 0 002.1-1.2l1.4.5 1.2-2.1-1.2-.9A7 7 0 0019 12z"/></svg>Settings</a>
                    @if ($authUser?->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" title="Admin Panel" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('admin.*') ? 'text-white bg-[#181B28]' : 'text-slate-300 hover:text-white hover:bg-[#181B28]' }}"><svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16v14H4zM8 9h3m-3 4h8m-8 3h8"/></svg>Admin Panel</a>
                    @endif
                    @endif
                    @endif

                </nav>
            </div>

            <!-- Sidebar Footer -->
            <div class="sidebar-footer p-5 border-t border-[#252A3D] space-y-3">
                @if ($authUser?->role !== 'admin')<div class="sidebar-footer-copy text-[11px] text-slate-500 leading-relaxed">
                    Find Your Balance in a Digital World
                </div>@endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="sidebar-logout w-full flex items-center justify-center gap-2 rounded-xl bg-[#0F111A] border border-[#252A3D] hover:border-rose-500/40 px-4 py-2.5 text-xs font-semibold text-rose-300 transition cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Keluar (Logout)
                    </button>
                </form>
            </div>

            <button
                type="button"
                role="separator"
                aria-orientation="vertical"
                aria-label="Ubah lebar sidebar"
                title="Geser untuk mengubah lebar sidebar"
                class="group absolute right-[-5px] top-0 z-[60] hidden h-full w-2 cursor-col-resize touch-none items-center justify-center lg:flex"
                @pointerdown.prevent="startSidebarResize($event)"
                @keydown.arrow-left.prevent="setSidebarWidth(sidebarWidth - 16)"
                @keydown.arrow-right.prevent="setSidebarWidth(sidebarWidth + 16)"
                tabindex="0"
            >
                <span class="h-12 w-1 rounded-full bg-slate-400/40 transition group-hover:bg-[#8B5CF6] group-focus:bg-[#8B5CF6]" :class="resizingSidebar ? 'bg-[#8B5CF6]' : ''"></span>
            </button>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 min-w-0 flex flex-col">
            <!-- Top Utility Header (Desktop & Mobile) -->
            <header class="sticky top-0 z-30 flex items-center justify-between px-4 sm:px-6 lg:px-8 py-3 bg-[#141724]/90 backdrop-blur border-b border-[#252A3D]">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg bg-[#181B28] border border-[#252A3D] text-slate-300">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <button type="button" @click="toggleSidebar()" :aria-expanded="(!sidebarCollapsed).toString()" aria-controls="ritme-sidebar" :title="sidebarCollapsed ? 'Perluas sidebar' : 'Ciutkan sidebar'" class="hidden lg:flex h-9 w-9 items-center justify-center rounded-lg bg-[#181B28] border border-[#252A3D] text-slate-300 hover:border-[#8B5CF6]/50 hover:text-[#8B5CF6]" aria-label="Ciutkan atau perluas sidebar">
                        <svg x-show="!sidebarCollapsed" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6"/></svg>
                        <svg x-show="sidebarCollapsed" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 18l6-6-6-6"/></svg>
                    </button>
                    <span class="hidden sm:inline-block text-xs font-medium text-slate-400">
                        RITME &bull; Responsive Intelligent Technology for Mindful Engagement
                    </span>
                    <span class="sm:hidden font-display font-bold text-white">RITME</span>
                </div>

                <!-- Notifications Bell & Quick Links -->
                <div class="flex items-center gap-3" x-data="{ notifOpen: false }">
                    @if (request()->routeIs('admin.*'))
                        <span class="hidden sm:inline-flex rounded-xl bg-[#06B6D4]/10 border border-[#06B6D4]/30 px-3 py-2 text-xs font-semibold text-[#06B6D4]">Admin Console &bull; ritme_db</span>
                        <a href="{{ route('admin.notifications') }}" class="inline-flex items-center rounded-xl bg-[#8B5CF6] px-3 py-2 text-xs font-semibold text-white hover:bg-violet-500">+ Kirim Notifikasi</a>
                    @else
                    <a
                        href="{{ route('timer.index') }}"
                        class="hidden sm:inline-flex items-center gap-1.5 rounded-xl bg-[#8B5CF6]/15 hover:bg-[#8B5CF6]/25 border border-[#8B5CF6]/40 px-3 py-1.5 text-xs font-semibold text-purple-200 transition"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Focus Timer
                    </a>

                    <button type="button" data-theme-toggle onclick="window.toggleRitmeTheme()" aria-label="Beralih ke mode terang" title="Beralih ke mode terang" class="h-10 w-10 flex items-center justify-center rounded-xl bg-[#181B28] border border-[#252A3D] hover:border-[#06B6D4]/50 text-slate-300 hover:text-white transition">
                        <svg class="theme-sun h-5 w-5 text-amber-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
                        <svg class="theme-moon hidden h-5 w-5 text-violet-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/></svg>
                    </button>

                    <div class="relative">
                        <button
                            type="button"
                            @click="notifOpen = !notifOpen"
                            class="relative p-2 rounded-xl bg-[#181B28] border border-[#252A3D] hover:border-[#06B6D4]/50 text-slate-300 hover:text-white transition cursor-pointer"
                            aria-label="Notifikasi"
                        >
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            @if ($unreadBadge > 0)
                                <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-[10px] font-bold text-white flex items-center justify-center">
                                    {{ $unreadBadge > 9 ? '9+' : $unreadBadge }}
                                </span>
                            @endif
                        </button>

                        <!-- Notifications Dropdown -->
                        <div
                            x-show="notifOpen"
                            @click.outside="notifOpen = false"
                            x-transition
                            class="absolute right-0 mt-2 w-80 sm:w-96 rounded-2xl bg-[#181B28] border border-[#252A3D] shadow-2xl shadow-black/60 overflow-hidden z-50"
                            style="display: none;"
                        >
                            <div class="px-4 py-3 border-b border-[#252A3D] flex items-center justify-between">
                                <div>
                                    <h3 class="text-xs font-semibold text-white">Notifikasi</h3>
                                    <p class="text-[11px] text-slate-400">{{ $unreadBadge }} belum dibaca</p>
                                </div>
                                @if ($unreadBadge > 0)
                                    <form method="POST" action="{{ route('notifications.read-all') }}">
                                        @csrf
                                        <button type="submit" class="text-[11px] font-semibold text-[#06B6D4] hover:text-cyan-300 cursor-pointer">
                                            Tandai semua dibaca
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <div class="max-h-80 overflow-y-auto divide-y divide-[#252A3D]">
                                @forelse ($notificationsList as $notif)
                                    <div class="p-3.5 {{ $notif->is_read ? 'opacity-65' : 'bg-[#0F111A]/60' }}">
                                        <div class="flex items-start justify-between gap-2">
                                            <div class="space-y-1">
                                                <div class="flex items-center gap-2">
                                                    @if (! $notif->is_read)
                                                        <span class="h-2 w-2 rounded-full bg-[#06B6D4]"></span>
                                                    @endif
                                                    <span class="text-[10px] uppercase tracking-wider text-[#8B5CF6] font-semibold">
                                                        {{ $notif->notification_type }}
                                                    </span>
                                                </div>
                                                <p class="text-xs font-semibold text-white">{{ $notif->title }}</p>
                                                <p class="text-[11px] text-slate-400 leading-relaxed">{{ $notif->message }}</p>
                                            </div>
                                            <div class="flex shrink-0 flex-col gap-1">
                                                @if (! $notif->is_read)
                                                    <form method="POST" action="{{ route('notifications.read', $notif->notification_id) }}">
                                                        @csrf
                                                        <button type="submit" class="rounded-lg bg-[#0F111A] border border-[#252A3D] hover:border-[#06B6D4]/50 px-2 py-1 text-[10px] font-medium text-[#06B6D4] cursor-pointer">Baca</button>
                                                    </form>
                                                @endif
                                                <form method="POST" action="{{ route('notifications.destroy', $notif->notification_id) }}" onsubmit="return confirm('Hapus notifikasi ini dari kotak masuk Anda?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="rounded-lg bg-[#0F111A] border border-[#252A3D] px-2 py-1 text-[10px] font-medium text-rose-300 hover:border-rose-500/50 cursor-pointer">Hapus</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="p-6 text-center text-xs text-slate-500">
                                        Belum ada notifikasi.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-[1600px] w-full mx-auto">
                @if (session('status'))
                    <div class="mb-5 rounded-xl bg-[#06B6D4]/10 border border-[#06B6D4]/30 px-4 py-3 text-sm text-[#06B6D4]">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('warning'))
                    <div class="mb-5 rounded-xl bg-amber-500/10 border border-amber-500/30 px-4 py-3 text-sm text-amber-300">
                        {{ session('warning') }}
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

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Alpine Toast Notification -->
    <div
        x-show="toastMessage !== ''"
        x-transition
        class="fixed bottom-5 right-5 z-50 rounded-xl bg-[#181B28] border border-[#8B5CF6]/50 px-4 py-3 text-xs font-medium text-slate-100 shadow-xl shadow-black/40"
        style="display: none;"
        x-text="toastMessage"
    ></div>

    @stack('scripts')
    <script>
        window.ritmeTheme=()=>document.documentElement.classList.contains('light')?'light':'dark';
        window.toggleRitmeTheme=function(){const next=window.ritmeTheme()==='dark'?'light':'dark';document.documentElement.classList.remove('dark','light');document.documentElement.classList.add(next);localStorage.setItem('ritme-theme',next);window.dispatchEvent(new CustomEvent('ritme-theme-change',{detail:{theme:next}}));};
        window.addEventListener('ritme-theme-change',function(e){const light=e.detail.theme==='light';document.querySelectorAll('.theme-sun').forEach(x=>x.classList.toggle('hidden',light));document.querySelectorAll('.theme-moon').forEach(x=>x.classList.toggle('hidden',!light));document.querySelectorAll('[data-theme-toggle]').forEach(x=>{const label=light?'Beralih ke mode gelap':'Beralih ke mode terang';x.setAttribute('aria-label',label);x.setAttribute('title',label);});});
        document.addEventListener('DOMContentLoaded',()=>window.dispatchEvent(new CustomEvent('ritme-theme-change',{detail:{theme:window.ritmeTheme()}})));
    </script>
</body>
</html>
