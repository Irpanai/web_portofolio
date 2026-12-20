<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR' }} | Life Journey & CV Timeline</title>
    @include('partials.seo-meta', [
        'data' => $data,
        'pageTitle' => ($data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR') . ' | Life Journey & CV Timeline',
        'pageDescription' => 'Interactive career and life journey timeline (2022–2026): SMKN 2 Banjarmasin, Politeknik Negeri Banjarmasin (GPA 3.90 Cum Laude), national awards, IoT research, and software engineering.'
    ])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }

        .bg-grid-dark {
            background-image: linear-gradient(to right, #1f1f1f 1px, transparent 1px), linear-gradient(to bottom, #1f1f1f 1px, transparent 1px);
            background-size: 40px 40px;
        }
        .bg-grid-light {
            background-image: linear-gradient(to right, #e5e5e5 1px, transparent 1px), linear-gradient(to bottom, #e5e5e5 1px, transparent 1px);
            background-size: 40px 40px;
        }

        .lang-id { display: none; }
        html[lang="id"] .lang-en { display: none; }
        html[lang="id"] .lang-id { display: inline; }

        .stop-dot {
            transition: background-color 0.35s ease, border-color 0.35s ease, color 0.35s ease, box-shadow 0.35s ease, transform 0.35s ease;
        }
        .stop-dot.is-active {
            background-color: #10b981;
            border-color: #6ee7b7;
            color: #052e16;
            box-shadow: 0 0 0 6px rgba(16, 185, 129, 0.2), 0 0 20px rgba(16, 185, 129, 0.45);
            transform: scale(1.08);
        }

        @keyframes blink-cursor {
            0%, 49% { opacity: 1; }
            50%, 100% { opacity: 0; }
        }
        .typing-cursor {
            animation: blink-cursor 0.9s infinite;
        }

        ::-webkit-scrollbar { width: 8px; }
        html.dark ::-webkit-scrollbar-track { background: #0a0a0a; }
        html.dark ::-webkit-scrollbar-thumb { background: #333; border-radius: 4px; }
        html.dark ::-webkit-scrollbar-thumb:hover { background: #444; }
        html:not(.dark) ::-webkit-scrollbar-track { background: #f0f0f0; }
        html:not(.dark) ::-webkit-scrollbar-thumb { background: #ccc; border-radius: 4px; }
        html:not(.dark) ::-webkit-scrollbar-thumb:hover { background: #999; }
    </style>
</head>
<body class="min-h-screen relative overflow-x-hidden dark:bg-[#080808] bg-zinc-50 dark:text-white text-zinc-900 transition-colors duration-300">
    <!-- Grid overlay fader + Lightweight Radial Ambient Glows (GPU-friendly) -->
    <div class="fixed inset-0 dark:bg-grid-dark bg-grid-light z-0 pointer-events-none"></div>
    <div class="fixed inset-0 z-0 pointer-events-none dark:bg-[#080808]/80 bg-zinc-50/75"></div>
    @include('partials.ambient-light')
    @include('partials.navbar', ['activePage' => 'journey', 'data' => $data])
    @include('partials.command-palette', ['data' => $data])

    <div class="relative z-10 w-full max-w-[1800px] px-5 md:px-8 xl:px-12 mx-auto pt-4 pb-8">

        <div class="h-20 lg:h-24"></div>

        <!-- Journey Hero & Winding Road Canvas -->
        <section class="relative rounded-2xl border dark:border-white/15 border-black/10 dark:bg-[#121212]/90 bg-white/90 overflow-hidden shadow-[inset_0_1px_0_rgba(255,255,255,0.06)] transition-colors duration-300">
            <!-- PCB Circuit & Architectural Blueprint Background SVG -->
            <svg class="absolute inset-0 w-full h-full opacity-[0.06] dark:opacity-[0.09] pointer-events-none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice" viewBox="0 0 1200 1600">
                <defs>
                    <pattern id="tech-dot-grid" width="32" height="32" patternUnits="userSpaceOnUse">
                        <circle cx="1.5" cy="1.5" r="1" fill="currentColor" class="dark:text-zinc-400 text-zinc-500" />
                    </pattern>
                </defs>
                <rect width="1200" height="1600" fill="url(#tech-dot-grid)" opacity="0.55" />

                <g fill="none" stroke="currentColor" stroke-width="1.25" class="dark:text-emerald-400 text-zinc-700">
                    <!-- Top-right circuit bus -->
                    <path d="M 760 80 H 960 L 1010 130 H 1180" />
                    <path d="M 820 110 H 945 L 995 160 H 1180" />
                    <circle cx="760" cy="80" r="3.5" fill="currentColor" />
                    <circle cx="820" cy="110" r="3.5" fill="currentColor" />

                    <!-- Left upper microchip & traces -->
                    <rect x="70" y="340" width="72" height="72" rx="6" stroke-width="1.5" />
                    <rect x="88" y="358" width="36" height="36" rx="3" />
                    <path d="M 70 360 H 20 M 70 376 H 0 M 70 392 H 25" />
                    <path d="M 142 360 H 240 L 285 405 H 360" />
                    <path d="M 142 388 H 220 L 265 433 H 330" />
                    <path d="M 106 340 V 260 L 146 220 V 180" />
                    <circle cx="360" cy="405" r="3.5" fill="currentColor" />
                    <circle cx="330" cy="433" r="3.5" fill="currentColor" />
                    <circle cx="146" cy="180" r="3.5" fill="currentColor" />

                    <!-- Right mid circuit traces -->
                    <path d="M 1200 540 H 1040 L 990 590 H 890" />
                    <path d="M 1200 568 H 1055 L 1005 618 H 920" />
                    <circle cx="890" cy="590" r="3.5" fill="currentColor" />
                    <circle cx="920" cy="618" r="3.5" fill="currentColor" />

                    <!-- Left lower circuit traces -->
                    <path d="M 0 920 H 170 L 220 970 H 310" />
                    <path d="M 0 948 H 155 L 205 998 H 280" />
                    <circle cx="310" cy="970" r="3.5" fill="currentColor" />
                    <circle cx="280" cy="998" r="3.5" fill="currentColor" />

                    <!-- Right lower microchip & traces -->
                    <rect x="1010" y="1140" width="64" height="64" rx="6" stroke-width="1.5" />
                    <rect x="1026" y="1156" width="32" height="32" rx="3" />
                    <path d="M 1010 1160 H 900 L 855 1115 H 790" />
                    <path d="M 1010 1184 H 915 L 870 1139 H 820" />
                    <path d="M 1074 1172 H 1200" />
                    <circle cx="790" cy="1115" r="3.5" fill="currentColor" />
                    <circle cx="820" cy="1139" r="3.5" fill="currentColor" />

                    <!-- Bottom left trace -->
                    <path d="M 60 1440 H 240 L 290 1390 H 370" />
                    <circle cx="60" cy="1440" r="3.5" fill="currentColor" />
                    <circle cx="370" cy="1390" r="3.5" fill="currentColor" />
                </g>

                <!-- Subtle Monospace System Labels -->
                <g fill="currentColor" font-family="JetBrains Mono, monospace" font-size="11" class="dark:text-zinc-400 text-zinc-600">
                    <text x="1040" y="118">BUS // 0x01</text>
                    <text x="80" y="434">MCU_ESP32</text>
                    <text x="900" y="578">IO_PORT_04</text>
                    <text x="200" y="958">SYS.SYNC</text>
                    <text x="1008" y="1224">CORE_V2.4</text>
                </g>
            </svg>

            <!-- Hero Header Inside Map -->
            <div class="relative z-10 px-6 sm:px-10 md:px-16 pt-12 md:pt-16 pb-10 flex flex-col lg:flex-row justify-between items-start lg:items-end gap-8 border-b dark:border-[#222] border-zinc-200">
                <div class="max-w-2xl" data-aos="fade-up" data-aos-delay="0">
                    <div class="inline-flex items-center gap-2 font-mono text-[11px] uppercase tracking-widest dark:text-emerald-400 text-emerald-600 mb-4">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="lang-en">CURRICULUM VITAE // LIFE JOURNEY 2022–2026</span>
                        <span class="lang-id">CURRICULUM VITAE // PERJALANAN HIDUP 2022–2026</span>
                    </div>
                    <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold tracking-tight leading-[1.06] dark:text-white text-black uppercase">
                        <span class="lang-en">Where every step led<br><span class="dark:text-zinc-400 text-zinc-500">to Software Engineering.</span></span>
                        <span class="lang-id">Setiap langkah menuju<br><span class="dark:text-zinc-400 text-zinc-500">Software Engineering.</span></span>
                    </h1>
                    <div class="font-mono text-xs sm:text-sm dark:text-emerald-400 text-emerald-600 mt-4 flex items-center gap-2 min-h-[1.5em]">
                        <span class="dark:text-zinc-500 text-zinc-400">$</span>
                        <span id="journey-typed-cmd">git log --oneline --career 2022..2026</span><span class="typing-cursor inline-block w-[2px] h-[1.05em] bg-emerald-500 align-middle"></span>
                    </div>
                </div>

                <div class="max-w-md flex flex-col gap-5" data-aos="fade-up" data-aos-delay="150">
                    <p class="text-sm md:text-base dark:text-zinc-400 text-zinc-600 leading-relaxed">
                        <span class="lang-en">Six milestones, starting from Banjarmasin. Scroll down the data bus to follow my academic foundation, national awards, applied IoT research, and production engineering work.</span>
                        <span class="lang-id">Enam tonggak perjalanan, dimulai dari Banjarmasin. Gulir ke bawah mengikuti jalur untuk melihat pendidikan, prestasi nasional, riset IoT terapan, hingga pengalaman kerja profesional.</span>
                    </p>
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('cv.download') }}" class="backdrop-blur-md dark:bg-emerald-500/20 bg-emerald-500/15 border border-emerald-500/40 dark:text-emerald-300 text-emerald-700 hover:bg-emerald-500/30 font-semibold text-xs px-5 py-3 rounded-xl inline-flex items-center gap-2 transition-all shadow-lg shadow-emerald-500/10">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                            <span class="lang-en">Download PDF CV</span>
                            <span class="lang-id">Unduh CV PDF</span>
                        </a>
                        <a href="/" class="backdrop-blur-md dark:bg-white/[0.06] bg-black/[0.04] border dark:border-white/15 border-black/10 dark:hover:bg-white/[0.12] hover:bg-black/[0.08] dark:text-white text-zinc-800 font-semibold text-xs px-5 py-3 rounded-xl inline-flex items-center gap-2 transition-all">
                            <span>&larr;</span>
                            <span class="lang-en">Back to Portfolio</span>
                            <span class="lang-id">Kembali ke Portofolio</span>
                        </a>
                    </div>
                </div>
            </div>

            @php
                $defaultIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>';
                $milestones = $data['journeys'] ?? [];
            @endphp

            <!-- Winding Road Timeline Container -->
            <div id="road-timeline" class="relative z-10 px-4 sm:px-8 md:px-14 py-14 md:py-20">

                <!-- Desktop Dynamic Winding Circuit/Road SVG -->
                <svg id="road-svg" class="hidden lg:block absolute inset-0 w-full h-full pointer-events-none z-0" aria-hidden="true">
                    <defs>
                        <filter id="glow-emerald" x="-40%" y="-40%" width="180%" height="180%">
                            <feGaussianBlur stdDeviation="4" result="blur" />
                            <feMerge>
                                <feMergeNode in="blur" />
                                <feMergeNode in="SourceGraphic" />
                            </feMerge>
                        </filter>
                    </defs>
                    <!-- Outer track border -->
                    <path id="road-border" fill="none" class="dark:stroke-[#262626] stroke-zinc-300" stroke-width="38" stroke-linecap="round" />
                    <!-- Track base -->
                    <path id="road-asphalt" fill="none" class="dark:stroke-[#0a0a0a] stroke-zinc-100" stroke-width="32" stroke-linecap="round" />
                    <!-- Center dashed markings -->
                    <path id="road-dashes" fill="none" class="dark:stroke-zinc-700 stroke-zinc-400/70" stroke-width="2" stroke-dasharray="10 12" stroke-linecap="round" />
                    <!-- Scroll progress emerald data-stream line -->
                    <path id="road-progress" fill="none" stroke="#10b981" stroke-width="4" stroke-linecap="round" filter="url(#glow-emerald)" />
                    <!-- Moving Programmer Code-Packet / Terminal Cursor -->
                    <g id="road-traveler" style="opacity: 0;">
                        <!-- Pulsing radar ring -->
                        <circle r="16" fill="none" stroke="#10b981" stroke-width="1.5" opacity="0.6">
                            <animate attributeName="r" values="14;24;14" dur="1.8s" repeatCount="indefinite" />
                            <animate attributeName="opacity" values="0.7;0;0.7" dur="1.8s" repeatCount="indefinite" />
                        </circle>
                        <circle r="16" fill="rgba(16, 185, 129, 0.14)" />
                        <!-- Directional arrow wrapper rotated along path -->
                        <g id="road-traveler-dir">
                            <polygon points="20,0 13,-4.5 13,4.5" fill="#10b981" />
                        </g>
                        <!-- Upright terminal </> chip -->
                        <rect x="-14" y="-10" width="28" height="20" rx="6" fill="#09090b" stroke="#10b981" stroke-width="2" />
                        <text x="0" y="3.5" text-anchor="middle" fill="#34d399" font-family="JetBrains Mono, monospace" font-size="9.5" font-weight="700">&lt;/&gt;</text>
                    </g>
                </svg>

                <!-- Mobile Vertical Rail -->
                <div class="lg:hidden absolute left-9 top-20 bottom-20 w-1.5 dark:bg-zinc-800 bg-zinc-200 rounded-full overflow-hidden z-0">
                    <div id="mobile-road-progress" class="w-full bg-emerald-500 rounded-full transition-all duration-150" style="height: 0%;"></div>
                </div>

                <!-- Start Node -->
                <div class="relative z-10 flex items-center justify-start lg:justify-center mb-12 lg:mb-16 pl-3 lg:pl-0">
                    <div id="road-start-anchor" class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-full dark:bg-[#121212] bg-white border-4 dark:border-white border-black shadow-lg ring-4 ring-emerald-500/20 flex items-center justify-center shrink-0">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        </div>
                        <span class="font-mono text-xs sm:text-sm font-medium dark:text-zinc-300 text-zinc-700 tracking-wide">
                            <span class="lang-en">INIT // Banjarmasin · 2022</span>
                            <span class="lang-id">MULAI // Banjarmasin · 2022</span>
                        </span>
                    </div>
                </div>

                <!-- Stops List -->
                <div class="relative z-10 flex flex-col gap-12 lg:gap-16">
                    @foreach($milestones as $stop)
                        @php $isRight = $stop['side'] === 'right'; @endphp

                        <div class="relative grid grid-cols-1 lg:grid-cols-12 items-center gap-6 lg:gap-0 min-h-[210px]">
                            @if($isRight)
                                <!-- Left Side: Opposite Callout (Desktop) -->
                                <div class="hidden lg:flex lg:col-span-5 justify-end pr-10" data-aos="fade-right" data-aos-delay="150">
                                    <div class="inline-flex items-center gap-2.5 px-3.5 py-2 rounded-full dark:bg-[#1a1a1a] bg-zinc-100 border dark:border-[#2a2a2a] border-zinc-200 text-xs dark:text-zinc-300 text-zinc-600 font-mono">
                                        <span class="lang-en">{{ $stop['callout_en'] }}</span>
                                        <span class="lang-id">{{ $stop['callout_id'] }}</span>
                                        <span class="w-6 h-6 rounded-full dark:bg-[#222] bg-white border dark:border-[#333] border-zinc-200 flex items-center justify-center text-emerald-500">
                                            {!! $stop['icon'] ?: $defaultIcon !!}
                                        </span>
                                    </div>
                                </div>

                                <!-- Center Road Node -->
                                <div class="lg:col-span-2 flex items-center justify-start lg:justify-center pl-2 lg:pl-0 relative">
                                    <div class="stop-anchor relative z-20 flex items-center justify-center {{ $isRight ? 'lg:-translate-x-10' : 'lg:translate-x-10' }}" data-stop="{{ $stop['num'] }}">
                                        <div class="stop-dot w-9 h-9 rounded-full dark:bg-[#1a1a1a] bg-white border-2 dark:border-[#333] border-zinc-300 flex items-center justify-center font-mono text-xs font-bold dark:text-zinc-300 text-zinc-700 shadow-md">
                                            {{ $stop['num'] }}
                                        </div>
                                        <!-- Dotted connector to card (Desktop) -->
                                        <div class="hidden lg:block absolute left-full top-1/2 -translate-y-1/2 w-24 border-t-2 border-dashed dark:border-emerald-500/40 border-emerald-500/60 pointer-events-none"></div>
                                    </div>
                                </div>

                                <!-- Right Side: Milestone Card -->
                                <div class="lg:col-span-5 pl-14 lg:pl-2" data-aos="fade-left" data-aos-delay="50">
                                    @include('partials.journey-card', ['stop' => $stop])
                                </div>
                            @else
                                <!-- Left Side: Milestone Card (Desktop) -->
                                <div class="lg:col-span-5 order-2 lg:order-1 pl-14 lg:pl-0 lg:pr-2" data-aos="fade-right" data-aos-delay="50">
                                    @include('partials.journey-card', ['stop' => $stop])
                                </div>

                                <!-- Center Road Node -->
                                <div class="lg:col-span-2 order-1 lg:order-2 flex items-center justify-start lg:justify-center pl-2 lg:pl-0 relative">
                                    <div class="stop-anchor relative z-20 flex items-center justify-center lg:translate-x-10" data-stop="{{ $stop['num'] }}">
                                        <!-- Dotted connector to card (Desktop) -->
                                        <div class="hidden lg:block absolute right-full top-1/2 -translate-y-1/2 w-24 border-t-2 border-dashed dark:border-emerald-500/40 border-emerald-500/60 pointer-events-none"></div>
                                        <div class="stop-dot w-9 h-9 rounded-full dark:bg-[#1a1a1a] bg-white border-2 dark:border-[#333] border-zinc-300 flex items-center justify-center font-mono text-xs font-bold dark:text-zinc-300 text-zinc-700 shadow-md">
                                            {{ $stop['num'] }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Side: Opposite Callout (Desktop) -->
                                <div class="hidden lg:flex lg:col-span-5 order-3 justify-start pl-10" data-aos="fade-left" data-aos-delay="150">
                                    <div class="inline-flex items-center gap-2.5 px-3.5 py-2 rounded-full dark:bg-[#1a1a1a] bg-zinc-100 border dark:border-[#2a2a2a] border-zinc-200 text-xs dark:text-zinc-300 text-zinc-600 font-mono">
                                        <span class="w-6 h-6 rounded-full dark:bg-[#222] bg-white border dark:border-[#333] border-zinc-200 flex items-center justify-center text-emerald-500">
                                            {!! $stop['icon'] ?: $defaultIcon !!}
                                        </span>
                                        <span class="lang-en">{{ $stop['callout_en'] }}</span>
                                        <span class="lang-id">{{ $stop['callout_id'] }}</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <!-- End Node -->
                <div class="relative z-10 flex items-center justify-start lg:justify-center mt-14 lg:mt-20 pl-3 lg:pl-0">
                    <div id="road-end-anchor" class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-full dark:bg-[#1a1a1a] bg-zinc-100 border-2 dark:border-[#333] border-zinc-400 flex items-center justify-center shrink-0">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        </div>
                        <a href="/#contact" class="font-mono text-xs sm:text-sm font-semibold dark:text-zinc-200 text-zinc-800 hover:text-emerald-500 dark:hover:text-emerald-400 transition-colors inline-flex items-center gap-2">
                            <span class="lang-en">NEXT_COMMIT // Let's build together &rarr;</span>
                            <span class="lang-id">KOMIT_BERIKUTNYA // Mari berkolaborasi &rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Certifications & Academic Summary (Synced with CMS) -->
        <section class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach(($data['services'] ?? []) as $index => $cert)
                <div class="interactive-card dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-2xl p-6 flex flex-col justify-between shadow-[inset_0_1px_0_rgba(255,255,255,0.06)]" data-aos="fade-up" data-aos-delay="{{ $index * 120 }}">
                    <div>
                        <div class="flex justify-between items-center font-mono text-[10px] text-zinc-500 uppercase tracking-widest mb-4">
                            <span>{{ $cert['authority'] ?? 'BNSP' }}</span>
                            <span class="dark:text-emerald-400 text-emerald-600 font-bold">{{ $cert['year'] ?? '2026' }}</span>
                        </div>
                        <h3 class="text-lg font-bold dark:text-white text-black mb-2">
                            <span class="lang-en">{{ $cert['title_en'] }}</span>
                            <span class="lang-id">{{ $cert['title_id'] ?? $cert['title_en'] }}</span>
                        </h3>
                        <p class="text-xs dark:text-zinc-400 text-zinc-600 leading-relaxed mb-4">
                            <span class="lang-en">{{ $cert['description_en'] }}</span>
                            <span class="lang-id">{{ $cert['description_id'] ?? $cert['description_en'] }}</span>
                        </p>
                    </div>
                    <div class="pt-4 border-t dark:border-[#222] border-zinc-100 flex justify-between items-center font-mono text-[10px] uppercase tracking-widest">
                        <span class="dark:text-zinc-500 text-zinc-400">{{ $cert['tag'] ?? 'CERTIFIED' }}</span>
                        <span class="text-emerald-500 font-bold">{{ $cert['status'] ?? 'VERIFIED' }}</span>
                    </div>
                </div>
            @endforeach
        </section>

        @include('partials.footer', ['data' => $data])
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div id="mobile-sidebar" class="fixed inset-0 z-[60] transform translate-x-full transition-transform duration-300 lg:hidden" style="visibility: hidden;">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="toggleMobileMenu()"></div>
        <div class="absolute top-0 right-0 w-64 h-full dark:bg-[#0a0a0a] bg-white border-l dark:border-[#222] border-zinc-200 shadow-2xl flex flex-col p-6">
            <div class="flex justify-between items-center mb-10">
                <div class="font-bold tracking-widest uppercase text-sm dark:text-white text-black">MENU</div>
                <button onclick="toggleMobileMenu()" class="dark:bg-[#1a1a1a] bg-zinc-100 border dark:border-[#333] border-zinc-200 dark:text-white text-black w-8 h-8 rounded-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <div class="flex flex-col gap-4 text-base font-medium">
                <a href="/#about" class="dark:text-zinc-300 text-zinc-700 border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">About</span><span class="lang-id">Tentang</span></a>
                <a href="/#skills" class="dark:text-zinc-300 text-zinc-700 border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Skills</span><span class="lang-id">Keahlian</span></a>
                <a href="/#experience" class="dark:text-zinc-300 text-zinc-700 border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Experience</span><span class="lang-id">Pengalaman</span></a>
                <a href="/#portfolio" class="dark:text-zinc-300 text-zinc-700 border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Portfolio</span><span class="lang-id">Portofolio</span></a>
                <a href="/#contact" class="dark:text-zinc-300 text-zinc-700 border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Contact</span><span class="lang-id">Kontak</span></a>
                <a href="{{ route('journey') }}" class="dark:text-white text-black font-semibold border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Journey</span><span class="lang-id">Perjalanan</span></a>
                <a href="{{ route('notes.index') }}" class="dark:text-zinc-300 text-zinc-700 border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Notes</span><span class="lang-id">Catatan</span></a>
                <a href="{{ route('book.show') }}" class="dark:text-emerald-400 text-emerald-600 font-semibold border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Schedule</span><span class="lang-id">Jadwal</span></a>
                <a href="{{ route('certificates.index') }}" class="dark:text-zinc-300 text-zinc-700 border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Certificates</span><span class="lang-id">Sertifikat</span></a>
                <a href="{{ route('card.show') }}" class="dark:text-zinc-300 text-zinc-700 border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Digital Card</span><span class="lang-id">Kartu Digital</span></a>
                <a href="{{ route('cv.view') }}" target="_blank" class="dark:text-emerald-400 text-emerald-600 font-semibold pb-3"><span class="lang-en">View CV (PDF) &nearr;</span><span class="lang-id">Lihat CV (PDF) &nearr;</span></a>
            </div>
            <div class="mt-auto flex flex-col gap-4">
                <div class="dark:bg-[#1a1a1a] bg-zinc-100 border dark:border-[#333] border-zinc-200 rounded-full p-1 flex justify-between text-xs font-mono cursor-pointer" onclick="toggleLang()">
                    <span id="lang-en-sidebar-btn" class="dark:bg-white bg-black dark:text-black text-white px-6 py-2.5 rounded-full font-bold w-1/2 text-center">EN</span>
                    <span id="lang-id-sidebar-btn" class="dark:text-zinc-400 text-zinc-500 px-6 py-2.5 rounded-full w-1/2 text-center">ID</span>
                </div>
                <a href="/dashboard" class="dark:bg-white bg-black dark:text-black text-white px-4 py-3 rounded-full text-center font-bold text-xs uppercase tracking-widest">CMS PANEL</a>
            </div>
        </div>
    </div>

    <script>
        function toggleMobileMenu() {
            const sidebar = document.getElementById('mobile-sidebar');
            if (sidebar.classList.contains('translate-x-full')) {
                sidebar.style.visibility = 'visible';
                sidebar.classList.remove('translate-x-full');
            } else {
                sidebar.classList.add('translate-x-full');
                setTimeout(() => { sidebar.style.visibility = 'hidden'; }, 300);
            }
        }

        // Dynamic Winding Road SVG Path + Scroll-driven Progress & Traveler
        (function () {
            const timeline = document.getElementById('road-timeline');
            const svg = document.getElementById('road-svg');
            const roadBorder = document.getElementById('road-border');
            const roadAsphalt = document.getElementById('road-asphalt');
            const roadDashes = document.getElementById('road-dashes');
            const roadProgress = document.getElementById('road-progress');
            const traveler = document.getElementById('road-traveler');
            const mobileProgress = document.getElementById('mobile-road-progress');

            let totalLength = 0;
            let stopPoints = [];

            function buildRoadPath() {
                if (!timeline || !svg) return;

                const rect = timeline.getBoundingClientRect();
                const startDot = document.querySelector('#road-start-anchor > div');
                const endDot = document.querySelector('#road-end-anchor > div');
                const anchors = Array.from(document.querySelectorAll('.stop-anchor'));

                const points = [];
                if (startDot) {
                    const r = startDot.getBoundingClientRect();
                    points.push({ x: r.left + r.width / 2 - rect.left, y: r.top + r.height / 2 - rect.top, el: null });
                }

                stopPoints = [];
                anchors.forEach((anchor) => {
                    const dot = anchor.querySelector('.stop-dot');
                    if (!dot) return;
                    const r = dot.getBoundingClientRect();
                    const pt = { x: r.left + r.width / 2 - rect.left, y: r.top + r.height / 2 - rect.top, el: dot };
                    points.push(pt);
                    stopPoints.push(pt);
                });

                if (endDot) {
                    const r = endDot.getBoundingClientRect();
                    points.push({ x: r.left + r.width / 2 - rect.left, y: r.top + r.height / 2 - rect.top, el: null });
                }

                if (points.length < 2) return;

                // Build smooth vertical S-curve connecting all points
                let d = `M ${points[0].x.toFixed(1)} ${points[0].y.toFixed(1)}`;
                for (let i = 0; i < points.length - 1; i++) {
                    const p0 = points[i];
                    const p1 = points[i + 1];
                    const dy = (p1.y - p0.y) * 0.52;
                    d += ` C ${p0.x.toFixed(1)} ${(p0.y + dy).toFixed(1)}, ${p1.x.toFixed(1)} ${(p1.y - dy).toFixed(1)}, ${p1.x.toFixed(1)} ${p1.y.toFixed(1)}`;
                }

                [roadBorder, roadAsphalt, roadDashes, roadProgress].forEach((p) => p.setAttribute('d', d));
                totalLength = roadProgress.getTotalLength();
                roadProgress.style.strokeDasharray = `${totalLength}`;

                updateScroll();
            }

            function updateScroll() {
                if (!timeline) return;
                const rect = timeline.getBoundingClientRect();
                const viewH = window.innerHeight;

                // Progress from 0 when timeline top hits 65% viewport to 1 when timeline bottom hits 65% viewport
                const startY = viewH * 0.65;
                const rawProgress = (startY - rect.top) / Math.max(rect.height - 120, 1);
                const progress = Math.max(0, Math.min(1, rawProgress));

                if (mobileProgress) {
                    mobileProgress.style.height = `${(progress * 100).toFixed(1)}%`;
                }

                if (window.innerWidth >= 1024 && totalLength > 0) {
                    const drawLen = totalLength * progress;
                    roadProgress.style.strokeDashoffset = `${totalLength - drawLen}`;

                    const pt = roadProgress.getPointAtLength(drawLen);
                    const ahead = roadProgress.getPointAtLength(Math.min(totalLength, drawLen + 2));
                    const behind = roadProgress.getPointAtLength(Math.max(0, drawLen - 2));
                    const angle = Math.atan2(ahead.y - behind.y, ahead.x - behind.x) * (180 / Math.PI);

                    traveler.style.opacity = '1';
                    traveler.setAttribute('transform', `translate(${pt.x.toFixed(1)}, ${pt.y.toFixed(1)})`);
                    const travelerDir = document.getElementById('road-traveler-dir');
                    if (travelerDir) {
                        travelerDir.setAttribute('transform', `rotate(${angle.toFixed(1)})`);
                    }

                    stopPoints.forEach((sp) => {
                        if (pt.y >= sp.y - 12) {
                            sp.el.classList.add('is-active');
                        } else {
                            sp.el.classList.remove('is-active');
                        }
                    });
                } else {
                    const currentY = progress * rect.height;
                    stopPoints.forEach((sp) => {
                        if (currentY >= sp.y - 20) {
                            sp.el.classList.add('is-active');
                        } else {
                            sp.el.classList.remove('is-active');
                        }
                    });
                }
            }

            let ticking = false;
            window.addEventListener('scroll', () => {
                if (!ticking) {
                    window.requestAnimationFrame(() => {
                        updateScroll();
                        ticking = false;
                    });
                    ticking = true;
                }
            }, { passive: true });

            window.addEventListener('resize', buildRoadPath);
            window.addEventListener('load', buildRoadPath);
        })();
    </script>
    @include('partials.theme-lang-init')
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 650,
            easing: 'ease-out-cubic',
            once: false,
            mirror: true,
            offset: 50,
            anchorPlacement: 'top-bottom',
        });

        // Terminal Typewriter Effect
        (function () {
            const el = document.getElementById('journey-typed-cmd');
            if (!el) return;
            const commands = [
                'git log --oneline --career 2022..2026',
                'whoami // Muhammad Irfan Akbar',
                'cat milestones.json | jq .highlights',
            ];
            let cmdIdx = 0;
            let charIdx = commands[0].length;
            let isDeleting = true;

            function tick() {
                const current = commands[cmdIdx];
                if (isDeleting) {
                    charIdx--;
                    el.textContent = current.substring(0, charIdx);
                    if (charIdx <= 0) {
                        isDeleting = false;
                        cmdIdx = (cmdIdx + 1) % commands.length;
                        setTimeout(tick, 300);
                        return;
                    }
                    setTimeout(tick, 26);
                } else {
                    charIdx++;
                    el.textContent = current.substring(0, charIdx);
                    if (charIdx >= current.length) {
                        isDeleting = true;
                        setTimeout(tick, 2400);
                        return;
                    }
                    setTimeout(tick, 48);
                }
            }
            setTimeout(tick, 2000);
        })();
    </script>
    @include('partials.floating-widgets')
</body>
</html>
