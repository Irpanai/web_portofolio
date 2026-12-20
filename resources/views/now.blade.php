<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Now & Changelog | {{ $data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR' }}</title>
    @include('partials.seo-meta', ['pageTitle' => 'Now | ' . ($data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR'), 'pageDescription' => 'Current focus, active builds, and recent portfolio changelog.'])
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
        html[lang="id"] ul.lang-id { display: block; }
    </style>
</head>
<body class="min-h-screen relative overflow-x-hidden dark:bg-[#080808] bg-zinc-50 dark:text-white text-zinc-900 transition-colors duration-300">
    <div class="fixed inset-0 dark:bg-grid-dark bg-grid-light z-0 pointer-events-none"></div>
    <div class="fixed inset-0 z-0 pointer-events-none dark:bg-[#080808]/80 bg-zinc-50/75"></div>
    @include('partials.ambient-light')
    @include('partials.navbar', ['activePage' => 'now', 'data' => $data])
    @include('partials.command-palette', ['data' => $data])

    <main class="relative z-10 w-full max-w-[1800px] px-5 md:px-8 xl:px-12 mx-auto pt-4 pb-8">
        <div class="h-20 lg:h-24"></div>
        <div class="mb-10">
            <div class="font-mono text-[10px] text-emerald-500 tracking-widest uppercase mb-2">ARCH.NOW // UPDATED {{ $nowData['updated_at'] ?? date('Y-m-d') }}</div>
            <h1 class="text-4xl md:text-5xl font-bold tracking-tight uppercase">
                <span class="lang-en">What I'm Doing Now</span>
                <span class="lang-id">Fokus &amp; Aktivitas Saat Ini</span>
            </h1>
            <p class="font-mono text-xs text-zinc-500 mt-3 uppercase tracking-widest">
                BASE: {{ $nowData['location'] ?? 'Banjarmasin, Indonesia' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Current Focus -->
            <section class="dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-2xl p-6 md:p-8 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)]">
                <div class="font-mono text-[10px] text-emerald-500 tracking-widest uppercase mb-4">01 // CURRENT FOCUS</div>
                <ul class="space-y-3 text-sm dark:text-zinc-300 text-zinc-700 leading-relaxed lang-en">
                    @foreach($nowData['focus_en'] ?? [] as $item)
                    <li class="flex gap-3"><span class="text-emerald-500 shrink-0">&rarr;</span><span>{{ $item }}</span></li>
                    @endforeach
                </ul>
                <ul class="space-y-3 text-sm dark:text-zinc-300 text-zinc-700 leading-relaxed lang-id">
                    @foreach($nowData['focus_id'] ?? ($nowData['focus_en'] ?? []) as $item)
                    <li class="flex gap-3"><span class="text-emerald-500 shrink-0">&rarr;</span><span>{{ $item }}</span></li>
                    @endforeach
                </ul>
            </section>

            <!-- Recent Changelog -->
            <section class="dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-2xl p-6 md:p-8 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)]">
                <div class="font-mono text-[10px] text-emerald-500 tracking-widest uppercase mb-4">02 // SYSTEM CHANGELOG</div>
                <div class="space-y-4">
                    @foreach($nowData['changelog'] ?? [] as $entry)
                    <div class="border-l-2 border-emerald-500/40 pl-4">
                        <div class="font-mono text-[10px] text-zinc-500">{{ $entry['date'] ?? '' }}</div>
                        <div class="text-sm font-medium mt-0.5">{{ $entry['title'] ?? '' }}</div>
                    </div>
                    @endforeach
                </div>
            </section>
        </div>

        @include('partials.footer', ['data' => $data])
    </main>
    @include('partials.mobile-sidebar', ['activePage' => 'now'])
    @include('partials.floating-widgets')
</body>
</html>
