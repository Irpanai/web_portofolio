<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Client Project Tracker | MIA Portfolio</title>
    @include('partials.seo-meta', ['seoTitle' => 'Client Project Tracker | MIA Portfolio', 'seoDescription' => 'Track live freelance project milestones, progress percentage, and delivery ETA.'])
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
    @include('partials.navbar', ['activePage' => 'track', 'data' => $data])
    @include('partials.command-palette', ['data' => $data])

    <main class="relative z-10 w-full max-w-[1800px] px-5 md:px-8 xl:px-12 mx-auto pt-4 pb-8">
        <div class="h-20 lg:h-24"></div>

        <div class="max-w-4xl mx-auto">
            <div class="dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-2xl p-6 md:p-10 mb-8 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)]">
                <div class="inline-flex items-center gap-2 font-mono text-[10px] uppercase tracking-widest px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/35 text-emerald-400 mb-4">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    MIA.TRACKER // CLIENT PROGRESS PORTAL
                </div>
                <h1 class="text-3xl md:text-5xl font-bold tracking-tight uppercase mb-3">
                    <span class="lang-en">Project Progress Tracker</span>
                    <span class="lang-id">Lacak Progres Proyek Klien</span>
                </h1>
                <p class="dark:text-zinc-400 text-zinc-600 text-sm md:text-base mb-6">
                    <span class="lang-en">Enter your unique tracking code to view real-time development milestones, completion percentage, and delivery ETA.</span>
                    <span class="lang-id">Masukkan kode pelacakan unik Anda untuk memantau milestone pengerjaan, persentase progres, dan estimasi selesai secara real-time.</span>
                </p>

                <form method="GET" action="{{ route('track.show') }}" class="flex flex-col sm:flex-row gap-3">
                    <input type="text" name="code" value="{{ $lookupCode ?? '' }}" placeholder="e.g. MIA-2026-01" required class="flex-1 dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-[#222] border-zinc-200 rounded-xl px-4 py-3 font-mono text-sm uppercase focus:outline-none focus:border-emerald-500/60">
                    <button type="submit" class="px-6 py-3 rounded-xl dark:bg-emerald-500/20 bg-emerald-500/15 border border-emerald-500/40 dark:text-emerald-300 text-emerald-700 font-bold text-sm hover:bg-emerald-500/30 transition-all cursor-pointer">
                        Track Project &rarr;
                    </button>
                </form>
            </div>

            @if(!empty($lookupCode) && !$trackedProject)
                <div class="dark:bg-[#121212]/90 bg-white/90 border border-red-500/30 rounded-2xl p-6 text-center font-mono text-xs text-red-400">
                    Tracking code <span class="font-bold">{{ $lookupCode }}</span> was not found. Please double-check your code or contact {{ $data['contact_email'] ?? 'admin' }}.
                </div>
            @elseif($trackedProject)
                @php
                    $milestones = is_array($trackedProject->milestones_json) ? $trackedProject->milestones_json : [];
                @endphp
                <div class="dark:bg-[#121212]/90 bg-white/90 border dark:border-emerald-500/30 border-emerald-500/25 rounded-2xl p-6 md:p-10 space-y-6 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)]">
                    <div class="flex flex-wrap items-start justify-between gap-4 pb-5 border-b dark:border-white/10 border-black/10">
                        <div>
                            <div class="font-mono text-[10px] text-emerald-400 uppercase tracking-widest mb-1">
                                CODE: {{ $trackedProject->tracking_code }} · CLIENT: {{ $trackedProject->client_name }}
                            </div>
                            <h2 class="text-2xl md:text-3xl font-bold dark:text-white text-black">{{ $trackedProject->project_title }}</h2>
                        </div>
                        <span class="font-mono text-xs uppercase px-3 py-1.5 rounded-full bg-emerald-500/15 border border-emerald-500/35 text-emerald-400">
                            {{ strtoupper(str_replace('_', ' ', $trackedProject->status)) }}
                        </span>
                    </div>

                    <div>
                        <div class="flex items-center justify-between font-mono text-xs mb-2">
                            <span class="text-zinc-400">CURRENT PHASE: <strong class="dark:text-white text-black">{{ $trackedProject->current_phase ?: 'Development' }}</strong></span>
                            <span class="text-emerald-400 font-bold">{{ $trackedProject->progress }}%</span>
                        </div>
                        <div class="w-full h-3 rounded-full dark:bg-zinc-900 bg-zinc-200 overflow-hidden">
                            <div class="h-full bg-emerald-500 rounded-full transition-all duration-500" style="width: {{ max(0, min(100, (int) $trackedProject->progress)) }}%;"></div>
                        </div>
                    </div>

                    @if(count($milestones) > 0)
                        <div>
                            <div class="font-mono text-[10px] text-zinc-500 uppercase tracking-widest mb-3">MILESTONE CHECKLIST</div>
                            <div class="space-y-2.5">
                                @foreach($milestones as $ms)
                                    @php $done = ($ms['done'] ?? false) === true; @endphp
                                    <div class="flex items-center justify-between gap-3 dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-white/10 border-black/10 rounded-xl px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <span class="w-5 h-5 rounded-full flex items-center justify-center text-[11px] font-mono {{ $done ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/40' : 'dark:bg-white/5 bg-black/5 text-zinc-500 border dark:border-white/10 border-black/10' }}">
                                                {{ $done ? '✓' : '·' }}
                                            </span>
                                            <span class="text-sm {{ $done ? 'dark:text-white text-black font-medium' : 'dark:text-zinc-400 text-zinc-600' }}">{{ $ms['title'] ?? '' }}</span>
                                        </div>
                                        <span class="font-mono text-[10px] {{ $done ? 'text-emerald-400' : 'text-zinc-500' }}">{{ $done ? 'COMPLETED' : 'PENDING' }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if(!empty($trackedProject->notes))
                        <div class="dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-white/10 border-black/10 rounded-xl p-4">
                            <div class="font-mono text-[10px] text-emerald-400 uppercase tracking-widest mb-1">LATEST ENGINEER NOTE</div>
                            <p class="text-sm dark:text-zinc-300 text-zinc-700 leading-relaxed">{{ $trackedProject->notes }}</p>
                        </div>
                    @endif

                    <div class="pt-4 border-t dark:border-white/10 border-black/10 flex flex-wrap items-center justify-between gap-3 font-mono text-xs text-zinc-500">
                        <span>ESTIMATED DELIVERY: <strong class="dark:text-zinc-200 text-zinc-800">{{ $trackedProject->eta_date ?: 'TBA' }}</strong></span>
                        <span>LAST UPDATED: {{ $trackedProject->updated_at?->diffForHumans() }}</span>
                    </div>
                </div>
            @endif
        </div>

        @include('partials.footer', ['data' => $data])
    </main>

    @include('partials.mobile-sidebar', ['activePage' => 'track'])
    @include('partials.floating-widgets', ['data' => $data])
</body>
</html>
