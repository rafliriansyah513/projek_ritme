<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>(function(){var t=localStorage.getItem('ritme-theme');if(t!=='light'&&t!=='dark')t='dark';document.documentElement.classList.remove('dark','light');document.documentElement.classList.add(t);})();</script>
    <style>
        :root{color-scheme:dark;--ritme-bg:#0F111A;--ritme-card:#181B28;--ritme-border:#252A3D;--ritme-text:#F8FAFC;--ritme-muted:#94A3B8}
        html:not(.light) body{background-color:#030611!important;background-image:radial-gradient(ellipse 72% 95% at 0% 52%,rgba(10,28,145,.48),transparent 72%),linear-gradient(108deg,#080d3b 0%,#050923 44%,#030611 100%)!important;background-attachment:fixed!important}
        html.light{color-scheme:light;--ritme-bg:#F4F6FB;--ritme-card:#FFFFFF;--ritme-border:#E2E8F0;--ritme-text:#0F172A;--ritme-muted:#475569}
        html.light body,html.light body>.relative{background-color:#F4F6FB!important;background-image:none!important;color:#0F172A!important}
        html.light [class~="bg-[#0F111A]"]{background-color:#F8FAFC!important}
        html.light body[class~="bg-[#0F111A]"]{background-color:#F4F6FB!important}
        html.light [class~="bg-[#181B28]"],html.light [class~="bg-[#141724]"]{background-color:#FFFFFF!important;box-shadow:0 1px 3px rgb(15 23 42 / .06)}
        html.light [class~="border-[#252A3D]"]{border-color:#E2E8F0!important}
        html.light [class~="text-[#8B5CF6]"],html.light [class~="text-purple-200"],html.light [class~="text-purple-300"],html.light [class~="text-violet-400"]{color:#5B21B6!important}
        html.light [class~="text-[#06B6D4]"]{color:#0891B2!important}
        html.light [class~="bg-[#8B5CF6]/10"],html.light [class~="bg-[#8B5CF6]/15"],html.light [class~="bg-[#8B5CF6]/20"],html.light [class~="bg-[#8B5CF6]/25"],html.light [class~="bg-purple-500/10"],html.light [class~="bg-violet-500/15"]{background-color:#EDE9FE!important;border-color:#DDD6FE!important;color:#5B21B6!important}
        html.light [class~="bg-[#06B6D4]/15"]{background-color:#CFFAFE!important;border-color:#A5F3FC!important;color:#155E75!important}
        html.light [class~="bg-[#8B5CF6]"],html.light [class~="bg-violet-600"],html.light [class~="bg-purple-600"]{background-color:#7C3AED!important}
        html.light [class~="bg-[#06B6D4]"],html.light [class~="bg-cyan-600"]{background-color:#0891B2!important}
        html.light [class~="text-slate-100"],html.light [class~="text-slate-200"],html.light [class~="text-slate-300"],html.light [class~="text-white"]:not(button):not(svg){color:#0F172A!important}
        html.light [class~="bg-[#8B5CF6]"][class~="bg-[#8B5CF6]"],html.light [class~="bg-[#8B5CF6]"][class~="bg-[#8B5CF6]"] *,html.light [class~="bg-violet-600"][class~="bg-violet-600"],html.light [class~="bg-violet-600"][class~="bg-violet-600"] *,html.light [class~="bg-purple-600"][class~="bg-purple-600"],html.light [class~="bg-purple-600"][class~="bg-purple-600"] *,html.light [class~="bg-cyan-600"][class~="bg-cyan-600"],html.light [class~="bg-cyan-600"][class~="bg-cyan-600"] *,html.light [class~="bg-[#06B6D4]"][class~="bg-[#06B6D4]"],html.light [class~="bg-[#06B6D4]"][class~="bg-[#06B6D4]"] *,html.light [class~="bg-gradient-to-r"][class~="from-[#8B5CF6]"][class~="from-[#8B5CF6]"]{color:#FFFFFF!important}
        html.light [class~="text-slate-400"],html.light [class~="text-slate-500"]{color:#475569!important}
        html.light input,html.light textarea,html.light select{background-color:#FFFFFF!important;border-color:#CBD5E1!important;color:#0F172A!important}
        html.light input::placeholder,html.light textarea::placeholder{color:#64748B!important}
        html.light .pointer-events-none{display:none!important}
        html.light .theme-moon{color:#4C1D95!important}
    </style>
    <title>@yield('title', 'RITME — Find Your Balance in a Digital World')</title>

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
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-[#0F111A] text-slate-100 font-sans antialiased selection:bg-[#8B5CF6]/30 selection:text-white">
    <button type="button" data-theme-toggle onclick="window.toggleRitmeTheme()" aria-label="Beralih ke mode terang" title="Beralih ke mode terang" class="fixed right-4 top-4 z-50 h-10 w-10 flex items-center justify-center rounded-xl border border-[#252A3D] bg-[#181B28] text-slate-200 shadow transition hover:border-[#06B6D4]/50">
        <svg class="theme-sun h-5 w-5 text-amber-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
        <svg class="theme-moon hidden h-5 w-5 text-violet-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/></svg>
    </button>
    <div class="relative min-h-screen flex flex-col justify-center py-10 px-4 sm:px-6 lg:px-8 overflow-hidden">
        <!-- Ambient Bento Glow -->
        <div class="pointer-events-none fixed inset-0 overflow-hidden">
            <div class="absolute -top-40 -left-32 h-96 w-96 rounded-full bg-[#8B5CF6]/15 blur-3xl"></div>
            <div class="absolute -bottom-40 -right-32 h-96 w-96 rounded-full bg-[#06B6D4]/15 blur-3xl"></div>
        </div>

        <div class="relative z-10 w-full max-w-5xl mx-auto">
            @yield('content')
        </div>
    </div>
    <script>
        window.ritmeTheme=()=>document.documentElement.classList.contains('light')?'light':'dark';
        window.toggleRitmeTheme=function(){const next=window.ritmeTheme()==='dark'?'light':'dark';document.documentElement.classList.remove('dark','light');document.documentElement.classList.add(next);localStorage.setItem('ritme-theme',next);window.dispatchEvent(new CustomEvent('ritme-theme-change',{detail:{theme:next}}));};
        window.addEventListener('ritme-theme-change',function(e){const light=e.detail.theme==='light';document.querySelectorAll('.theme-sun').forEach(x=>x.classList.toggle('hidden',light));document.querySelectorAll('.theme-moon').forEach(x=>x.classList.toggle('hidden',!light));document.querySelectorAll('[data-theme-toggle]').forEach(x=>{const label=light?'Beralih ke mode gelap':'Beralih ke mode terang';x.setAttribute('aria-label',label);x.setAttribute('title',label);});});
        document.addEventListener('DOMContentLoaded',()=>window.dispatchEvent(new CustomEvent('ritme-theme-change',{detail:{theme:window.ritmeTheme()}})));
    </script>
</body>
</html>
