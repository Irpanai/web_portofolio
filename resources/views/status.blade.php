<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>System Status &amp; Telemetry | MIA Portfolio</title>
    @include('partials.seo-meta', ['seoTitle' => 'System Status | MIA Portfolio', 'seoDescription' => 'Live health telemetry for web server, TiDB Cloud database, cache engine, and AI integrations.'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.theme-lang-init')
    <style>
        body { font-family: 'Instrument Sans', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        .bg-grid-dark { background-image: linear-gradient(to right, #1f1f1f 1px, transparent 1px), linear-gradient(to bottom, #1f1f1f 1px, transparent 1px); background-size: 40px 40px; }
        .bg-grid-light { background-image: linear-gradient(to right, #e5e5e5 1px, transparent 1px), linear-gradient(to bottom, #e5e5e5 1px, transparent 1px); background-size: 40px 40px; }
        .lang-id { display: none; }
        html[lang="id"] .lang-en { display: none; }
        html[lang="id"] .lang-id { display: inline; }
    </style>
</head>
<body class="min-h-screen relative overflow-x-hidden dark:bg-[#080808] bg-zinc-50 dark:text-white text-zinc-900 transition-colors duration-300">
    <div class="fixed inset-0 dark:bg-grid-dark bg-grid-light z-0 pointer-events-none"></div>
    <div class="fixed inset-0 z-0 pointer-events-none dark:bg-[#080808]/80 bg-zinc-50/75"></div>
    @include('partials.ambient-light')
    @include('partials.navbar', ['activePage' => 'status', 'data' => $data])
    @include('partials.command-palette', ['data' => $data])

    <main class="relative z-10 w-full max-w-[1800px] px-5 md:px-8 xl:px-12 mx-auto pt-4 pb-8">
        <div class="h-20 lg:h-24"></div>

        <div class="dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-2xl p-6 md:p-10 mb-8 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)]">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-2 font-mono text-[10px] uppercase tracking-widest px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/35 text-emerald-400 mb-3">
                        <span class="w-1.5 h-1.5 rounded-full {{ $health['db_ok'] ? 'bg-emerald-400 animate-pulse' : 'bg-red-400' }}"></span>
                        MIA.TELEMETRY // LIVE SYSTEM HEALTH
                    </div>
                    <h1 class="text-3xl md:text-5xl font-bold tracking-tight uppercase">
                        <span class="lang-en">{{ $health['db_ok'] ? 'All Systems Operational' : 'Degraded Service' }}</span>
                        <span class="lang-id">{{ $health['db_ok'] ? 'Semua Sistem Berjalan Normal' : 'Gangguan Layanan Terdeteksi' }}</span>
                    </h1>
                </div>
                <div class="flex items-center gap-3">
                    <button type="button" onclick="window.location.reload()" class="font-mono text-xs uppercase tracking-wider px-4 py-2.5 rounded-full dark:bg-emerald-500/15 bg-emerald-500/10 border border-emerald-500/35 dark:text-emerald-300 text-emerald-700 hover:bg-emerald-500/25 transition-all cursor-pointer">
                        &#8635; Refresh Probe
                    </button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">
            @foreach($health['services'] as $svc)
                <div class="interactive-card dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-2xl p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="font-mono text-[10px] uppercase tracking-widest text-zinc-500">{{ $svc['category'] }}</span>
                            <span class="font-mono text-[10px] px-2.5 py-0.5 rounded-full {{ $svc['ok'] ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'bg-amber-500/15 text-amber-400 border border-amber-500/30' }}">
                                {{ $svc['status'] }}
                            </span>
                        </div>
                        <h2 class="text-lg font-bold dark:text-white text-black mb-1">{{ $svc['name'] }}</h2>
                        <p class="text-xs dark:text-zinc-400 text-zinc-600 leading-relaxed">{{ $svc['detail'] }}</p>
                    </div>
                    <div class="mt-4 pt-3 border-t dark:border-white/10 border-black/10 flex items-center justify-between font-mono text-[11px]">
                        <span class="text-zinc-500">LATENCY / INFO</span>
                        <span class="text-emerald-400 font-semibold">{{ $svc['metric'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-2xl p-6 font-mono text-xs flex flex-wrap items-center justify-between gap-4">
            <span class="text-zinc-400">RUNTIME: PHP {{ $health['php_version'] }} · LARAVEL {{ $health['laravel_version'] }}</span>
            <span class="text-zinc-500">CHECKED AT: {{ $health['checked_at'] }}</span>
        </div>

        @include('partials.footer', ['data' => $data])
    </main>

    @include('partials.mobile-sidebar', ['activePage' => 'status'])
    @include('partials.floating-widgets', ['data' => $data])
</body>
</html>
