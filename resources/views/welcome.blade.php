<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>(function(){var t=localStorage.getItem('ritme-theme');if(t!=='light'&&t!=='dark')t='dark';document.documentElement.classList.remove('dark','light');document.documentElement.classList.add(t);})();</script>
    <title>RITME — Digital Balance</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config={darkMode:'class',theme:{extend:{fontFamily:{sans:['Inter','sans-serif'],display:['Plus Jakarta Sans','Inter','sans-serif']}}}};</script>
    <style>
        html.dark{color-scheme:dark;--bg:#0f111a;--panel:#191c28;--panel-soft:#171a25;--line:#292d3b;--fg:#f8fafc;--muted:#9aa4b8;--purple:#8b5cf6;--cyan:#06b6d4}
        html.light{color-scheme:light;--bg:#f4f6fb;--panel:#fff;--panel-soft:#f8f9fd;--line:#e1e5ee;--fg:#111827;--muted:#586174;--purple:#7c3aed;--cyan:#0891b2}
        body{background:var(--bg);color:var(--fg);font-family:Inter,sans-serif}
        .muted{color:var(--muted)}
        .home-header{background:color-mix(in srgb,var(--bg) 94%,transparent);border-color:var(--line)}
        .home-page{background:radial-gradient(ellipse at 90% 22%,rgba(43,55,112,.14),transparent 35%),var(--bg)}
        .home-card{background:var(--panel);border:1px solid var(--line);box-shadow:0 18px 45px rgba(0,0,0,.12)}
        .home-header nav{max-width:1580px}
        .home-hero{width:min(calc(100% - 40px),1580px);margin-inline:auto;display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1fr);align-items:center;column-gap:clamp(32px,7vw,128px);padding:3rem clamp(20px,2vw,32px);min-height:calc(100vh - 88px)}
        .home-title{font-size:clamp(3rem,4.1vw,4.75rem);letter-spacing:-.055em}
        .brand-mark{background:linear-gradient(135deg,#8b5cf6,#06b6d4)}
        .hero-gradient{background-image:linear-gradient(90deg,#8b5cf6,#06b6d4);background-clip:text;-webkit-background-clip:text;color:transparent}
        .score-fill{width:78%;height:100%;border-radius:inherit;background:linear-gradient(90deg,#8b5cf6,#06b6d4)}
        .motivation-panel{background:linear-gradient(120deg,rgba(124,58,237,.12),rgba(6,182,212,.07));border:1px solid color-mix(in srgb,var(--purple) 24%,var(--line))}
        html.light .home-page{background:radial-gradient(ellipse at 90% 22%,rgba(124,58,237,.06),transparent 35%),var(--bg)}
        html.light .home-card{box-shadow:0 14px 36px rgba(15,23,42,.055)}
        @media(max-width:1599px){.home-header nav{max-width:1280px}.home-hero{max-width:1280px;column-gap:clamp(32px,7vw,96px)}}
        @media(max-width:1119px){.home-hero{width:calc(100% - 40px);grid-template-columns:minmax(0,1fr);row-gap:3rem;min-height:0;padding:3rem 0}.home-title{font-size:clamp(2.5rem,7vw,4rem)}}
        @media(max-width:639px){.home-title{font-size:clamp(2.45rem,11vw,3.5rem)}}
    </style>
</head>
<body class="min-h-screen antialiased">
    <header class="home-header sticky top-0 z-30 border-b backdrop-blur-xl">
        <nav class="mx-auto flex h-[88px] max-w-[1580px] items-center justify-between gap-4 px-5 lg:px-8">
            <a href="#home" class="flex items-center gap-3" aria-label="RITME Digital Balance, beranda">
                <span class="brand-mark grid h-12 w-12 place-items-center rounded-2xl text-xl font-extrabold text-white shadow-lg shadow-violet-900/20">R</span>
                <span><b class="block font-display text-xl leading-tight">RITME</b><small class="muted mt-1 block text-sm">Digital Balance</small></span>
            </a>
            <div class="flex items-center gap-3 sm:gap-6">
                <button id="themeToggle" type="button" onclick="toggleTheme()" aria-label="Beralih ke mode terang" title="Beralih ke mode terang" class="grid h-11 w-11 place-items-center rounded-xl border border-[var(--line)] bg-[var(--panel-soft)] text-amber-400 transition hover:border-violet-400/50">
                    <svg class="theme-sun h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
                    <svg class="theme-moon hidden h-6 w-6 text-violet-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/></svg>
                </button>
                @auth
                    <a href="{{ route('dashboard') }}" class="hidden text-sm font-semibold sm:inline-flex">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-violet-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-violet-500">Daftar</a>
                @endauth
            </div>
        </nav>
    </header>

    <main id="home" class="home-page">
        <section class="home-hero">
            <div class="min-w-0 xl:translate-y-8">
                <p class="mb-6 inline-flex items-center rounded-full border border-[var(--line)] bg-[var(--panel-soft)] px-4 py-2 text-sm font-semibold text-cyan-400">Responsive Intelligent Technology for Mindful Engagement</p>
                <h1 class="home-title max-w-3xl font-display font-extrabold leading-[1.04]">Find Your Balance<br>in a <span class="hero-gradient">Digital World</span></h1>
                <p class="muted mt-7 max-w-2xl text-lg leading-relaxed sm:text-xl">Satukan perencanaan aktivitas, pemantauan fokus, kebiasaan digital, dan refleksi kesejahteraan dalam satu ritme yang lebih sadar.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-xl bg-violet-600 px-6 py-3.5 font-semibold text-white transition hover:bg-violet-500">Buka Dashboard</a>
                    @else
                        <a href="{{ route('register') }}" class="rounded-xl bg-violet-600 px-6 py-3.5 font-semibold text-white transition hover:bg-violet-500">Mulai dengan RITME</a>
                        <a href="{{ route('login') }}" class="rounded-xl border border-[var(--line)] px-6 py-3.5 font-semibold transition hover:border-violet-400/50">Masuk</a>
                    @endauth
                </div>
            </div>

            <div class="grid min-w-0 grid-cols-2 gap-4 sm:gap-5 xl:translate-y-8">
                <article class="home-card col-span-2 rounded-3xl p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div><p class="muted text-sm">Digital Balance</p><h2 class="mt-2 font-display text-xl font-bold sm:text-2xl">Keseimbangan harian</h2></div>
                        <span class="rounded-full bg-cyan-500/15 px-3.5 py-1.5 text-sm font-medium text-cyan-400">Mindful</span>
                    </div>
                    <div class="mt-5 flex flex-wrap items-end gap-x-3 gap-y-1"><strong class="font-display text-5xl font-bold sm:text-6xl">78</strong><span class="muted mb-2">/ 100 · contoh indikator</span></div>
                    <div class="mt-4 h-2.5 rounded-full bg-slate-700/50"><div class="score-fill"></div></div>
                    <div class="muted mt-3 flex justify-between gap-3 text-sm"><span>Fokus terjaga</span><span>Jeda seimbang</span></div>
                </article>

                <a href="{{ auth()->check() ? route('timer.index') : route('register') }}" class="home-card min-w-0 rounded-3xl p-5 transition hover:border-violet-500/40 sm:p-6">
                    <span class="grid h-12 w-12 place-items-center rounded-xl bg-violet-500/15 text-violet-400"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="13" r="8"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4l3 2M9 2h6m-3 0v3"/></svg></span>
                    <p class="muted mt-5 text-sm">Focus Timer</p><p class="mt-1 font-display text-3xl font-bold sm:text-4xl">25:00</p>
                    <div class="mt-4 h-1.5 rounded-full bg-violet-500/20"><div class="h-full w-2/3 rounded-full bg-violet-500"></div></div>
                    <p class="muted mt-3 text-sm">Fokus dalam sesi terarah</p>
                </a>

                <a href="{{ auth()->check() ? route('advisor.index') : route('register') }}" class="home-card min-w-0 rounded-3xl p-5 transition hover:border-cyan-500/40 sm:p-6">
                    <span class="grid h-12 w-12 place-items-center rounded-xl bg-cyan-500/15 text-cyan-400"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-9m0 4c-5 0-7-3-7-7 5 0 7 3 7 7Zm0-3c0-5 3-7 7-7 0 5-3 7-7 7Z"/></svg></span>
                    <p class="muted mt-5 text-sm">AI Wellbeing Advisor</p><h3 class="mt-1 text-lg font-semibold">Jeda sejenak</h3>
                    <p class="muted mt-2 text-sm leading-relaxed">Rekomendasi berbasis pola yang tercatat, untuk refleksi mandiri.</p>
                </a>
            </div>
        </section>

        <section id="motivation" class="mx-auto max-w-[1500px] scroll-mt-24 px-5 pb-12 lg:px-8 lg:pb-16">
            <div class="motivation-panel rounded-3xl p-6 sm:p-9 lg:flex lg:items-center lg:justify-between lg:gap-12">
                <div class="max-w-3xl"><p class="text-sm font-semibold uppercase tracking-[.16em] text-cyan-400">Ritme yang lebih sadar</p><h2 class="mt-3 font-display text-2xl font-bold leading-tight sm:text-3xl">Keseimbangan bukan tentang melakukan semuanya sekaligus.</h2><p class="muted mt-3 max-w-2xl leading-relaxed">Mulailah dari satu langkah kecil: atur prioritas, berikan perhatian penuh pada satu aktivitas, lalu sisihkan waktu untuk beristirahat. Kemajuan yang konsisten tumbuh dari ritme yang sesuai dengan dirimu.</p></div>
                <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="mt-6 inline-flex shrink-0 items-center gap-2 font-semibold text-violet-400 transition hover:text-cyan-400 lg:mt-0">Mulai langkah pertamamu <span aria-hidden="true">→</span></a>
            </div>
        </section>

        <section id="features" class="mx-auto max-w-[1500px] scroll-mt-24 px-5 pb-20 lg:px-8">
            <div class="mb-7 max-w-2xl"><p class="text-sm font-semibold uppercase tracking-[.16em] text-cyan-400">Fitur RITME</p><h2 class="mt-2 font-display text-2xl font-bold sm:text-3xl">Bangun kebiasaan digital yang mendukung keseharianmu</h2></div>
            <div class="grid gap-4 md:grid-cols-3">
                <article class="home-card rounded-2xl p-6"><h3 class="font-semibold">Rencanakan aktivitas</h3><p class="muted mt-2 text-sm leading-relaxed">Susun prioritas harian dan lihat progres aktivitas dalam satu tempat.</p></article>
                <article class="home-card rounded-2xl p-6"><h3 class="font-semibold">Jaga fokus dan jeda</h3><p class="muted mt-2 text-sm leading-relaxed">Gunakan sesi fokus terarah dan catat waktu pemulihanmu.</p></article>
                <article class="home-card rounded-2xl p-6"><h3 class="font-semibold">Refleksi kesejahteraan</h3><p class="muted mt-2 text-sm leading-relaxed">Kenali pola kebiasaan digital dan buat ruang untuk refleksi diri.</p></article>
            </div>
        </section>
    </main>

    <footer class="border-t border-[var(--line)] px-5 py-7"><div class="muted mx-auto flex max-w-[1500px] flex-col justify-between gap-3 text-sm sm:flex-row"><p><strong class="text-[var(--fg)]">RITME</strong> · Find Your Balance in a Digital World</p><p class="max-w-2xl text-xs leading-relaxed">Indikator kesejahteraan adalah refleksi mandiri dan bukan diagnosis medis atau pengganti konsultasi profesional.</p></div></footer>
    <script>
        function syncThemeIcon(theme){const light=theme==='light';document.querySelectorAll('.theme-sun').forEach(icon=>icon.classList.toggle('hidden',light));document.querySelectorAll('.theme-moon').forEach(icon=>icon.classList.toggle('hidden',!light));const button=document.getElementById('themeToggle'),label=light?'Beralih ke mode gelap':'Beralih ke mode terang';button.setAttribute('aria-label',label);button.setAttribute('title',label)}
        function toggleTheme(){const root=document.documentElement,next=root.classList.contains('dark')?'light':'dark';root.classList.remove('dark','light');root.classList.add(next);localStorage.setItem('ritme-theme',next);syncThemeIcon(next)}
        document.addEventListener('DOMContentLoaded',()=>syncThemeIcon(document.documentElement.classList.contains('light')?'light':'dark'));
    </script>
</body>
</html>
