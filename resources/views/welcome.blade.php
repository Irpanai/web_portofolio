<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MIA // Digital Portfolio — Full-Stack &amp; IoT Engineering</title>
    @include('partials.seo-meta', ['data' => $data])
    @php $heroImgSrc = $data['hero_image'] ?? '/portfolio/fix.jpg'; @endphp
    @if (!str_starts_with($heroImgSrc, 'data:'))
    <link rel="preload" as="image" href="{{ $heroImgSrc }}" media="(min-width: 1024px)" fetchpriority="high">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
        <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    </noscript>
    @vite(['resources/css/app.css'])
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        
        /* Grid Backgrounds */
        .bg-grid-dark { background-image: linear-gradient(to right, #1f1f1f 1px, transparent 1px), linear-gradient(to bottom, #1f1f1f 1px, transparent 1px); background-size: 40px 40px; }
        .bg-grid-light { background-image: linear-gradient(to right, #e5e5e5 1px, transparent 1px), linear-gradient(to bottom, #e5e5e5 1px, transparent 1px); background-size: 40px 40px; }
        
        .lang-id { display: none; }
        html[lang="id"] .lang-en { display: none; }
        html[lang="id"] .lang-id { display: inline; }
        html[lang="id"] ul.lang-id { display: block; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        html.dark ::-webkit-scrollbar-track { background: #0a0a0a; }
        html.dark ::-webkit-scrollbar-thumb { background: #333; border-radius: 4px; }
        html.dark ::-webkit-scrollbar-thumb:hover { background: #444; }
        html:not(.dark) ::-webkit-scrollbar-track { background: #f0f0f0; }
        html:not(.dark) ::-webkit-scrollbar-thumb { background: #ccc; border-radius: 4px; }
        html:not(.dark) ::-webkit-scrollbar-thumb:hover { background: #999; }

        @keyframes blink-cursor {
            0%, 49% { opacity: 1; }
            50%, 100% { opacity: 0; }
        }
        .typing-cursor {
            animation: blink-cursor 0.9s infinite;
        }
        @keyframes plane-fly {
            0% { transform: translate(0, 0) scale(1) rotate(0deg); opacity: 1; }
            45% { transform: translate(12px, -10px) scale(1.08) rotate(-8deg); opacity: 1; }
            100% { transform: translate(42px, -32px) scale(0.75) rotate(-18deg); opacity: 0; }
        }
        .animate-plane-fly {
            animation: plane-fly 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        @keyframes plane-hover {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(3px, -4px) rotate(-6deg); }
        }
        .animate-plane-hover {
            animation: plane-hover 2.6s ease-in-out infinite;
        }
        @keyframes card-shake {
            0%, 100% { transform: translateX(0); }
            20% { transform: translateX(-6px); }
            40% { transform: translateX(6px); }
            60% { transform: translateX(-4px); }
            80% { transform: translateX(4px); }
        }
        .animate-card-shake {
            animation: card-shake 0.42s cubic-bezier(0.36, 0.07, 0.19, 0.97) both;
        }
        .contact-flip-scene {
            perspective: 1400px;
            position: relative;
            width: 100%;
        }
        .contact-flip-inner {
            position: relative;
            width: 100%;
            transform-style: preserve-3d;
            transition: transform 0.78s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .contact-flip-inner.is-flipped {
            transform: rotateY(180deg);
        }
        .contact-face {
            width: 100%;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
        }
        .contact-face-front {
            position: relative;
            transform: rotateY(0deg);
            z-index: 2;
        }
        .contact-face-back {
            position: absolute;
            inset: 0;
            transform: rotateY(180deg);
            z-index: 1;
            pointer-events: none;
        }
        .contact-flip-inner.is-flipped .contact-face-front {
            pointer-events: none;
        }
        .contact-flip-inner.is-flipped .contact-face-back {
            pointer-events: auto;
            z-index: 3;
        }
    </style>
</head>
<body class="min-h-screen relative overflow-x-hidden dark:bg-[#080808] bg-zinc-50 dark:text-white text-zinc-900 transition-colors duration-300">
    <!-- Grid overlay fader + Lightweight Radial Ambient Glows (GPU-friendly) -->
    <div class="fixed inset-0 dark:bg-grid-dark bg-grid-light z-0 pointer-events-none"></div>
    <div class="fixed inset-0 z-0 pointer-events-none dark:bg-[#080808]/80 bg-zinc-50/75"></div>
    @include('partials.ambient-light')
    @include('partials.navbar', ['activePage' => 'home', 'data' => $data])
    @include('partials.command-palette', ['data' => $data])
    
    <main>
    <div class="relative z-10 w-full max-w-[1800px] px-5 md:px-8 xl:px-12 mx-auto pt-4 pb-8">
        
        <div id="about" class="h-20 lg:h-24"></div>

        <!-- Status Bar -->
        @php $isAvailable = ($data['hero_availability_status'] ?? '1') == '1'; @endphp
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-2">
            <div class="font-mono text-[10px] text-zinc-500 flex items-center gap-2 tracking-widest uppercase">
                <span class="w-2 h-2 rounded-full {{ $isAvailable ? 'bg-green-500 animate-pulse' : 'bg-red-500' }}"></span>
                <span class="dark:text-white text-black font-bold">STATUS: {{ $isAvailable ? 'ONLINE' : 'BUSY' }}</span> // {{ $isAvailable ? 'ARCH.VERIFIED' : 'STANDBY MODE' }}
            </div>
            <div class="font-mono text-[10px] text-zinc-500 tracking-widest uppercase hidden sm:block">
                COORDINATES [3.3194° S, 114.5908° E]
            </div>
        </div>

        <!-- Main Hero Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            
            <!-- Left Column: Content -->
            <div class="dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-2xl p-5 sm:p-6 md:p-10 relative flex flex-col justify-between overflow-hidden group shadow-[inset_0_1px_0_rgba(255,255,255,0.06)] transition-colors duration-300">
                
                <!-- Top Right Arch Canvas -->
                <span class="absolute top-6 right-8 font-mono text-[10px] text-zinc-400 dark:text-zinc-600 tracking-widest hidden md:block">
                    ARCH.CANVAS / v2.4
                </span>
                
                <!-- Availability Pill -->
                <div>
                    @php $isAvailable = ($data['hero_availability_status'] ?? '1') == '1'; @endphp
                    <div class="inline-flex items-center gap-2 dark:bg-[#1a1a1a] bg-zinc-50 border dark:border-[#333] border-zinc-200 px-3 py-1.5 rounded-full mb-6 sm:mb-8 font-mono text-[9px] sm:text-[10px] dark:text-zinc-300 text-zinc-600 uppercase tracking-[0.12em] sm:tracking-widest leading-snug max-w-full transition-all duration-300">
                        <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $isAvailable ? 'bg-green-500 animate-pulse' : 'bg-red-500' }}"></span> 
                        <span class="lang-en truncate">{{ $isAvailable ? 'AVAILABLE FOR FREELANCE & FULL-TIME' : 'CURRENTLY UNAVAILABLE FOR HIRE' }}</span>
                        <span class="lang-id truncate">{{ $isAvailable ? 'TERSEDIA UNTUK LEPAS & PENUH WAKTU' : 'SAAT INI TIDAK MENERIMA PROYEK BARU' }}</span>
                    </div>
                    
                    <!-- Title -->
                    @php
                        $name = $data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR';
                        $nameParts = explode(' ', $name, 2);
                        $formattedName = count($nameParts) > 1 ? $nameParts[0] . '<br>' . $nameParts[1] : $name;
                    @endphp
                    <h1 class="text-[8.2vw] sm:text-[7vw] md:text-[5.5vw] lg:text-[4.5rem] xl:text-[5.5rem] font-bold tracking-tight leading-[1.06] dark:text-white text-black mb-4 sm:mb-6 uppercase">
                        {!! $formattedName !!}
                    </h1>
                    
                    <!-- Subtitle with Typewriter -->
                    <h2 class="text-base sm:text-lg md:text-2xl font-medium dark:text-zinc-300 text-zinc-700 mb-4 sm:mb-6 break-words min-h-[1.75em]">
                        <span id="typed-role">{{ $data['hero_role'] ?? 'Senior Graphic Designer & Full-Stack Web Developer' }}</span><span class="typing-cursor inline-block w-[2px] h-[1.05em] bg-emerald-500 align-middle ml-1"></span>
                    </h2>
                    
                    <!-- Bio -->
                    <p class="dark:text-zinc-400 text-zinc-500 leading-relaxed max-w-lg mb-7 sm:mb-10 text-sm md:text-base break-words">
                        <span class="lang-en">{{ $data['hero_bio_en'] ?? 'Crafting impactful digital experiences, thoughtful visual identities, and clean modern web interfaces through ruthless geometric discipline and architectural minimalism.' }}</span>
                        <span class="lang-id">{{ $data['hero_bio_id'] ?? 'Menciptakan pengalaman digital yang berdampak, identitas visual yang cermat, dan antarmuka web modern yang bersih melalui disiplin geometris yang kuat dan minimalisme arsitektural.' }}</span>
                    </p>
                    
                    <!-- Buttons (Glassmorphic) -->
                    <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3 sm:gap-4 mb-6 relative z-10">
                        <a href="#portfolio" class="dark:bg-emerald-500/20 bg-emerald-500/15 backdrop-blur-md border border-emerald-500/40 dark:text-emerald-300 text-emerald-700 hover:bg-emerald-500/30 font-semibold px-6 py-3.5 rounded-xl flex items-center justify-center gap-2 transition-all shadow-lg shadow-emerald-500/10">
                            <span class="lang-en">Explore Projects &darr;</span>
                            <span class="lang-id">Jelajahi Proyek &darr;</span>
                        </a>
                        <a href="{{ route('cv.view') }}" target="_blank" rel="noopener noreferrer" class="dark:bg-white/[0.06] bg-black/[0.04] backdrop-blur-md border dark:border-white/15 border-black/10 dark:text-white text-black dark:hover:bg-white/[0.12] hover:bg-black/[0.08] font-medium px-6 py-3.5 rounded-xl flex items-center justify-center gap-2 transition-all group">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-zinc-400 group-hover:text-current transition-colors"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/></svg>
                            <span class="lang-en">View & Download CV &nearr;</span>
                            <span class="lang-id">Lihat & Unduh CV &nearr;</span>
                        </a>
                    </div>
                    
                    <!-- CMS Link text -->
                    <a href="/dashboard" class="font-mono text-[10px] dark:text-zinc-400 text-zinc-600 mb-8 sm:mb-12 flex items-center gap-2 tracking-widest dark:hover:text-zinc-200 hover:text-zinc-800 transition-colors relative z-10 w-max">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3h18v18H3z"/><path d="M9 3v18"/><path d="M15 3v18"/><path d="M3 9h18"/><path d="M3 15h18"/></svg>
                        OPEN CMS CONTROL PANEL
                    </a>
                </div>
                
                <!-- Stats Grid -->
                <div class="dark:bg-[#0a0a0a] bg-zinc-50/50 rounded-xl p-4 sm:p-6 grid grid-cols-3 gap-3 sm:gap-4 border dark:border-[#1a1a1a] border-zinc-100 mt-auto">
                    @forelse($data['stats'] ?? [] as $stat)
                    <div>
                        <div class="text-2xl sm:text-3xl md:text-5xl font-bold dark:text-white text-black mb-1 tracking-tight stat-counter" data-target="{{ $stat['value'] }}">{{ $stat['value'] }}</div>
                        <div class="font-mono text-[8.5px] sm:text-[9px] md:text-[10px] dark:text-zinc-400 text-zinc-600 tracking-wider uppercase leading-snug">
                            <span class="lang-en">{{ $stat['label_en'] }}</span>
                            <span class="lang-id">{{ $stat['label_id'] ?? $stat['label_en'] }}</span>
                        </div>
                    </div>
                    @empty
                    <!-- Fallback if empty -->
                    <div>
                        <div class="text-2xl sm:text-3xl md:text-5xl font-bold dark:text-white text-black mb-1 tracking-tight">5+</div>
                        <div class="font-mono text-[8.5px] sm:text-[9px] md:text-[10px] text-zinc-500 tracking-wider uppercase leading-snug">YEARS EXPERIENCE</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl md:text-5xl font-bold dark:text-white text-black mb-1 tracking-tight">54+</div>
                        <div class="font-mono text-[8.5px] sm:text-[9px] md:text-[10px] text-zinc-500 tracking-wider uppercase leading-snug">PROJECTS FINISHED</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl md:text-5xl font-bold dark:text-white text-black mb-1 tracking-tight">24+</div>
                        <div class="font-mono text-[8.5px] sm:text-[9px] md:text-[10px] text-zinc-500 tracking-wider uppercase leading-snug">HAPPY CLIENTS</div>
                    </div>
                    @endforelse
                </div>
            </div>
            
            <!-- Right Column: Image -->
            <div class="dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-2xl p-4 flex flex-col group shadow-[inset_0_1px_0_rgba(255,255,255,0.06)] transition-colors duration-300">
                <div class="relative w-full h-[450px] sm:h-[600px] lg:h-full min-h-[450px] sm:min-h-[600px] rounded-xl overflow-hidden dark:bg-[#1a1a1a] bg-zinc-100">
                    
                    <!-- Background Grid inside image -->
                    <div class="absolute inset-0 dark:bg-grid-dark bg-grid-light opacity-30 z-0"></div>
                    
                    <!-- Top Left Label -->
                    <div class="absolute top-5 left-5 font-mono text-[10px] text-zinc-300 dark:text-zinc-500 z-20 tracking-widest drop-shadow-md">
                        FIG.01 // CREATIVE PORTRAIT
                    </div>
                    
                    <!-- The Portrait Image -->
                    <img src="{{ $data['hero_image'] ?? '/portfolio/fix.jpg' }}" alt="Muhammad Irfan Akbar Portrait" fetchpriority="high" decoding="async" class="absolute inset-0 w-full h-full object-cover z-10 transition-transform duration-700 group-hover:scale-105" style="filter: grayscale(100%) contrast(115%) brightness(0.88); object-position: center {{ $data['hero_image_align'] ?? '50' }}%;">
                    
                    <!-- Vignette overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent z-10"></div>
                    
                    <!-- Logo Circle -->
                    <div class="absolute bottom-5 right-5 bg-white text-black w-10 h-10 rounded-full flex items-center justify-center font-bold text-[11px] z-20 shadow-xl tracking-tighter">
                        {{ explode(' ', $data['hero_name'] ?? 'M I A')[0][0] ?? 'M' }}{{ explode(' ', $data['hero_name'] ?? 'M I A')[1][0] ?? 'I' }}{{ explode(' ', $data['hero_name'] ?? 'M I A')[2][0] ?? 'A' }}
                    </div>
                </div>
                
                <!-- Below Image Metadata -->
                <div class="flex justify-between items-center mt-4 px-2 font-mono text-[10px] text-zinc-500 uppercase tracking-widest">
                    <div>FOCUS: BRANDING & FULL-STACK APPS</div>
                    <div class="dark:text-white text-black font-medium">Q3/Q4 AVAILABILITY</div>
                </div>
            </div>
            
        </div>
        
        <!-- Skills Matrix Section -->
        <div class="mt-20 md:mt-24 mb-14 md:mb-16" id="skills">
            <!-- Section Header -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-10 gap-6" data-aos="fade-up">
                <div>
                    <div class="font-mono text-[10px] text-zinc-500 tracking-widest uppercase mb-2">
                        <span class="lang-en">CAPABILITIES & TAXONOMY</span>
                        <span class="lang-id">KAPABILITAS & TAKSONOMI</span>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-bold dark:text-white text-black tracking-tight uppercase">
                        <span class="lang-en">SKILLS MATRIX & PILLARS</span>
                        <span class="lang-id">MATRIKS KEAHLIAN & PILAR</span>
                    </h2>
                </div>
                <div class="max-w-md dark:text-zinc-300 text-zinc-700 text-sm leading-relaxed border-l-2 dark:border-zinc-800 border-zinc-200 pl-4 font-medium">
                    <span class="lang-en">Structured into four operational paradigms combining high-level conceptual design with rigorous frontend implementation.</span>
                    <span class="lang-id">Terstruktur ke dalam empat paradigma operasional yang menggabungkan desain konseptual tingkat tinggi dengan implementasi frontend yang ketat.</span>
                </div>
            </div>
            
            <!-- Skills Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
                
                @foreach($data['skills'] ?? [] as $index => $skill)
                <!-- Pillar {{ sprintf('%02d', $index + 1) }} -->
                <div class="interactive-card dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-xl p-6 md:p-8 flex flex-col group shadow-[inset_0_1px_0_rgba(255,255,255,0.06)]" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <div class="flex justify-between items-start mb-10">
                        <div class="font-mono text-[10px] text-zinc-500 tracking-widest">PIL.{{ sprintf('%02d', $index + 1) }}</div>
                        <div class="dark:text-white text-black opacity-80">
                            {!! $skill['icon'] ?? '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="miter"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>' !!}
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold dark:text-white text-black mb-4">
                        <span class="lang-en">{{ $skill['title_en'] }}</span>
                        <span class="lang-id">{{ $skill['title_id'] ?? $skill['title_en'] }}</span>
                    </h3>
                    @if(!empty($skill['description_en']))
                    <p class="text-sm dark:text-zinc-400 text-zinc-500 leading-relaxed mb-6">
                        <span class="lang-en">{{ $skill['description_en'] }}</span>
                        <span class="lang-id">{{ $skill['description_id'] ?? $skill['description_en'] }}</span>
                    </p>
                    @endif
                    <ul class="space-y-3 mb-12 lang-en">
                        @foreach(preg_split('/,\s*(?![^()]*\))/', $skill['items_en'] ?? '') as $item)
                        @if(trim($item) !== '')
                        <li class="flex items-start gap-3 text-sm dark:text-zinc-300 text-zinc-700 font-medium"><span class="w-1.5 h-1.5 dark:bg-zinc-400 bg-zinc-600 mt-1.5 shrink-0"></span><span>{{ trim($item) }}</span></li>
                        @endif
                        @endforeach
                    </ul>
                    <ul class="space-y-3 mb-12 lang-id">
                        @foreach(preg_split('/,\s*(?![^()]*\))/', $skill['items_id'] ?? $skill['items_en'] ?? '') as $item)
                        @if(trim($item) !== '')
                        <li class="flex items-start gap-3 text-sm dark:text-zinc-300 text-zinc-700 font-medium"><span class="w-1.5 h-1.5 dark:bg-zinc-400 bg-zinc-600 mt-1.5 shrink-0"></span><span>{{ trim($item) }}</span></li>
                        @endif
                        @endforeach
                    </ul>
                    <div class="mt-auto font-mono text-[9px] text-zinc-600 tracking-widest uppercase">SPECS: COGNITIVE / SYNC</div>
                </div>
                @endforeach

            </div>
        </div>
        
        <!-- Core Tooling Suite Section -->
        <div class="interactive-card mb-14 md:mb-16 dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-xl p-4 md:p-5 flex flex-col xl:flex-row items-center xl:justify-between gap-6 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)]">
            <div class="flex items-center gap-3 font-mono text-[10px] dark:text-zinc-400 text-zinc-500 tracking-widest uppercase shrink-0 w-full xl:w-auto">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="miter"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
                CORE TOOLING SUITE //
            </div>
            <div class="flex flex-wrap items-center xl:justify-end gap-3 w-full xl:w-auto">
                @php
                    $coreTools = preg_split('/,\s*(?![^()]*\))/', $data['core_tools'] ?? 'Figma Pro, Adobe Creative Cloud (Ps, Ai, Pr), VS Code Engine, CapCut Pro, Git & CLI');
                @endphp
                @foreach($coreTools as $tool)
                <span class="dark:bg-[#1e1e1e] bg-zinc-100 dark:text-zinc-300 text-zinc-700 font-mono text-[10px] px-3.5 py-2 rounded-full flex items-center gap-2 border dark:border-[#2a2a2a] border-zinc-200 transition-colors">
                    <div class="w-1 h-1 dark:bg-white bg-black rounded-full"></div>{{ trim($tool) }}
                </span>
                @endforeach
            </div>
        </div>

        <!-- Featured Portfolio Section -->
        <div class="mb-10 md:mb-12" id="portfolio">
            <!-- Header -->
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-end mb-10 gap-5">
                <div class="shrink-0">
                    <div class="font-mono text-[10px] text-zinc-500 tracking-widest uppercase mb-2">CURATED WORKS // Q1 2026</div>
                    <h2 class="text-4xl md:text-5xl font-bold dark:text-white text-black tracking-tight uppercase">FEATURED PORTFOLIO</h2>
                </div>
                <div class="w-full lg:w-auto lg:max-w-[62%] min-w-0 overflow-hidden flex items-center gap-2 dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-full p-1.5 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)]">
                    <span class="hidden sm:inline-flex items-center gap-1.5 pl-3 pr-1 font-mono text-[9px] dark:text-zinc-500 text-zinc-400 tracking-widest uppercase shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="text-emerald-500"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                        FILTER
                    </span>
                    <button type="button" onclick="document.getElementById('portfolio-filters').scrollBy({left: -180, behavior: 'smooth'})" aria-label="Scroll filters left" class="w-7 h-7 rounded-full dark:bg-white/[0.05] bg-black/[0.04] border dark:border-white/10 border-black/10 dark:text-zinc-400 text-zinc-600 hover:text-emerald-500 flex items-center justify-center shrink-0 transition-colors cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                    </button>
                    <div class="flex items-center gap-1.5 font-mono text-[10px] tracking-wider font-semibold overflow-x-auto whitespace-nowrap no-scrollbar min-w-0 flex-1" id="portfolio-filters">
                        @php
                            $projectsCount = count($data['projects'] ?? []);
                            $categories = [];
                            foreach($data['projects'] ?? [] as $p) {
                                $cat = strtoupper($p['category'] ?? 'WEB PLATFORM');
                                if(!isset($categories[$cat])) $categories[$cat] = 0;
                                $categories[$cat]++;
                            }
                        @endphp
                        <button class="filter-btn active shrink-0 rounded-full dark:bg-emerald-500/20 bg-emerald-500/15 border border-emerald-500/45 dark:text-emerald-300 text-emerald-700 px-3.5 py-1.5 uppercase transition-all cursor-pointer" data-filter="all">ALL [{{ sprintf('%02d', $projectsCount) }}]</button>
                        @foreach($categories as $cat => $count)
                        <button class="filter-btn shrink-0 rounded-full dark:bg-white/[0.04] bg-black/[0.03] border dark:border-white/10 border-black/10 dark:text-zinc-300 text-zinc-600 hover:border-emerald-500/40 dark:hover:text-white hover:text-black px-3.5 py-1.5 uppercase transition-all cursor-pointer" data-filter="{{ strtolower($cat) }}">{{ $cat }} [{{ sprintf('%02d', $count) }}]</button>
                        @endforeach
                    </div>
                    <button type="button" onclick="document.getElementById('portfolio-filters').scrollBy({left: 180, behavior: 'smooth'})" aria-label="Scroll filters right" class="w-7 h-7 rounded-full dark:bg-white/[0.05] bg-black/[0.04] border dark:border-white/10 border-black/10 dark:text-zinc-400 text-zinc-600 hover:text-emerald-500 flex items-center justify-center shrink-0 transition-colors cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                    </button>
                </div>
            </div>
            
            <!-- Projects Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6" id="portfolio-grid">
                
                @foreach($data['projects'] ?? [] as $index => $project)
                @php $isSpotlight = $index === 0; @endphp
                <!-- Project {{ $index + 1 }} -->
                <div class="portfolio-card interactive-card {{ $isSpotlight ? 'md:col-span-2 md:grid md:grid-cols-12 border-emerald-500/35 dark:border-emerald-500/35' : 'flex flex-col' }} dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-2xl overflow-hidden group shadow-[inset_0_1px_0_rgba(255,255,255,0.06)]" data-aos="fade-up" data-aos-delay="{{ ($index % 2) * 120 }}" data-category="{{ strtolower($project['category'] ?? 'web platform') }}">
                    <div class="relative {{ $isSpotlight ? 'md:col-span-6 h-60 md:h-[340px] md:border-r md:border-b-0' : 'h-64 md:h-[340px]' }} w-full overflow-hidden dark:bg-[#0a0a0a] bg-zinc-200 border-b dark:border-[#222] border-zinc-200">
                        <img src="{{ $project['image'] }}" alt="{{ $project['title_en'] }}" loading="lazy" decoding="async" class="w-full h-full object-cover {{ $isSpotlight ? 'object-center grayscale-[20%] group-hover:grayscale-0 group-hover:scale-105' : 'grayscale opacity-80 group-hover:grayscale-0 group-hover:scale-105' }} transition-all duration-700">
                        <div class="absolute top-4 left-4 flex flex-wrap items-center gap-2 z-10">
                            @if($isSpotlight)
                            <span class="inline-flex items-center gap-1.5 font-mono text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full bg-emerald-500/25 border border-emerald-400/60 text-emerald-300 backdrop-blur-md shadow-lg">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                ★ LATEST RELEASE
                            </span>
                            @else
                            <div class="font-mono text-[10px] text-white tracking-wider drop-shadow-md uppercase">{{ $project['top_label'] ?? 'ID: PRJ-' . sprintf('%02d', $index + 1) . ' // WEB' }}</div>
                            @endif
                        </div>
                    </div>
                    <div class="{{ $isSpotlight ? 'md:col-span-6' : '' }} p-5 md:p-8 flex flex-col flex-grow">
                        <div class="flex justify-between items-start mb-4">
                            <div class="font-mono text-[10px] {{ $isSpotlight ? 'text-emerald-400' : 'text-zinc-500' }} tracking-widest uppercase">{{ $project['category'] ?? 'WEB PLATFORM' }}</div>
                            <div class="font-bold text-sm dark:text-zinc-300 text-zinc-700">{{ $project['year'] ?? '2024' }}</div>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-bold dark:text-white text-black mb-3 sm:mb-4">
                            <span class="lang-en">{{ $project['title_en'] }}</span>
                            <span class="lang-id">{{ $project['title_id'] ?? $project['title_en'] }}</span>
                        </h3>
                        <p class="dark:text-zinc-400 text-zinc-600 text-sm mb-6 sm:mb-8 leading-relaxed">
                            <span class="lang-en">{{ $project['description_en'] }}</span>
                            <span class="lang-id">{{ $project['description_id'] ?? $project['description_en'] }}</span>
                        </p>
                        <div class="mt-auto flex flex-col sm:flex-row sm:justify-between sm:items-end gap-4 pt-2">
                            <div class="flex gap-2 flex-wrap {{ $isSpotlight ? '' : 'sm:max-w-[60%]' }}">
                                @if(!empty($project['tags']))
                                    @foreach(explode(',', $project['tags']) as $tag)
                                    <span class="dark:bg-[#1a1a1a] bg-zinc-100 dark:text-zinc-300 text-zinc-700 font-mono text-[10px] px-3 py-1.5 rounded-full">{{ trim($tag) }}</span>
                                    @endforeach
                                @endif
                            </div>
                            <div class="flex gap-2 w-full sm:w-auto shrink-0">
                                <a href="{{ !empty($project['id']) ? route('projects.show', $project['id']) : '#' }}" class="flex-1 sm:flex-initial justify-center whitespace-nowrap backdrop-blur-md dark:bg-emerald-500/20 bg-emerald-500/15 border border-emerald-500/40 dark:text-emerald-300 text-emerald-700 hover:bg-emerald-500/30 rounded-xl text-xs font-bold px-4 py-2.5 flex items-center gap-2 transition-all shadow-sm">
                                    CASE STUDY &rarr;
                                </a>
                                @if(!empty($project['link']) && $project['link'] !== '#' && str_starts_with($project['link'], 'http'))
                                <a href="{{ $project['link'] }}" target="_blank" rel="noopener noreferrer" class="whitespace-nowrap dark:bg-white/[0.05] bg-black/[0.04] border dark:border-white/15 border-black/15 rounded-xl dark:text-zinc-200 text-zinc-800 hover:border-emerald-500/40 text-xs font-bold px-4 py-2.5 flex items-center justify-center gap-1.5 transition-colors shrink-0">
                                    LIVE &nearr;
                                </a>
                                @elseif(!empty($project['action_icon']))
                                <a href="{{ $project['link'] }}" target="_blank" rel="noopener noreferrer" aria-label="Open external project link" class="dark:bg-[#1a1a1a] bg-zinc-100 border dark:border-white/10 border-black/10 rounded-xl dark:text-zinc-300 text-zinc-700 dark:hover:text-white hover:text-black px-3 py-2.5 flex items-center justify-center transition-colors shrink-0">
                                    {!! $project['action_icon'] !!}
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                
            </div>

            <!-- GitHub Live Telemetry Strip (Async Client-Side with 6h Cache) -->
            @php $ghUser = $githubUsername ?? 'Irpanai'; @endphp
            <div id="github-telemetry-card" data-username="{{ $ghUser }}" class="interactive-card mt-10 dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-2xl p-6 md:p-8 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)]" data-aos="fade-up">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
                    <div>
                        <div class="font-mono text-[10px] dark:text-emerald-400 text-emerald-600 tracking-widest uppercase mb-1 flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            GITHUB // LIVE TELEMETRY
                        </div>
                        <h3 class="text-xl md:text-2xl font-bold dark:text-white text-black tracking-tight">
                            {{ '@' . $ghUser }}
                            <span id="github-meta-stats" class="text-sm font-normal dark:text-zinc-400 text-zinc-600 ml-2">
                                &bull; Syncing repositories...
                            </span>
                        </h3>
                    </div>
                    <div class="flex items-center gap-2 self-start md:self-auto flex-wrap">
                        <button type="button" onclick="scrollGithubRepos(-1)" aria-label="Scroll Repositories Left" class="w-9 h-9 rounded-full dark:bg-white/[0.04] bg-black/[0.04] border dark:border-white/15 border-black/15 dark:text-zinc-300 text-zinc-700 hover:border-emerald-500/50 hover:text-emerald-400 flex items-center justify-center font-mono text-sm transition-all">
                            &larr;
                        </button>
                        <button type="button" onclick="scrollGithubRepos(1)" aria-label="Scroll Repositories Right" class="w-9 h-9 rounded-full dark:bg-white/[0.04] bg-black/[0.04] border dark:border-white/15 border-black/15 dark:text-zinc-300 text-zinc-700 hover:border-emerald-500/50 hover:text-emerald-400 flex items-center justify-center font-mono text-sm transition-all">
                            &rarr;
                        </button>
                        <a href="https://github.com/{{ $ghUser }}" target="_blank" rel="noopener noreferrer" class="font-mono text-xs uppercase tracking-wider px-4 py-2 rounded-full dark:bg-emerald-500/15 bg-emerald-500/10 border border-emerald-500/35 dark:text-emerald-300 text-emerald-700 hover:bg-emerald-500/25 transition-all inline-flex items-center gap-2">
                            <span class="lang-en">View GitHub Profile</span>
                            <span class="lang-id">Lihat Profil GitHub</span>
                            <span>&nearr;</span>
                        </a>
                    </div>
                </div>

                <!-- Overall GitHub Language Distribution Bar -->
                <div id="github-lang-summary" class="mb-6 hidden dark:bg-white/[0.02] bg-black/[0.02] border dark:border-white/10 border-black/10 rounded-xl p-4">
                    <div class="flex items-center justify-between gap-2 mb-2.5">
                        <span class="font-mono text-[10px] uppercase tracking-widest dark:text-zinc-400 text-zinc-600">LANGUAGES BREAKDOWN // ACROSS PUBLIC REPOS</span>
                        <span id="github-repo-count-pill" class="font-mono text-[10px] dark:text-emerald-400 text-emerald-600"></span>
                    </div>
                    <div id="github-lang-bar" class="w-full h-2.5 rounded-full overflow-hidden flex gap-0.5 dark:bg-zinc-900 bg-zinc-200 mb-3"></div>
                    <div id="github-lang-legend" class="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs font-mono"></div>
                </div>

                <div id="github-repos-grid" class="flex overflow-x-auto gap-4 pb-2 snap-x snap-mandatory scroll-smooth"></div>
            </div>
        </div>
        
    </div> <!-- End of main max-w container -->

    <!-- Unified Background Wrapper for Experience & Services (Edge-to-Edge) -->
    <div class="w-full py-14 md:py-16 mt-6 mb-8 dark:bg-[#0a0a0a]/85 bg-zinc-100/85 border-y dark:border-[#222]/60 border-zinc-200/60 shadow-2xl relative z-10 overflow-hidden">
        <!-- PCB Circuit & Architectural Blueprint Background SVG (Matching /journey) -->
        <svg class="absolute inset-0 w-full h-full opacity-[0.06] dark:opacity-[0.09] pointer-events-none z-0" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice" viewBox="0 0 1200 1400">
            <defs>
                <pattern id="exp-dot-grid" width="32" height="32" patternUnits="userSpaceOnUse">
                    <circle cx="1.5" cy="1.5" r="1" fill="currentColor" class="dark:text-zinc-400 text-zinc-500" />
                </pattern>
            </defs>
            <rect width="1200" height="1400" fill="url(#exp-dot-grid)" opacity="0.55" />

            <g fill="none" stroke="currentColor" stroke-width="1.25" class="dark:text-emerald-400 text-zinc-700">
                <!-- Upper-left circuit traces -->
                <path d="M 0 110 H 190 L 240 160 H 350" />
                <path d="M 0 138 H 175 L 225 188 H 310" />
                <circle cx="350" cy="160" r="3.5" fill="currentColor" />
                <circle cx="310" cy="188" r="3.5" fill="currentColor" />

                <!-- Upper-right microchip & bus -->
                <rect x="1030" y="90" width="68" height="68" rx="6" stroke-width="1.5" />
                <rect x="1048" y="108" width="32" height="32" rx="3" />
                <path d="M 1030 112 H 920 L 875 157 H 800" />
                <path d="M 1030 136 H 935 L 890 181 H 830" />
                <path d="M 1098 124 H 1200" />
                <circle cx="800" cy="157" r="3.5" fill="currentColor" />
                <circle cx="830" cy="181" r="3.5" fill="currentColor" />

                <!-- Center vertical data bus -->
                <path d="M 600 40 V 260 L 635 295 V 540 L 600 575 V 880" />
                <path d="M 578 120 V 270 L 613 305 V 525" />
                <circle cx="600" cy="40" r="3.5" fill="currentColor" />
                <circle cx="578" cy="120" r="3.5" fill="currentColor" />
                <circle cx="600" cy="880" r="3.5" fill="currentColor" />

                <!-- Mid-left microchip -->
                <rect x="80" y="540" width="64" height="64" rx="6" stroke-width="1.5" />
                <rect x="96" y="556" width="32" height="32" rx="3" />
                <path d="M 80 562 H 0 M 80 584 H 0" />
                <path d="M 144 572 H 260 L 305 617 H 390" />
                <circle cx="390" cy="617" r="3.5" fill="currentColor" />

                <!-- Lower-right circuit traces -->
                <path d="M 1200 760 H 1010 L 960 810 H 860" />
                <path d="M 1200 788 H 1025 L 975 838 H 890" />
                <circle cx="860" cy="810" r="3.5" fill="currentColor" />
                <circle cx="890" cy="838" r="3.5" fill="currentColor" />

                <!-- Bottom-left traces -->
                <path d="M 40 1180 H 230 L 280 1130 H 380" />
                <circle cx="40" cy="1180" r="3.5" fill="currentColor" />
                <circle cx="380" cy="1130" r="3.5" fill="currentColor" />
            </g>

            <g fill="currentColor" font-family="JetBrains Mono, monospace" font-size="11" class="dark:text-zinc-400 text-zinc-600">
                <text x="840" y="80">SYS.CERT // BNSP</text>
                <text x="82" y="626">TRACK_RECORD</text>
                <text x="615" y="420">BUS_02</text>
                <text x="960" y="750">TX // INQUIRY</text>
            </g>
        </svg>

        <div class="max-w-[1800px] mx-auto px-6 md:px-12 w-full relative z-10">
            
            <!-- Experience & Credentials Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16 md:mb-20" id="experience">
            
            <!-- Left Column: Professional Experience -->
            <div class="flex flex-col gap-4">
                <div class="mb-6">
                    <div class="font-mono text-[10px] text-zinc-500 tracking-widest uppercase mb-2">CHRONOLOGY // TRACK RECORD</div>
                    <h2 class="text-3xl md:text-4xl font-bold dark:text-white text-black tracking-tight uppercase">PROFESSIONAL EXPERIENCE</h2>
                </div>
                
                @foreach($data['experiences'] ?? [] as $experience)
                <!-- Experience Card -->
                <div class="interactive-card dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-xl p-5 md:p-8 flex flex-col shadow-[inset_0_1px_0_rgba(255,255,255,0.06)] group" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start mb-2 gap-2">
                        <h3 class="text-xl font-bold dark:text-white text-black">
                            <span class="lang-en">{{ $experience['role_en'] }}</span>
                            <span class="lang-id">{{ $experience['role_id'] ?? $experience['role_en'] }}</span>
                        </h3>
                        <div class="font-mono text-[10px] dark:text-zinc-400 text-zinc-500 tracking-widest uppercase sm:mt-1.5 dark:bg-[#1a1a1a] bg-zinc-100 px-3 py-1.5 rounded-sm shrink-0 font-bold border dark:border-[#2a2a2a] border-zinc-200">{{ $experience['duration'] }}</div>
                    </div>
                    <div class="font-mono text-xs dark:text-zinc-400 text-zinc-600 mb-5">{{ $experience['company'] }}</div>
                    <p class="dark:text-zinc-400 text-zinc-600 text-sm leading-relaxed">
                        <span class="lang-en">{{ $experience['description_en'] }}</span>
                        <span class="lang-id">{{ $experience['description_id'] ?? $experience['description_en'] }}</span>
                    </p>
                </div>
                @endforeach
            </div>

            <!-- Right Column: Official Accreditation -->
            <div class="flex flex-col gap-4">
                <div class="mb-6">
                    <div class="font-mono text-[10px] text-zinc-500 tracking-widest uppercase mb-2">VERIFIED CREDENTIALS</div>
                    <h2 class="text-3xl md:text-4xl font-bold dark:text-white text-black tracking-tight uppercase">OFFICIAL ACCREDITATION</h2>
                </div>
                
                @foreach($data['services'] ?? [] as $service)
                <!-- Accreditation Card -->
                <div class="interactive-card dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-xl p-5 md:p-8 flex flex-col shadow-[inset_0_1px_0_rgba(255,255,255,0.06)] group" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="flex justify-between items-center mb-6">
                        <div class="flex items-center gap-2 font-mono text-[10px] dark:text-white text-black font-bold tracking-widest uppercase">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="square" stroke-linejoin="miter"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                            {{ $service['tag'] ?? 'CERTIFIED' }}
                        </div>
                        <div class="font-mono text-[10px] text-zinc-500 tracking-widest uppercase">{{ $service['year'] }}</div>
                    </div>
                    <h3 class="text-2xl font-bold dark:text-white text-black mb-4">
                        <span class="lang-en">{{ $service['title_en'] }}</span>
                        <span class="lang-id">{{ $service['title_id'] ?? $service['title_en'] }}</span>
                    </h3>
                    <p class="dark:text-zinc-400 text-zinc-600 text-sm leading-relaxed mb-10">
                        <span class="lang-en">{{ $service['description_en'] }}</span>
                        <span class="lang-id">{{ $service['description_id'] ?? $service['description_en'] }}</span>
                    </p>
                    <div class="flex justify-between items-center mt-auto font-mono text-[9px] text-zinc-500 tracking-widest uppercase">
                        <div>AUTHORITY: {{ $service['authority'] }}</div>
                        <div class="dark:text-white text-black font-bold">STATUS: {{ $service['status'] }}</div>
                    </div>
                </div>
                @endforeach

                <!-- Credential Repository Link -->
                <div class="flex justify-between items-center px-4 py-2 mt-2 mb-2">
                    <div class="flex items-center gap-2 font-mono text-[10px] dark:text-white text-black font-bold tracking-widest uppercase">
                        <div class="w-1.5 h-1.5 dark:bg-white bg-black rounded-full"></div>
                        CREDENTIAL REPOSITORY
                    </div>
                    <a href="#" class="font-mono text-[10px] dark:text-white text-black font-bold tracking-widest uppercase hover:underline flex items-center gap-1">
                        VIEW REPO &rarr;
                    </a>
                </div>

                <!-- Continuous Evolution Mini Card -->
                <div class="dark:bg-[#1a1a1a] bg-zinc-100 border dark:border-[#2a2a2a] border-zinc-300 rounded-xl p-5 md:p-6 flex items-start gap-5 shadow-sm transition-all duration-300">
                    <div class="dark:text-white text-black mt-1 shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="miter"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><rect x="7" y="7" width="3" height="3"></rect><rect x="14" y="7" width="3" height="3"></rect><rect x="7" y="14" width="3" height="3"></rect><rect x="14" y="14" width="3" height="3"></rect></svg>
                    </div>
                    <div>
                        <h4 class="text-base font-bold dark:text-white text-black mb-1.5">{{ $data['evolution_title_en'] ?? 'Continuous Evolution' }}</h4>
                        <p class="dark:text-zinc-400 text-zinc-600 text-sm leading-relaxed">
                            {{ $data['evolution_desc_en'] ?? 'Regularly updating modern stacks across React, Next.js, Headless CMS, and architectural UI design systems.' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Testimonials & Endorsements Section -->
        @if(!empty($data['testimonials']))
        <div class="mb-16 md:mb-20" id="testimonials">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                <div>
                    <div class="font-mono text-[10px] text-emerald-500 tracking-widest uppercase mb-2">SOCIAL PROOF // ENDORSEMENTS</div>
                    <h2 class="text-3xl md:text-4xl font-bold dark:text-white text-black tracking-tight uppercase">
                        <span class="lang-en">CLIENT &amp; MENTOR TESTIMONIALS</span>
                        <span class="lang-id">TESTIMONI KLIEN &amp; MENTOR</span>
                    </h2>
                </div>
                <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
                    <div class="flex items-center gap-1.5 mr-1">
                        <button type="button" onclick="document.getElementById('testimonials-track')?.scrollBy({left: -380, behavior: 'smooth'})" aria-label="Scroll testimonials left" class="w-8 h-8 rounded-full dark:bg-white/[0.05] bg-black/[0.04] border dark:border-white/10 border-black/10 dark:text-zinc-400 text-zinc-600 hover:text-emerald-500 flex items-center justify-center transition-colors cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                        </button>
                        <button type="button" onclick="document.getElementById('testimonials-track')?.scrollBy({left: 380, behavior: 'smooth'})" aria-label="Scroll testimonials right" class="w-8 h-8 rounded-full dark:bg-white/[0.05] bg-black/[0.04] border dark:border-white/10 border-black/10 dark:text-zinc-400 text-zinc-600 hover:text-emerald-500 flex items-center justify-center transition-colors cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                        </button>
                    </div>
                    <button type="button" onclick="toggleReviewForm()" class="font-mono text-[11px] px-4 py-2 rounded-full dark:bg-emerald-500/15 bg-emerald-500/10 border border-emerald-500/35 dark:text-emerald-300 text-emerald-700 hover:bg-emerald-500/25 uppercase tracking-wider transition-colors cursor-pointer">
                        <span class="lang-en">+ Leave a Review</span>
                        <span class="lang-id">+ Beri Testimoni</span>
                    </button>
                    <a href="{{ route('certificates.index') }}" class="font-mono text-[11px] dark:text-emerald-400 text-emerald-600 hover:underline uppercase tracking-widest">
                        <span class="lang-en">View Verified Credentials &rarr;</span>
                        <span class="lang-id">Lihat Sertifikat &amp; Penghargaan &rarr;</span>
                    </a>
                </div>
            </div>

            <!-- Public Testimonial Submission 3D Flip Card -->
            <div id="testimonial-submit-panel" class="hidden mb-8 contact-flip-scene w-full">
                <div id="review-flip-card" class="contact-flip-inner">
                    <!-- Front Face: Review Form -->
                    <form id="review-submit-form" class="contact-face contact-face-front dark:bg-[#121212] bg-white border dark:border-emerald-500/30 border-emerald-500/25 rounded-2xl p-6 md:p-8 space-y-5 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)] w-full">
                        <input type="text" id="rev-website" name="website" tabindex="-1" autocomplete="off" class="sr-only" aria-hidden="true">
                        <div class="flex items-center justify-between gap-3 border-b dark:border-white/10 border-black/10 pb-3">
                            <div>
                                <div class="font-mono text-[10px] text-emerald-500 uppercase tracking-widest flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    SUBMIT REVIEW // MODERATED
                                </div>
                                <h3 class="text-lg font-bold dark:text-white text-black mt-0.5">
                                    <span class="lang-en">Share Your Experience Working Together</span>
                                    <span class="lang-id">Bagikan Pengalaman Kerja Sama Anda</span>
                                </h3>
                            </div>
                            <button type="button" onclick="toggleReviewForm()" class="font-mono text-xs text-zinc-500 hover:text-white cursor-pointer">ESC / CLOSE</button>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            <div>
                                <label for="rev-name" class="block font-mono text-[10px] text-zinc-500 uppercase mb-1.5">Name *</label>
                                <input id="rev-name" type="text" required placeholder="Your Name" class="w-full dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-[#222] border-zinc-200 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-emerald-500/60">
                            </div>
                            <div>
                                <label for="rev-role" class="block font-mono text-[10px] text-zinc-500 uppercase mb-1.5">Role / Company</label>
                                <input id="rev-role" type="text" placeholder="e.g. Product Lead @ Studio" class="w-full dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-[#222] border-zinc-200 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-emerald-500/60">
                            </div>
                            <div>
                                <label for="rev-project" class="block font-mono text-[10px] text-zinc-500 uppercase mb-1.5">Project Name</label>
                                <input id="rev-project" type="text" placeholder="e.g. Company Website" class="w-full dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-[#222] border-zinc-200 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-emerald-500/60">
                            </div>
                            <div>
                                <label for="rev-rating" class="block font-mono text-[10px] text-zinc-500 uppercase mb-1.5">Rating</label>
                                <select id="rev-rating" class="w-full dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-[#222] border-zinc-200 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-emerald-500/60">
                                    <option value="5">★★★★★ (5/5)</option>
                                    <option value="4">★★★★☆ (4/5)</option>
                                    <option value="3">★★★☆☆ (3/5)</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label for="rev-quote" class="block font-mono text-[10px] text-zinc-500 uppercase mb-1.5">Your Review *</label>
                            <textarea id="rev-quote" rows="3" required minlength="10" placeholder="Write a short review about our collaboration, communication, or delivery..." class="w-full dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-[#222] border-zinc-200 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-emerald-500/60"></textarea>
                        </div>
                        <div id="rev-status" class="hidden font-mono text-xs p-3 rounded-xl"></div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <span class="font-mono text-[10px] text-zinc-500 uppercase">Reviews appear publicly after admin approval.</span>
                            <button type="submit" id="rev-submit-btn" class="overflow-hidden backdrop-blur-md dark:bg-emerald-500/20 bg-emerald-500/15 border border-emerald-500/40 dark:text-emerald-300 text-emerald-700 hover:bg-emerald-500/30 font-bold text-xs font-mono uppercase tracking-wider px-6 py-3 rounded-xl flex items-center justify-center gap-2.5 transition-all shadow-lg shadow-emerald-500/10 cursor-pointer">
                                <span id="rev-btn-label">Submit Review</span>
                                <svg id="rev-plane-icon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                            </button>
                        </div>
                    </form>

                    <!-- Back Face: Review Confirmation -->
                    <div class="contact-face contact-face-back dark:bg-[#121212] bg-white border dark:border-emerald-500/35 border-emerald-500/30 rounded-2xl p-6 md:p-8 flex flex-col justify-between shadow-[0_0_40px_rgba(16,185,129,0.08),inset_0_1px_0_rgba(255,255,255,0.08)]">
                        <div class="flex justify-between items-center">
                            <div class="font-mono text-[10px] dark:text-emerald-400 text-emerald-600 tracking-widest uppercase flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                REVIEW // RECEIVED
                            </div>
                            <span class="font-mono text-[10px] px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 dark:text-emerald-300 text-emerald-700 uppercase">
                                200 OK
                            </span>
                        </div>

                        <div class="flex flex-col items-center text-center my-auto py-4 px-2">
                            <div class="w-16 h-16 rounded-2xl bg-emerald-500/15 border border-emerald-500/35 flex items-center justify-center dark:text-emerald-400 text-emerald-600 mb-4 shadow-lg shadow-emerald-500/10">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="animate-plane-hover">
                                    <line x1="22" y1="2" x2="11" y2="13"></line>
                                    <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold dark:text-white text-black tracking-tight mb-2">
                                <span class="lang-en">Thank You! Review Submitted</span>
                                <span class="lang-id">Terima Kasih! Testimoni Terkirim</span>
                            </h3>
                            <p class="dark:text-zinc-400 text-zinc-600 text-sm leading-relaxed max-w-lg mb-4">
                                <span class="lang-en">
                                    Thank you <span id="submitted-reviewer-en" class="font-mono dark:text-emerald-400 text-emerald-600 font-semibold"></span>! Your review is now in the CMS moderation queue and will appear publicly once approved.
                                </span>
                                <span class="lang-id">
                                    Terima kasih <span id="submitted-reviewer-id" class="font-mono dark:text-emerald-400 text-emerald-600 font-semibold"></span>! Testimoni Anda sudah masuk ke antrean moderasi CMS dan akan tampil di web setelah disetujui.
                                </span>
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row justify-between items-center gap-3 pt-4 border-t dark:border-white/10 border-black/10">
                            <div class="font-mono text-[9px] dark:text-zinc-500 text-zinc-400 tracking-widest uppercase">
                                MODERATION // PENDING ACC
                            </div>
                            <button type="button" onclick="flipReviewBack()" class="group backdrop-blur-md dark:bg-emerald-500/20 bg-emerald-500/15 border border-emerald-500/40 dark:text-emerald-300 text-emerald-700 font-bold text-xs font-mono uppercase tracking-wider px-5 py-2.5 rounded-xl flex items-center gap-2 hover:bg-emerald-500/30 transition-all shadow-lg shadow-emerald-500/10 cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                                <span class="lang-en">Submit Another Review</span>
                                <span class="lang-id">Kirim Testimoni Lagi</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div id="testimonials-track" class="flex gap-5 md:gap-6 overflow-x-auto snap-x snap-mandatory no-scrollbar pb-2 scroll-smooth">
                @foreach($data['testimonials'] as $index => $t)
                <div class="interactive-card shrink-0 snap-start w-[85%] sm:w-[62%] md:w-[calc(50%-0.75rem)] lg:w-[calc(33.333%-1rem)] dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-2xl p-6 flex flex-col justify-between shadow-[inset_0_1px_0_rgba(255,255,255,0.06)]" data-aos="fade-up" data-aos-delay="{{ ($index % 3) * 100 }}">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span class="font-mono text-[10px] text-emerald-500 tracking-widest uppercase truncate">{{ $t['project'] ?? 'PROJECT' }}</span>
                            <span class="font-mono text-[10px] text-amber-400 shrink-0">{{ str_repeat('★', (int) ($t['rating'] ?? 5)) }}</span>
                        </div>
                        <p class="dark:text-zinc-300 text-zinc-700 text-sm leading-relaxed mb-6">
                            "<span class="lang-en">{{ $t['quote_en'] ?? '' }}</span><span class="lang-id">{{ $t['quote_id'] ?? ($t['quote_en'] ?? '') }}</span>"
                        </p>
                    </div>
                    <div class="pt-4 border-t dark:border-white/10 border-black/10">
                        <div class="font-bold text-sm dark:text-white text-black">{{ $t['name'] ?? '' }}</div>
                        <div class="font-mono text-[10px] text-zinc-500 mt-0.5">
                            <span class="lang-en">{{ $t['role_en'] ?? '' }}</span>
                            <span class="lang-id">{{ $t['role_id'] ?? ($t['role_en'] ?? '') }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- PageSpeed & Engineering Benchmarks Showcase (24h Auto-Synced) -->
        @php
            $ps = $data['pagespeed'] ?? [];
            $psPerf = (int) ($ps['performance'] ?? 94);
            $psAcc = (int) ($ps['accessibility'] ?? 96);
            $psBp = (int) ($ps['best_practices'] ?? 100);
            $psSeo = (int) ($ps['seo'] ?? 100);
        @endphp
        <div id="benchmarks" data-fetched-at="{{ (int) ($ps['fetched_at'] ?? 0) }}" class="mb-16 md:mb-20 dark:bg-[#121212]/90 bg-white/90 border dark:border-emerald-500/25 border-emerald-500/20 rounded-2xl p-6 md:p-8 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)]" data-aos="fade-up">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                <div>
                    <div class="font-mono text-[10px] text-emerald-500 tracking-widest uppercase mb-1 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        LIGHTHOUSE // 24H AUTO-SYNCED BENCHMARKS
                    </div>
                    <h2 class="text-2xl md:text-3xl font-bold dark:text-white text-black tracking-tight uppercase">
                        <span class="lang-en">PageSpeed &amp; Engineering Quality</span>
                        <span class="lang-id">Performa &amp; Standar Rekayasa Web</span>
                    </h2>
                </div>
                <div class="flex flex-wrap items-center gap-2.5 self-start md:self-auto">
                    <span id="ps-sync-badge" class="font-mono text-[10px] uppercase tracking-wider px-3 py-1.5 rounded-full dark:bg-white/[0.04] bg-black/[0.04] border dark:border-white/10 border-black/10 dark:text-zinc-300 text-zinc-700">
                        SYNCED: {{ $ps['checked_at'] ?? 'Verified Baseline' }}
                    </span>
                    <button type="button" onclick="refreshPageSpeedMetrics(true)" id="ps-refresh-btn" class="font-mono text-[10px] uppercase tracking-wider px-3.5 py-1.5 rounded-full dark:bg-emerald-500/15 bg-emerald-500/10 border border-emerald-500/35 dark:text-emerald-300 text-emerald-700 hover:bg-emerald-500/25 transition-all cursor-pointer">
                        &#8635; Refresh 24h Probe
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
                <div class="dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-white/10 border-black/10 rounded-xl p-4 flex items-center justify-between gap-3">
                    <div>
                        <div class="font-mono text-[10px] text-zinc-500 uppercase tracking-widest">PERFORMANCE</div>
                        <div id="ps-val-perf" class="text-3xl md:text-4xl font-bold text-emerald-400 mt-1">{{ $psPerf }}</div>
                    </div>
                    <div class="w-11 h-11 rounded-full border-2 border-emerald-500/50 bg-emerald-500/10 flex items-center justify-center font-mono text-xs font-bold text-emerald-400 shrink-0">/100</div>
                </div>
                <div class="dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-white/10 border-black/10 rounded-xl p-4 flex items-center justify-between gap-3">
                    <div>
                        <div class="font-mono text-[10px] text-zinc-500 uppercase tracking-widest">ACCESSIBILITY</div>
                        <div id="ps-val-acc" class="text-3xl md:text-4xl font-bold text-emerald-400 mt-1">{{ $psAcc }}</div>
                    </div>
                    <div class="w-11 h-11 rounded-full border-2 border-emerald-500/50 bg-emerald-500/10 flex items-center justify-center font-mono text-xs font-bold text-emerald-400 shrink-0">/100</div>
                </div>
                <div class="dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-white/10 border-black/10 rounded-xl p-4 flex items-center justify-between gap-3">
                    <div>
                        <div class="font-mono text-[10px] text-zinc-500 uppercase tracking-widest">BEST PRACTICES</div>
                        <div id="ps-val-bp" class="text-3xl md:text-4xl font-bold text-emerald-400 mt-1">{{ $psBp }}</div>
                    </div>
                    <div class="w-11 h-11 rounded-full border-2 border-emerald-500/50 bg-emerald-500/10 flex items-center justify-center font-mono text-xs font-bold text-emerald-400 shrink-0">/100</div>
                </div>
                <div class="dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-white/10 border-black/10 rounded-xl p-4 flex items-center justify-between gap-3">
                    <div>
                        <div class="font-mono text-[10px] text-zinc-500 uppercase tracking-widest">SEO SCORE</div>
                        <div id="ps-val-seo" class="text-3xl md:text-4xl font-bold text-emerald-400 mt-1">{{ $psSeo }}</div>
                    </div>
                    <div class="w-11 h-11 rounded-full border-2 border-emerald-500/50 bg-emerald-500/10 flex items-center justify-center font-mono text-xs font-bold text-emerald-400 shrink-0">/100</div>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-4 border-t dark:border-white/10 border-black/10 font-mono text-xs">
                <div class="dark:bg-white/[0.02] bg-black/[0.02] rounded-lg px-3.5 py-2.5 flex items-center justify-between">
                    <span class="text-zinc-500">LCP</span>
                    <span id="ps-metric-lcp" class="font-bold text-emerald-400">{{ $ps['lcp'] ?? '1.8 s' }}</span>
                </div>
                <div class="dark:bg-white/[0.02] bg-black/[0.02] rounded-lg px-3.5 py-2.5 flex items-center justify-between">
                    <span class="text-zinc-500">TBT</span>
                    <span id="ps-metric-tbt" class="font-bold text-emerald-400">{{ $ps['tbt'] ?? '0 ms' }}</span>
                </div>
                <div class="dark:bg-white/[0.02] bg-black/[0.02] rounded-lg px-3.5 py-2.5 flex items-center justify-between">
                    <span class="text-zinc-500">CLS</span>
                    <span id="ps-metric-cls" class="font-bold text-emerald-400">{{ $ps['cls'] ?? '0' }}</span>
                </div>
                <div class="dark:bg-white/[0.02] bg-black/[0.02] rounded-lg px-3.5 py-2.5 flex items-center justify-between">
                    <span class="text-zinc-500">AUTO-REFRESH</span>
                    <span class="font-bold dark:text-zinc-200 text-zinc-800">EVERY 24H</span>
                </div>
            </div>
        </div>

        <!-- Work Process ("How I Work") & Interactive FAQ Section -->
        <div id="workflow" class="mb-16 md:mb-20" data-aos="fade-up">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <!-- Left: 4-Step Execution Process -->
                <div class="lg:col-span-6">
                    <div class="mb-6">
                        <div class="font-mono text-[10px] text-emerald-500 tracking-widest uppercase mb-2">EXECUTION PIPELINE // HOW I WORK</div>
                        <h2 class="text-3xl md:text-4xl font-bold dark:text-white text-black tracking-tight uppercase">
                            <span class="lang-en">Structured Delivery Process</span>
                            <span class="lang-id">Alur Kerja Terstruktur</span>
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="interactive-card dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-xl p-5">
                            <div class="font-mono text-[10px] text-emerald-400 uppercase tracking-widest mb-2">01 // DISCOVERY &amp; SCOPING</div>
                            <h3 class="text-base font-bold dark:text-white text-black mb-1.5">
                                <span class="lang-en">Requirement Mapping</span>
                                <span class="lang-id">Pemetaan Kebutuhan</span>
                            </h3>
                            <p class="text-xs dark:text-zinc-400 text-zinc-600 leading-relaxed">
                                <span class="lang-en">Aligning business goals, user flows, timeline, and budget with clear technical milestones before writing code.</span>
                                <span class="lang-id">Menyelaraskan target bisnis, alur pengguna, jadwal, dan estimasi biaya dalam milestone yang jelas.</span>
                            </p>
                        </div>
                        <div class="interactive-card dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-xl p-5">
                            <div class="font-mono text-[10px] text-emerald-400 uppercase tracking-widest mb-2">02 // UI/UX &amp; DATABASE</div>
                            <h3 class="text-base font-bold dark:text-white text-black mb-1.5">
                                <span class="lang-en">System Blueprint</span>
                                <span class="lang-id">Desain UI &amp; Arsitektur DB</span>
                            </h3>
                            <p class="text-xs dark:text-zinc-400 text-zinc-600 leading-relaxed">
                                <span class="lang-en">Crafting Figma wireframes, relational SQL schemas, and API contracts so implementation stays predictable.</span>
                                <span class="lang-id">Merancang prototipe Figma, skema database relasional, dan struktur API agar eksekusi presisi.</span>
                            </p>
                        </div>
                        <div class="interactive-card dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-xl p-5">
                            <div class="font-mono text-[10px] text-emerald-400 uppercase tracking-widest mb-2">03 // FULL-STACK BUILD</div>
                            <h3 class="text-base font-bold dark:text-white text-black mb-1.5">
                                <span class="lang-en">Iterative Engineering</span>
                                <span class="lang-id">Pengembangan &amp; Tracking</span>
                            </h3>
                            <p class="text-xs dark:text-zinc-400 text-zinc-600 leading-relaxed">
                                <span class="lang-en">Clean Laravel/Flutter/IoT sprints with automated feature tests and live Client Tracker progress visibility.</span>
                                <span class="lang-id">Pengembangan bertahap berbasis Laravel/Flutter/IoT dengan pengujian otomatis dan pantauan progres via /track.</span>
                            </p>
                        </div>
                        <div class="interactive-card dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-xl p-5">
                            <div class="font-mono text-[10px] text-emerald-400 uppercase tracking-widest mb-2">04 // PERFORMANCE &amp; DEPLOY</div>
                            <h3 class="text-base font-bold dark:text-white text-black mb-1.5">
                                <span class="lang-en">Launch &amp; Handover</span>
                                <span class="lang-id">Optimasi &amp; Rilis Produksi</span>
                            </h3>
                            <p class="text-xs dark:text-zinc-400 text-zinc-600 leading-relaxed">
                                <span class="lang-en">Lighthouse optimization (90+ target), SSL/cloud deployment, documentation, and post-launch warranty support.</span>
                                <span class="lang-id">Optimasi kecepatan Lighthouse (target 90+), deploy cloud, dokumentasi, dan garansi maintenance pasca-rilis.</span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right: Interactive FAQ Accordion -->
                <div class="lg:col-span-6">
                    <div class="mb-6">
                        <div class="font-mono text-[10px] text-zinc-500 tracking-widest uppercase mb-2">CLARITY // FREQUENTLY ASKED</div>
                        <h2 class="text-3xl md:text-4xl font-bold dark:text-white text-black tracking-tight uppercase">
                            <span class="lang-en">Client &amp; Recruiter FAQ</span>
                            <span class="lang-id">Pertanyaan Umum (FAQ)</span>
                        </h2>
                    </div>

                    @php
                        $faqs = [
                            [
                                'q_en' => 'How long does a typical web or mobile project take?',
                                'q_id' => 'Berapa lama estimasi pengerjaan proyek web atau mobile?',
                                'a_en' => 'Landing pages or company profiles typically take 1–2 weeks. Full-stack Laravel/React web apps or Flutter mobile integrations take 3–6 weeks depending on API and IoT complexity.',
                                'a_id' => 'Landing page atau company profile umumnya 1–2 minggu. Aplikasi web full-stack Laravel/React atau integrasi mobile Flutter membutuhkan 3–6 minggu tergantung kompleksitas API & fitur.',
                            ],
                            [
                                'q_en' => 'How do revisions and progress updates work?',
                                'q_id' => 'Bagaimana sistem revisi dan pemantauan progres?',
                                'a_en' => 'Every milestone includes up to 2–3 structured revision rounds. You also receive a unique /track code to monitor live milestone completion percentages anytime.',
                                'a_id' => 'Setiap milestone mencakup 2–3 kali revisi terstruktur. Klien juga mendapatkan kode unik /track untuk memantau persentase progres pengerjaan secara real-time.',
                            ],
                            [
                                'q_en' => 'Is there a bug-fix warranty after launch?',
                                'q_id' => 'Apakah ada garansi perbaikan bug setelah website/aplikasi rilis?',
                                'a_en' => 'Yes. All delivered projects include a 30-day post-launch bug-fix warranty and smooth handover of source code, database schema, and deployment guides.',
                                'a_id' => 'Ya. Semua proyek sudah termasuk garansi perbaikan bug selama 30 hari pasca-rilis beserta serah terima penuh source code, database, dan panduan deployment.',
                            ],
                            [
                                'q_en' => 'What primary tech stack do you specialize in?',
                                'q_id' => 'Tech stack utama apa yang paling sering Anda gunakan?',
                                'a_en' => 'Laravel (PHP 8.3), Tailwind CSS, JavaScript/React, MySQL/TiDB Cloud, Flutter & Dart for mobile, Python/Flask, and ESP32 microcontrollers for IoT telemetry.',
                                'a_id' => 'Laravel (PHP 8.3), Tailwind CSS, JavaScript/React, MySQL/TiDB Cloud, Flutter & Dart untuk mobile, Python/Flask, serta mikrokontroler ESP32 untuk sistem IoT.',
                            ],
                        ];
                    @endphp

                    <div class="space-y-3" id="faq-accordion">
                        @foreach($faqs as $fIdx => $faq)
                        <div class="dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-xl overflow-hidden">
                            <button type="button" onclick="toggleFaqItem(this)" aria-expanded="{{ $fIdx === 0 ? 'true' : 'false' }}" class="w-full px-5 py-4 text-left flex items-center justify-between gap-4 cursor-pointer hover:bg-white/[0.02] transition-colors">
                                <span class="text-sm font-semibold dark:text-white text-black">
                                    <span class="lang-en">{{ $faq['q_en'] }}</span>
                                    <span class="lang-id">{{ $faq['q_id'] }}</span>
                                </span>
                                <span class="faq-icon font-mono text-emerald-400 text-base shrink-0 transition-transform duration-200">{{ $fIdx === 0 ? '−' : '+' }}</span>
                            </button>
                            <div class="faq-panel {{ $fIdx === 0 ? '' : 'hidden' }} px-5 pb-4 text-xs md:text-sm dark:text-zinc-400 text-zinc-600 leading-relaxed border-t dark:border-white/5 border-black/5 pt-3">
                                <span class="lang-en">{{ $faq['a_en'] }}</span>
                                <span class="lang-id">{{ $faq['a_id'] }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Services & Contact Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12" id="services">
            
            <!-- Left Column: Services Catalog -->
            <div class="flex flex-col h-full">
                <div class="mb-8">
                    <div class="font-mono text-[10px] text-zinc-500 tracking-widest uppercase mb-2">CAPABILITY OFFERINGS</div>
                    <h2 class="text-3xl md:text-4xl font-bold dark:text-white text-black tracking-tight uppercase mb-3">SERVICES CATALOG</h2>
                    <p class="dark:text-zinc-400 text-zinc-600 text-sm leading-relaxed">
                        Delivering high-end execution with Swiss precision and rapid delivery cycles.
                    </p>
                </div>
                
                <div class="flex flex-col space-y-3 mb-8">
                    @foreach($data['catalogs'] ?? [] as $index => $catalog)
                    <!-- Service {{ $index + 1 }} -->
                    <div class="interactive-card dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-xl p-5 md:p-6 flex flex-col group cursor-pointer shadow-[inset_0_1px_0_rgba(255,255,255,0.06)]" data-aos="fade-up" data-aos-delay="{{ $index * 90 }}">
                        <div class="flex justify-between items-start">
                            <div class="flex gap-4 items-start">
                                <div class="font-mono text-[10px] dark:text-emerald-400 text-emerald-600 font-bold mt-1.5 shrink-0">{{ sprintf('%02d', $index + 1) }}</div>
                                <div>
                                    <h3 class="text-lg font-bold dark:text-white text-black mb-1">
                                        <span class="lang-en">{{ $catalog['title_en'] }}</span>
                                        <span class="lang-id">{{ $catalog['title_id'] ?? $catalog['title_en'] }}</span>
                                    </h3>
                                    <p class="dark:text-zinc-400 text-zinc-600 text-sm leading-relaxed">
                                        <span class="lang-en">{{ $catalog['description_en'] }}</span>
                                        <span class="lang-id">{{ $catalog['description_id'] ?? $catalog['description_en'] }}</span>
                                    </p>
                                </div>
                            </div>
                            <div class="dark:text-zinc-500 text-zinc-400 group-hover:dark:text-white group-hover:text-black transition-colors shrink-0 ml-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="miter"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div class="mt-auto flex justify-between items-center font-mono text-[10px] dark:text-zinc-400 text-zinc-500 tracking-widest uppercase">
                    <div class="flex items-center gap-2"><div class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></div>CMS SYNC: ACTIVE</div>
                    <div class="dark:text-emerald-400 text-emerald-600">LATENCY: 12MS</div>
                </div>
            </div>

            <!-- Right Column: Collaboration / Contact Form -->
            <div class="flex flex-col h-full" id="contact">
                <div class="contact-flip-scene w-full">
                    <div id="contact-flip-card" class="contact-flip-inner">
                        <!-- Front Face: Contact Form -->
                        <div class="contact-face contact-face-front dark:bg-[#121212] bg-white border dark:border-white/15 border-black/10 rounded-xl p-6 md:p-8 flex flex-col shadow-[inset_0_1px_0_rgba(255,255,255,0.06)] w-full">
                            <div class="flex justify-between items-start mb-8">
                                <div>
                                    <div class="font-mono text-[10px] dark:text-emerald-400 text-emerald-600 tracking-widest uppercase mb-2 flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        TRANSMISSION // INQUIRY
                                    </div>
                                    <h2 class="text-3xl font-bold dark:text-white text-black tracking-tight uppercase">START A COLLABORATION</h2>
                                </div>
                                <div class="dark:text-emerald-400 text-emerald-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="miter"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                                </div>
                            </div>
                            
                            <form class="flex flex-col gap-6" id="contact-form">
                                <input type="text" id="contact-website" name="website" tabindex="-1" autocomplete="off" class="sr-only" aria-hidden="true">
                                <div id="contact-status" class="hidden"></div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Name -->
                                    <div class="flex flex-col gap-2">
                                        <label for="contact-name" class="font-mono text-[10px] dark:text-zinc-400 text-zinc-500 tracking-widest uppercase">FULL NAME *</label>
                                        <input type="text" id="contact-name" placeholder="e.g. John Doe" class="dark:bg-[#0a0a0a] bg-zinc-50 dark:text-white text-black border dark:border-[#222] border-zinc-200 px-4 py-3 rounded-md text-sm focus:outline-none focus:border-emerald-500/60 transition-all placeholder:text-zinc-600" required>
                                    </div>
                                    <!-- Email -->
                                    <div class="flex flex-col gap-2">
                                        <label for="contact-email" class="font-mono text-[10px] dark:text-zinc-400 text-zinc-500 tracking-widest uppercase">EMAIL ADDRESS *</label>
                                        <input type="email" id="contact-email" placeholder="e.g. name@domain.com" class="dark:bg-[#0a0a0a] bg-zinc-50 dark:text-white text-black border dark:border-[#222] border-zinc-200 px-4 py-3 rounded-md text-sm focus:outline-none focus:border-emerald-500/60 transition-all placeholder:text-zinc-600" required>
                                    </div>
                                </div>
                                
                                <!-- Category -->
                                <div class="flex flex-col gap-2">
                                    <label for="contact-category" class="font-mono text-[10px] dark:text-zinc-400 text-zinc-500 tracking-widest uppercase">PROJECT SCOPE / CATEGORY</label>
                                    <select id="contact-category" class="dark:bg-[#0a0a0a] bg-zinc-50 dark:text-white text-black border dark:border-[#222] border-zinc-200 px-4 py-3 rounded-md text-sm focus:outline-none focus:border-emerald-500/60 transition-colors">
                                        <option>Full Web Development (Design & Code)</option>
                                        <option>UI/UX Design Only</option>
                                        <option>Branding & Identity</option>
                                        <option>Other / Custom Consultation</option>
                                    </select>
                                </div>
                                
                                <!-- Message -->
                                <div class="flex flex-col gap-2">
                                    <label for="contact-message" class="font-mono text-[10px] dark:text-zinc-400 text-zinc-500 tracking-widest uppercase">MESSAGE & REQUIREMENTS *</label>
                                    <textarea id="contact-message" placeholder="Briefly describe your objectives, timeframe, and deliverables..." rows="4" class="dark:bg-[#0a0a0a] bg-zinc-50 dark:text-white text-black border dark:border-[#222] border-zinc-200 px-4 py-3 rounded-md text-sm focus:outline-none focus:border-emerald-500/60 transition-all placeholder:text-zinc-600 resize-y" required></textarea>
                                </div>
                                
                                <!-- Submit Area -->
                                <div class="flex flex-col sm:flex-row justify-between items-center mt-2 gap-4">
                                    <a href="{{ route('book.show') }}" class="font-mono text-[10px] dark:text-emerald-400 text-emerald-600 hover:underline tracking-widest uppercase text-center sm:text-left">
                                        PREFER A CALL? SCHEDULE A SLOT &rarr;
                                    </a>
                                    <button type="button" onclick="submitInquiry()" id="btn-submit-inquiry" class="overflow-hidden backdrop-blur-md dark:bg-emerald-500/20 bg-emerald-500/15 border border-emerald-500/40 dark:text-emerald-300 text-emerald-700 font-bold text-sm px-6 py-3 rounded-xl flex items-center gap-2.5 hover:bg-emerald-500/30 transition-all shadow-lg shadow-emerald-500/10 w-full sm:w-auto justify-center cursor-pointer">
                                        <span id="send-btn-label">Send Message</span>
                                        <svg id="send-plane-icon" xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Back Face: Transmission Confirmed -->
                        <div class="contact-face contact-face-back dark:bg-[#121212] bg-white border dark:border-emerald-500/35 border-emerald-500/30 rounded-xl p-6 md:p-8 flex flex-col justify-between shadow-[0_0_40px_rgba(16,185,129,0.08),inset_0_1px_0_rgba(255,255,255,0.08)]">
                            <div class="flex justify-between items-center">
                                <div class="font-mono text-[10px] dark:text-emerald-400 text-emerald-600 tracking-widest uppercase flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    TRANSMISSION // CONFIRMED
                                </div>
                                <span class="font-mono text-[10px] px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 dark:text-emerald-300 text-emerald-700 uppercase">
                                    200 OK
                                </span>
                            </div>

                            <div class="flex flex-col items-center text-center my-auto py-8 px-2">
                                <div class="w-20 h-20 rounded-2xl bg-emerald-500/15 border border-emerald-500/35 flex items-center justify-center dark:text-emerald-400 text-emerald-600 mb-6 shadow-lg shadow-emerald-500/10">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="animate-plane-hover">
                                        <line x1="22" y1="2" x2="11" y2="13"></line>
                                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                                    </svg>
                                </div>

                                <h3 class="text-2xl md:text-3xl font-bold dark:text-white text-black tracking-tight mb-3">
                                    <span class="lang-en">Thank You! Message Sent</span>
                                    <span class="lang-id">Terima Kasih! Pesan Terkirim</span>
                                </h3>

                                <p class="dark:text-zinc-400 text-zinc-600 text-sm md:text-base leading-relaxed max-w-md mb-6">
                                    <span class="lang-en">
                                        Your inquiry has been transmitted successfully. Please check your inbox periodically at
                                        <span id="submitted-email-en" class="font-mono dark:text-emerald-400 text-emerald-600 font-semibold break-all"></span>
                                        for our reply.
                                    </span>
                                    <span class="lang-id">
                                        Pesan Anda sudah berhasil dikirim. Silakan cek berkala email Anda di
                                        <span id="submitted-email-id" class="font-mono dark:text-emerald-400 text-emerald-600 font-semibold break-all"></span>
                                        untuk balasan dari kami.
                                    </span>
                                </p>

                                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full dark:bg-white/[0.04] bg-black/[0.04] border dark:border-white/10 border-black/10 font-mono text-[10px] dark:text-zinc-400 text-zinc-500 uppercase tracking-wider">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    <span class="lang-en">Estimated Response: &lt; 24 Hours</span>
                                    <span class="lang-id">Estimasi Balasan: &lt; 24 Jam</span>
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pt-5 border-t dark:border-white/10 border-black/10">
                                <div class="font-mono text-[9px] dark:text-zinc-500 text-zinc-400 tracking-widest uppercase">
                                    ARCH.01 // ENCRYPTED LOGGED
                                </div>
                                <button type="button" onclick="flipContactBack()" class="group backdrop-blur-md dark:bg-emerald-500/20 bg-emerald-500/15 border border-emerald-500/40 dark:text-emerald-300 text-emerald-700 font-bold text-sm px-6 py-3 rounded-xl flex items-center gap-2.5 hover:bg-emerald-500/30 transition-all shadow-lg shadow-emerald-500/10 w-full sm:w-auto justify-center cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                                    <span class="lang-en">Send Another Message</span>
                                    <span class="lang-id">Kirim Pesan Lagi</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Direct Channels & SLA Card (Balances column height with Services Catalog) -->
                <div class="interactive-card mt-4 dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-xl p-5 md:p-6 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)] grid grid-cols-1 sm:grid-cols-3 gap-4 items-center">
                    <div>
                        <div class="font-mono text-[9px] text-zinc-500 tracking-widest uppercase mb-1">DIRECT_EMAIL</div>
                        <a href="mailto:{{ $data['contact_email'] ?? 'muhammad.irfnak@gmail.com' }}" class="text-xs font-semibold dark:text-zinc-200 text-zinc-800 hover:text-emerald-500 transition-colors truncate block">
                            {{ $data['contact_email'] ?? 'muhammad.irfnak@gmail.com' }}
                        </a>
                    </div>
                    <div>
                        <div class="font-mono text-[9px] text-zinc-500 tracking-widest uppercase mb-1">RESPONSE_SLA</div>
                        <div class="text-xs font-semibold dark:text-emerald-400 text-emerald-600 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span class="lang-en">&lt; 24 Hours</span>
                            <span class="lang-id">&lt; 24 Jam</span>
                        </div>
                    </div>
                    <div class="sm:text-right">
                        <div class="font-mono text-[9px] text-zinc-500 tracking-widest uppercase mb-1">SOURCE_CODE</div>
                        <a href="https://github.com/Irpanai" target="_blank" rel="noopener noreferrer" class="font-mono text-xs font-bold dark:text-white text-black hover:text-emerald-500 transition-colors inline-flex items-center gap-1">
                            github.com/Irpanai &nearr;
                        </a>
                    </div>
                </div>
                
                <div class="mt-auto pt-6 flex flex-col sm:flex-row sm:justify-between items-center gap-2 font-mono text-[9px] dark:text-zinc-500 text-zinc-400 tracking-widest uppercase px-2 text-center">
                    <div>CONTENT MANAGED DYNAMICALLY VIA CONTROL PANEL</div>
                    <div>NODE: ID_BDJ_01</div>
                </div>
            </div>
        </div>

        <!-- Interactive Project Scope & Timeline Estimator (Full-Width Strip) -->
        <div class="mt-10 dark:bg-[#121212]/90 bg-white/90 border dark:border-emerald-500/25 border-emerald-500/20 rounded-2xl p-6 md:p-8 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)]" id="scope-estimator">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-5 mb-6 border-b dark:border-white/10 border-black/10">
                <div>
                    <div class="font-mono text-[10px] text-emerald-500 tracking-widest uppercase">INTERACTIVE // SCOPE ESTIMATOR</div>
                    <h3 class="text-lg md:text-xl font-bold dark:text-white text-black mt-0.5">
                        <span class="lang-en">Quick Project Brief &amp; Timeline</span>
                        <span class="lang-id">Estimasi Scope &amp; Durasi Proyek</span>
                    </h3>
                </div>
                <span id="est-duration-badge" class="font-mono text-xs px-3.5 py-1.5 rounded-full bg-emerald-500/15 border border-emerald-500/35 dark:text-emerald-300 text-emerald-700 w-max shrink-0">2–3 WEEKS</span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end">
                <div class="lg:col-span-5">
                    <div class="font-mono text-[10px] text-zinc-500 uppercase mb-2">1. Project Type</div>
                    <div class="grid grid-cols-2 gap-2" id="est-type-group">
                        <button type="button" data-est-type="Full Web Development (Design & Code)" data-weeks="3" class="est-type-btn px-3 py-2.5 rounded-lg text-xs font-medium text-left border border-emerald-500/50 bg-emerald-500/15 dark:text-emerald-300 text-emerald-700 cursor-pointer">Web Platform / SaaS</button>
                        <button type="button" data-est-type="UI/UX Design Only" data-weeks="1" class="est-type-btn px-3 py-2.5 rounded-lg text-xs font-medium text-left border dark:border-white/10 border-black/10 dark:text-zinc-300 text-zinc-700 cursor-pointer">Landing Page / UI/UX</button>
                        <button type="button" data-est-type="Other / Custom Consultation" data-weeks="4" class="est-type-btn px-3 py-2.5 rounded-lg text-xs font-medium text-left border dark:border-white/10 border-black/10 dark:text-zinc-300 text-zinc-700 cursor-pointer">Mobile App (Flutter)</button>
                        <button type="button" data-est-type="Other / Custom Consultation" data-weeks="3" class="est-type-btn px-3 py-2.5 rounded-lg text-xs font-medium text-left border dark:border-white/10 border-black/10 dark:text-zinc-300 text-zinc-700 cursor-pointer">IoT / Automation</button>
                    </div>
                </div>
                <div class="lg:col-span-4">
                    <div class="font-mono text-[10px] text-zinc-500 uppercase mb-2">2. Add-On Modules</div>
                    <div class="flex flex-wrap gap-2">
                        <label class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg dark:bg-white/5 bg-black/5 border dark:border-white/10 border-black/10 text-xs cursor-pointer">
                            <input type="checkbox" class="est-addon accent-emerald-500" value="CMS Admin Panel" data-weeks="1"> CMS Panel
                        </label>
                        <label class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg dark:bg-white/5 bg-black/5 border dark:border-white/10 border-black/10 text-xs cursor-pointer">
                            <input type="checkbox" class="est-addon accent-emerald-500" value="WhatsApp / Telegram Bot" data-weeks="1"> WA / Telegram Bot
                        </label>
                        <label class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg dark:bg-white/5 bg-black/5 border dark:border-white/10 border-black/10 text-xs cursor-pointer">
                            <input type="checkbox" class="est-addon accent-emerald-500" value="AI Chat Assistant" data-weeks="1"> AI Assistant
                        </label>
                        <label class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg dark:bg-white/5 bg-black/5 border dark:border-white/10 border-black/10 text-xs cursor-pointer">
                            <input type="checkbox" class="est-addon accent-emerald-500" value="SEO & PageSpeed Tuning" data-weeks="0"> SEO &amp; Speed 90+
                        </label>
                    </div>
                </div>
                <div class="lg:col-span-3">
                    <button type="button" onclick="applyScopeBrief()" class="w-full py-3 px-4 rounded-xl dark:bg-emerald-500/20 bg-emerald-500/15 border border-emerald-500/40 dark:text-emerald-300 text-emerald-700 hover:bg-emerald-500/30 font-semibold text-xs font-mono uppercase tracking-wider transition-colors cursor-pointer">
                        <span class="lang-en">Use Brief in Contact Form &uarr;</span>
                        <span class="lang-id">Gunakan Brief ke Form Kontak &uarr;</span>
                    </button>
                </div>
            </div>
        </div>
        
        </div> <!-- End of inner max-w container -->
    </div> <!-- End of full-width unified wrapper -->
    </main>
    
    <!-- Re-open main max-w container for Footer -->
    <div class="max-w-[1800px] mx-auto px-6 md:px-12 pb-20 relative z-10 w-full">
        
        @include('partials.footer', ['data' => $data])
        
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div id="mobile-sidebar" class="fixed inset-0 z-[60] transform translate-x-full transition-transform duration-300 lg:hidden" style="visibility: hidden;">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="toggleMobileMenu()"></div>
        <!-- Sidebar Content -->
        <div class="absolute top-0 right-0 w-64 h-full dark:bg-[#0a0a0a] bg-white border-l dark:border-[#222] border-zinc-200 shadow-2xl flex flex-col p-6">
            <div class="flex justify-between items-center mb-10">
                <div class="font-bold tracking-widest uppercase text-sm dark:text-white text-black">MENU</div>
                <button onclick="toggleMobileMenu()" class="dark:bg-[#1a1a1a] bg-zinc-100 border dark:border-[#333] border-zinc-200 dark:text-white text-black w-8 h-8 rounded-full flex items-center justify-center transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <div class="flex flex-col gap-4 text-base font-medium">
                <a href="#about" onclick="toggleMobileMenu()" class="dark:text-zinc-300 text-zinc-700 hover:text-black dark:hover:text-white transition-colors border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">About</span><span class="lang-id">Tentang</span></a>
                <a href="#skills" onclick="toggleMobileMenu()" class="dark:text-zinc-300 text-zinc-700 hover:text-black dark:hover:text-white transition-colors border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Skills</span><span class="lang-id">Keahlian</span></a>
                <a href="#experience" onclick="toggleMobileMenu()" class="dark:text-zinc-300 text-zinc-700 hover:text-black dark:hover:text-white transition-colors border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Experience</span><span class="lang-id">Pengalaman</span></a>
                <a href="#portfolio" onclick="toggleMobileMenu()" class="dark:text-zinc-300 text-zinc-700 hover:text-black dark:hover:text-white transition-colors border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Portfolio</span><span class="lang-id">Portofolio</span></a>
                <a href="#contact" onclick="toggleMobileMenu()" class="dark:text-zinc-300 text-zinc-700 hover:text-black dark:hover:text-white transition-colors border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Contact</span><span class="lang-id">Kontak</span></a>
                <a href="{{ route('journey') }}" onclick="toggleMobileMenu()" class="dark:text-zinc-300 text-zinc-700 hover:text-black dark:hover:text-white transition-colors border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Journey</span><span class="lang-id">Perjalanan</span></a>
                <a href="{{ route('notes.index') }}" onclick="toggleMobileMenu()" class="dark:text-zinc-300 text-zinc-700 hover:text-black dark:hover:text-white transition-colors border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Notes</span><span class="lang-id">Catatan</span></a>
                <a href="{{ route('book.show') }}" onclick="toggleMobileMenu()" class="dark:text-emerald-400 text-emerald-600 font-semibold transition-colors border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Schedule</span><span class="lang-id">Jadwal</span></a>
                <a href="{{ route('certificates.index') }}" onclick="toggleMobileMenu()" class="dark:text-zinc-300 text-zinc-700 hover:text-black dark:hover:text-white transition-colors border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Certificates</span><span class="lang-id">Sertifikat</span></a>
                <a href="{{ route('card.show') }}" onclick="toggleMobileMenu()" class="dark:text-zinc-300 text-zinc-700 hover:text-black dark:hover:text-white transition-colors border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Digital Card</span><span class="lang-id">Kartu Digital</span></a>
                <a href="{{ route('cv.view') }}" target="_blank" rel="noopener noreferrer" class="dark:text-emerald-400 text-emerald-600 font-semibold transition-colors pb-3 flex items-center justify-between"><span class="lang-en">View CV (PDF) &nearr;</span><span class="lang-id">Lihat CV (PDF) &nearr;</span></a>
            </div>
            <div class="mt-auto flex flex-col gap-4">
                <!-- Mobile Language Toggle in Sidebar -->
                <div class="dark:bg-[#1a1a1a] bg-zinc-100 border dark:border-[#333] border-zinc-200 rounded-full p-1 flex justify-between text-xs font-mono cursor-pointer" onclick="toggleLang()">
                    <span id="lang-en-sidebar-btn" class="dark:bg-white bg-black dark:text-black text-white px-6 py-2.5 rounded-full font-bold transition-colors w-1/2 text-center">EN</span>
                    <span id="lang-id-sidebar-btn" class="dark:text-zinc-400 text-zinc-500 px-6 py-2.5 rounded-full transition-colors w-1/2 text-center">ID</span>
                </div>
                
                <a href="/dashboard" class="dark:bg-white bg-black dark:text-black text-white px-4 py-3 rounded-full text-center font-bold text-xs uppercase tracking-widest flex items-center justify-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-zinc-400"></span> CMS PANEL
                </a>
            </div>
        </div>
    </div>

    <!-- Portfolio Modal -->
    <div id="portfolio-modal" class="fixed inset-0 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300 bg-black/80 backdrop-blur-sm p-4 md:p-8">
        <div class="dark:bg-[#121212] bg-white w-full max-w-5xl max-h-[90vh] overflow-y-auto rounded-xl border dark:border-[#333] border-zinc-300 flex flex-col relative shadow-2xl transform scale-95 transition-transform duration-300" id="portfolio-modal-content">
            <button onclick="closePortfolioModal()" class="absolute top-4 right-4 z-10 dark:bg-black/50 bg-white/50 backdrop-blur-md p-2 rounded-full dark:text-white text-black hover:bg-zinc-200 dark:hover:bg-zinc-800 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
            <div class="w-full h-64 md:h-96 relative border-b dark:border-[#333] border-zinc-200">
                <img id="modal-image" src="" alt="" class="w-full h-full object-cover">
            </div>
            <div class="p-8 md:p-12 flex flex-col md:flex-row gap-12">
                <div class="flex-grow">
                    <div class="font-mono text-[10px] text-zinc-500 tracking-widest uppercase mb-4" id="modal-category">CATEGORY</div>
                    <h2 class="text-3xl md:text-5xl font-bold dark:text-white text-black tracking-tight uppercase mb-6" id="modal-title">PROJECT TITLE</h2>
                    <p class="dark:text-zinc-400 text-zinc-600 text-base md:text-lg leading-relaxed mb-8" id="modal-desc">
                        Project description...
                    </p>
                    <div class="flex gap-2 flex-wrap mb-8" id="modal-tags">
                        <!-- Tags will be populated here -->
                    </div>
                </div>
                <div class="md:w-64 shrink-0 flex flex-col gap-6">
                    <div>
                        <div class="font-mono text-[10px] dark:text-zinc-500 text-zinc-400 tracking-widest uppercase mb-2">YEAR</div>
                        <div class="font-bold dark:text-white text-black" id="modal-year">2024</div>
                    </div>
                    <div>
                        <div class="font-mono text-[10px] dark:text-zinc-500 text-zinc-400 tracking-widest uppercase mb-2">ROLE / EXPERTISE</div>
                        <div class="font-bold dark:text-white text-black">End-to-End Product Design & Engineering</div>
                    </div>
                    <div class="mt-4 pt-6 border-t dark:border-[#333] border-zinc-200 flex flex-col gap-3">
                        <a href="#" id="modal-case-study-link" class="w-full backdrop-blur-md dark:bg-emerald-500/20 bg-emerald-500/15 border border-emerald-500/40 dark:text-emerald-300 text-emerald-700 font-bold text-sm px-6 py-3.5 rounded-xl flex items-center justify-between hover:bg-emerald-500/30 transition-all">
                            <span class="lang-en">Full Case Study</span>
                            <span class="lang-id">Studi Kasus Lengkap</span>
                            <span>&rarr;</span>
                        </a>
                        <a href="#" id="modal-link" target="_blank" class="w-full dark:bg-white bg-black dark:text-black text-white font-bold text-sm px-6 py-3.5 rounded-xl flex items-center justify-between dark:hover:bg-zinc-200 hover:bg-zinc-800 transition-colors">
                            Visit Live Site <span>&#9655;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts for Interaction -->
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

        // Contact Form Submission & 3D Flip Confirmation
        const contactFieldIds = ['contact-name', 'contact-email', 'contact-message'];
        contactFieldIds.forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener('input', () => {
                    el.classList.remove('border-red-500/70', 'ring-2', 'ring-red-500/15');
                });
            }
        });

        function showContactAlert(titleEn, titleId, descEn, descId) {
            const statusEl = document.getElementById('contact-status');
            statusEl.className = "backdrop-blur-md bg-red-500/10 dark:bg-red-500/12 border border-red-500/35 rounded-xl px-4 py-3.5 flex items-start justify-between gap-3 shadow-lg shadow-red-500/5";
            statusEl.innerHTML = `
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-red-500/20 border border-red-500/30 flex items-center justify-center text-red-500 dark:text-red-400 shrink-0 mt-0.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                    </div>
                    <div class="text-xs leading-relaxed">
                        <div class="font-bold text-red-600 dark:text-red-300 uppercase tracking-wider font-mono text-[10px] mb-0.5">
                            <span class="lang-en">${titleEn}</span>
                            <span class="lang-id">${titleId}</span>
                        </div>
                        <div class="text-red-700/90 dark:text-red-200/80 font-medium">
                            <span class="lang-en">${descEn}</span>
                            <span class="lang-id">${descId}</span>
                        </div>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('contact-status').classList.add('hidden')" class="text-red-400 hover:text-red-300 transition-colors p-1 cursor-pointer shrink-0" aria-label="Close alert">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            `;
            const flipCard = document.getElementById('contact-flip-card');
            if (flipCard) {
                flipCard.classList.remove('animate-card-shake');
                void flipCard.offsetWidth;
                flipCard.classList.add('animate-card-shake');
            }
        }

        function flipContactBack() {
            const flipCard = document.getElementById('contact-flip-card');
            const statusEl = document.getElementById('contact-status');
            const btn = document.getElementById('btn-submit-inquiry');
            const planeMarkup = '<span id="send-btn-label">Send Message</span> <svg id="send-plane-icon" xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>';

            if (flipCard) flipCard.classList.remove('is-flipped');
            if (statusEl) {
                statusEl.className = 'hidden';
                statusEl.innerHTML = '';
            }
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = planeMarkup;
            }
            setTimeout(() => {
                const nameInput = document.getElementById('contact-name');
                if (nameInput) nameInput.focus();
            }, 450);
        }

        function submitInquiry() {
            const nameEl = document.getElementById('contact-name');
            const emailEl = document.getElementById('contact-email');
            const messageEl = document.getElementById('contact-message');
            const name = nameEl.value.trim();
            const email = emailEl.value.trim();
            const category = document.getElementById('contact-category').value;
            const message = messageEl.value.trim();
            const website = document.getElementById('contact-website')?.value || '';
            const statusEl = document.getElementById('contact-status');
            const btn = document.getElementById('btn-submit-inquiry');

            const planeMarkup = '<span id="send-btn-label">Send Message</span> <svg id="send-plane-icon" xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>';

            [nameEl, emailEl, messageEl].forEach(el => el.classList.remove('border-red-500/70', 'ring-2', 'ring-red-500/15'));

            if (!name || !email || !message) {
                if (!name) nameEl.classList.add('border-red-500/70', 'ring-2', 'ring-red-500/15');
                if (!email) emailEl.classList.add('border-red-500/70', 'ring-2', 'ring-red-500/15');
                if (!message) messageEl.classList.add('border-red-500/70', 'ring-2', 'ring-red-500/15');
                showContactAlert(
                    'Validation Warning // Incomplete Fields',
                    'Peringatan Validasi // Data Belum Lengkap',
                    'Please fill in your full name, email address, and project message before sending.',
                    'Harap lengkapi nama lengkap, alamat email, dan pesan Anda sebelum mengirim.'
                );
                return;
            }

            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                emailEl.classList.add('border-red-500/70', 'ring-2', 'ring-red-500/15');
                showContactAlert(
                    'Validation Warning // Invalid Email',
                    'Peringatan Validasi // Email Tidak Valid',
                    'Please enter a valid email address so we can reply to your message.',
                    'Harap masukkan format alamat email yang valid agar kami dapat membalas pesan Anda.'
                );
                return;
            }

            statusEl.className = 'hidden';
            btn.disabled = true;
            btn.innerHTML = "<span id='send-btn-label'>Launching...</span> <svg id='send-plane-icon' xmlns='http://www.w3.org/2000/svg' width='15' height='15' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round' class='shrink-0'><line x1='22' y1='2' x2='11' y2='13'></line><polygon points='22 2 15 22 11 13 2 9 22 2'></polygon></svg>";

            fetch('/inquiry', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ name, email, category, message, website })
            }).then(r => r.json()).then(res => {
                if (res.success) {
                    const plane = document.getElementById('send-plane-icon');
                    const label = document.getElementById('send-btn-label');
                    if (plane) plane.classList.add('animate-plane-fly');
                    if (label) label.innerText = "Sent!";

                    const emailEn = document.getElementById('submitted-email-en');
                    const emailId = document.getElementById('submitted-email-id');
                    if (emailEn) emailEn.innerText = email;
                    if (emailId) emailId.innerText = email;

                    setTimeout(() => {
                        const flipCard = document.getElementById('contact-flip-card');
                        if (flipCard) flipCard.classList.add('is-flipped');
                        document.getElementById('contact-form').reset();
                        btn.disabled = false;
                        btn.innerHTML = planeMarkup;
                    }, 380);
                } else {
                    btn.disabled = false;
                    btn.innerHTML = planeMarkup;
                    showContactAlert(
                        'Transmission Error',
                        'Gagal Mengirim',
                        'An error occurred while sending your message. Please try again.',
                        'Terjadi kesalahan saat mengirim pesan. Silakan coba lagi.'
                    );
                }
            }).catch(() => {
                btn.disabled = false;
                btn.innerHTML = planeMarkup;
                showContactAlert(
                    'Connection Error',
                    'Koneksi Terputus',
                    'Unable to reach the server. Please check your internet connection.',
                    'Tidak dapat terhubung ke server. Periksa koneksi internet Anda dan coba lagi.'
                );
            });
        }

        // Portfolio Filtering
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Update active state on buttons
                document.querySelectorAll('.filter-btn').forEach(b => {
                    b.className = "filter-btn shrink-0 rounded-full dark:bg-white/[0.04] bg-black/[0.03] border dark:border-white/10 border-black/10 dark:text-zinc-300 text-zinc-600 hover:border-emerald-500/40 dark:hover:text-white hover:text-black px-3.5 py-1.5 uppercase transition-all cursor-pointer";
                });
                this.className = "filter-btn active shrink-0 rounded-full dark:bg-emerald-500/20 bg-emerald-500/15 border border-emerald-500/45 dark:text-emerald-300 text-emerald-700 px-3.5 py-1.5 uppercase transition-all cursor-pointer";

                const filter = this.getAttribute('data-filter');
                const projects = document.querySelectorAll('.portfolio-card');
                
                projects.forEach(card => {
                    if(filter === 'all' || card.getAttribute('data-category') === filter) {
                        card.style.display = 'flex';
                        setTimeout(() => { card.style.opacity = '1'; }, 10);
                    } else {
                        card.style.opacity = '0';
                        setTimeout(() => { card.style.display = 'none'; }, 300);
                    }
                });
            });
        });

        // Portfolio Modal Logic
        const currentLanguage = () => document.documentElement.getAttribute('lang') || 'en';

        function openPortfolioModal(project) {
            const modal = document.getElementById('portfolio-modal');
            const content = document.getElementById('portfolio-modal-content');
            
            document.getElementById('modal-image').src = project.image;
            document.getElementById('modal-title').innerText = currentLanguage() === 'en' ? project.title_en : project.title_id;
            document.getElementById('modal-desc').innerText = currentLanguage() === 'en' ? project.description_en : project.description_id;
            document.getElementById('modal-category').innerText = project.category;
            document.getElementById('modal-year').innerText = project.year;
            const caseLink = document.getElementById('modal-case-study-link');
            if (caseLink) {
                if (project.id) {
                    caseLink.href = '/projects/' + project.id;
                    caseLink.style.display = 'flex';
                } else {
                    caseLink.style.display = 'none';
                }
            }
            document.getElementById('modal-link').href = project.link;
            if(project.link === '#') {
                document.getElementById('modal-link').style.display = 'none';
            } else {
                document.getElementById('modal-link').style.display = 'flex';
            }

            const tagsContainer = document.getElementById('modal-tags');
            tagsContainer.innerHTML = '';
            if(project.tags) {
                project.tags.split(',').forEach(tag => {
                    const span = document.createElement('span');
                    span.className = 'dark:bg-[#1a1a1a] bg-zinc-100 dark:text-zinc-300 text-zinc-700 font-mono text-[10px] px-3 py-1.5 rounded-full';
                    span.innerText = tag.trim();
                    tagsContainer.appendChild(span);
                });
            }

            modal.classList.remove('hidden');
            // Trigger reflow
            void modal.offsetWidth;
            modal.classList.remove('opacity-0');
            content.classList.remove('scale-95');
            document.body.style.overflow = 'hidden';
        }

        function closePortfolioModal() {
            const modal = document.getElementById('portfolio-modal');
            const content = document.getElementById('portfolio-modal-content');
            
            modal.classList.add('opacity-0');
            content.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }, 300);
        }

        // Close modal on outside click
        document.getElementById('portfolio-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closePortfolioModal();
            }
        });
    </script>
    @include('partials.theme-lang-init')
    <script>
        window.addEventListener('load', () => {
            const initAos = () => {
                const s = document.createElement('script');
                s.src = 'https://unpkg.com/aos@2.3.4/dist/aos.js';
                s.onload = () => {
                    if (typeof AOS !== 'undefined') {
                        AOS.init({
                            duration: 650,
                            easing: 'ease-out-cubic',
                            once: false,
                            mirror: true,
                            offset: 50,
                            anchorPlacement: 'top-bottom',
                        });
                    }
                };
                document.body.appendChild(s);
            };
            if ('requestIdleCallback' in window) {
                requestIdleCallback(initAos, { timeout: 1200 });
            } else {
                setTimeout(initAos, 300);
            }
        });

        // Typewriter Effect for Hero Role
        (function () {
            const el = document.getElementById('typed-role');
            if (!el) return;
            const primaryRole = el.textContent.trim();
            const roles = [
                primaryRole,
                'Laravel & React Architect',
                'Flutter & IoT Engineer',
                'UI/UX Systems Designer',
            ];
            let roleIdx = 0;
            let charIdx = primaryRole.length;
            let isDeleting = true;

            function tick() {
                const current = roles[roleIdx];
                if (isDeleting) {
                    charIdx--;
                    el.textContent = current.substring(0, charIdx);
                    if (charIdx <= 0) {
                        isDeleting = false;
                        roleIdx = (roleIdx + 1) % roles.length;
                        setTimeout(tick, 320);
                        return;
                    }
                    setTimeout(tick, 28);
                } else {
                    charIdx++;
                    el.textContent = current.substring(0, charIdx);
                    if (charIdx >= current.length) {
                        isDeleting = true;
                        setTimeout(tick, 2200);
                        return;
                    }
                    setTimeout(tick, 52);
                }
            }
            setTimeout(tick, 2200);
        })();

        // Smooth Stat Counter Animation
        (function () {
            const counters = document.querySelectorAll('.stat-counter');
            counters.forEach((el) => {
                const raw = (el.dataset.target || el.textContent).trim();
                const match = raw.match(/^(\d+(?:\.\d+)?)(.*)$/);
                if (!match) return;
                const targetNum = parseFloat(match[1]);
                const suffix = match[2] || '';
                const decimals = (match[1].split('.')[1] || '').length;
                const padZero = match[1].startsWith('0') && decimals === 0 && match[1].length > 1;
                const duration = 1100;
                const start = performance.now();

                function step(now) {
                    const progress = Math.min(1, (now - start) / duration);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    const val = targetNum * eased;
                    let formatted = decimals > 0 ? val.toFixed(decimals) : Math.round(val).toString();
                    if (padZero && formatted.length < 2) formatted = '0' + formatted;
                    el.textContent = formatted + suffix;
                    if (progress < 1) requestAnimationFrame(step);
                    else el.textContent = raw;
                }
                requestAnimationFrame(step);
            });
        })();

        function scrollGithubRepos(direction) {
            const gridEl = document.getElementById('github-repos-grid');
            if (!gridEl) return;
            gridEl.scrollBy({ left: direction * 350, behavior: 'smooth' });
        }

        // Async GitHub Live Telemetry (6h localStorage cache, non-blocking TTFB)
        (function () {
            const card = document.getElementById('github-telemetry-card');
            if (!card) return;
            const username = card.dataset.username || 'Irpanai';
            const metaEl = document.getElementById('github-meta-stats');
            const gridEl = document.getElementById('github-repos-grid');
            const langSummaryEl = document.getElementById('github-lang-summary');
            const langBarEl = document.getElementById('github-lang-bar');
            const langLegendEl = document.getElementById('github-lang-legend');
            const countPillEl = document.getElementById('github-repo-count-pill');
            const cacheKey = 'irfan_github_stats_v2_' + username;

            const langColors = {
                Blade: '#f7523f',
                PHP: '#4F5D95',
                JavaScript: '#f1e05a',
                TypeScript: '#3178c6',
                Python: '#3572A5',
                Dart: '#00B4AB',
                HTML: '#e34c26',
                CSS: '#563d7c',
                Vue: '#41b883',
                'C++': '#f34b7d',
                C: '#555555',
                Shell: '#89e051',
                Jupyter: '#DA5B0B',
                Code: '#10b981'
            };

            function esc(str) {
                return String(str || '').replace(/[&<>"']/g, m => ({
                    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
                }[m]));
            }

            function smartDescription(repo) {
                if (repo.description && repo.description.trim() !== '') {
                    return repo.description.trim();
                }
                const n = (repo.name || '').toLowerCase();
                if (n.includes('porto') || n.includes('portfolio')) {
                    return 'Personal full-stack portfolio & dynamic CMS built with Laravel, Tailwind CSS, AI assistant, and serverless optimization.';
                }
                if (n.includes('ai-agent') || n.includes('agent') || n.includes('bot')) {
                    return 'Autonomous AI agent & workflow automation experiment powered by modern LLM APIs and tool orchestration.';
                }
                if (n.includes('iot') || n.includes('esp32') || n.includes('smart') || n.includes('fuzzy')) {
                    return 'IoT telemetry & intelligent control system bridging microcontroller sensors with real-time web monitoring.';
                }
                if (n.includes('laravel') || n.includes('si') || n.includes('absensi') || n.includes('web')) {
                    return 'Full-stack web application featuring modular MVC architecture, REST APIs, and responsive user interface.';
                }
                if (n === 'main' || n === username.toLowerCase()) {
                    return 'Core repository, profile configuration, and reusable engineering templates & utilities.';
                }
                const lang = repo.language && repo.language !== 'Code' ? repo.language : 'software';
                return `Open-source ${lang} project implementing clean architecture, modular utilities, and practical problem solving.`;
            }

            function getColor(lang) {
                return langColors[lang] || '#10b981';
            }

            function renderGithub(data) {
                if (metaEl) {
                    metaEl.textContent = `• ${data.public_repos ?? 0} Public Repos • ${data.followers ?? 0} Followers`;
                }
                if (countPillEl && Array.isArray(data.repos)) {
                    countPillEl.textContent = `SHOWING ${data.repos.length} REPOSITORIES (SCROLL →)`;
                }

                if (langSummaryEl && langBarEl && langLegendEl && Array.isArray(data.languages) && data.languages.length > 0) {
                    langSummaryEl.classList.remove('hidden');
                    langBarEl.innerHTML = data.languages.map(l =>
                        `<div title="${esc(l.name)} ${l.pct}%" style="width: ${l.pct}%; background-color: ${getColor(l.name)};" class="h-full transition-all duration-500"></div>`
                    ).join('');
                    langLegendEl.innerHTML = data.languages.map(l =>
                        `<span class="inline-flex items-center gap-1.5 dark:text-zinc-300 text-zinc-700">
                            <span class="w-2 h-2 rounded-full inline-block" style="background-color: ${getColor(l.name)};"></span>
                            <span class="font-semibold">${esc(l.name)}</span>
                            <span class="dark:text-zinc-500 text-zinc-500">${l.pct}%</span>
                        </span>`
                    ).join('');
                }

                if (gridEl && Array.isArray(data.repos)) {
                    gridEl.innerHTML = data.repos.map(r => {
                        const langs = Array.isArray(r.langs) && r.langs.length > 0
                            ? r.langs
                            : [{ name: r.language || 'Code', pct: 100 }];
                        const miniBar = `<div class="w-full h-1.5 rounded-full overflow-hidden flex gap-0.5 dark:bg-zinc-900 bg-zinc-200 mb-2">
                            ${langs.map(l => `<div style="width:${l.pct}%; background:${getColor(l.name)};" class="h-full"></div>`).join('')}
                        </div>`;
                        const miniLegend = langs.slice(0, 3).map(l =>
                            `<span class="inline-flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full" style="background:${getColor(l.name)};"></span>${esc(l.name)} ${l.pct}%</span>`
                        ).join('<span class="mx-1 opacity-40">·</span>');

                        return `
                        <a href="${esc(r.url)}" target="_blank" rel="noopener noreferrer" class="min-w-[285px] sm:min-w-[330px] max-w-[340px] shrink-0 snap-start dark:bg-white/[0.03] bg-black/[0.03] border dark:border-white/10 border-black/10 hover:border-emerald-500/40 rounded-xl p-4 flex flex-col justify-between transition-all group">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <span class="font-mono text-xs font-bold dark:text-white text-black group-hover:text-emerald-400 transition-colors truncate">${esc(r.name)}</span>
                                    <div class="flex items-center gap-2 font-mono text-[10px] dark:text-zinc-400 text-zinc-500 shrink-0">
                                        <span>&starf; ${r.stars}</span>
                                        ${r.forks > 0 ? `<span>&#9095; ${r.forks}</span>` : ''}
                                    </div>
                                </div>
                                <p class="text-xs dark:text-zinc-400 text-zinc-600 line-clamp-3 leading-relaxed mb-3">
                                    ${esc(smartDescription(r))}
                                </p>
                            </div>
                            <div class="pt-2.5 border-t dark:border-white/10 border-black/10">
                                ${miniBar}
                                <div class="font-mono text-[10px] dark:text-zinc-300 text-zinc-700 flex justify-between items-center gap-2">
                                    <div class="truncate">${miniLegend}</div>
                                    <span class="dark:text-emerald-400 text-emerald-600 shrink-0">&nearr;</span>
                                </div>
                            </div>
                        </a>`;
                    }).join('');
                }
            }

            try {
                const cached = JSON.parse(localStorage.getItem(cacheKey) || 'null');
                if (cached && (Date.now() - cached.ts) < 21600000) {
                    renderGithub(cached.data);
                    return;
                }
            } catch (e) {}

            async function loadGithubTelemetry() {
                try {
                    const [userRes, reposRes] = await Promise.all([
                        fetch(`https://api.github.com/users/${encodeURIComponent(username)}`),
                        fetch(`https://api.github.com/users/${encodeURIComponent(username)}/repos?sort=updated&per_page=100`)
                    ]);
                    const user = userRes.ok ? await userRes.json() : null;
                    const reposRaw = reposRes.ok ? await reposRes.json() : [];
                    if (!user || !Array.isArray(reposRaw)) return;

                    // Fetch language bytes for up to 10 most recent repos
                    const sampleRepos = reposRaw.slice(0, 10);
                    const langResponses = await Promise.all(
                        sampleRepos.map(r =>
                            fetch(r.languages_url)
                                .then(res => res.ok ? res.json() : null)
                                .catch(() => null)
                        )
                    );

                    const totalLangBytes = {};
                    const repoLangMap = {};

                    sampleRepos.forEach((r, idx) => {
                        const langObj = langResponses[idx];
                        if (langObj && typeof langObj === 'object' && Object.keys(langObj).length > 0) {
                            const sum = Object.values(langObj).reduce((a, b) => a + b, 0);
                            const list = Object.entries(langObj)
                                .sort((a, b) => b[1] - a[1])
                                .map(([name, bytes]) => {
                                    totalLangBytes[name] = (totalLangBytes[name] || 0) + bytes;
                                    return { name, pct: Math.max(1, Math.round((bytes / sum) * 1000) / 10) };
                                });
                            repoLangMap[r.name] = list.slice(0, 4);
                        }
                    });

                    // Fallback to repo primary language if language bytes unavailable
                    if (Object.keys(totalLangBytes).length === 0) {
                        reposRaw.forEach(r => {
                            const lang = r.language || 'Code';
                            totalLangBytes[lang] = (totalLangBytes[lang] || 0) + 1;
                        });
                    }

                    const grandTotal = Object.values(totalLangBytes).reduce((a, b) => a + b, 0) || 1;
                    const sortedLangs = Object.entries(totalLangBytes).sort((a, b) => b[1] - a[1]);
                    const topLangs = sortedLangs.slice(0, 6).map(([name, val]) => ({
                        name,
                        pct: Math.round((val / grandTotal) * 1000) / 10
                    }));
                    const othersVal = sortedLangs.slice(6).reduce((acc, [, val]) => acc + val, 0);
                    if (othersVal > 0) {
                        topLangs.push({ name: 'Other', pct: Math.round((othersVal / grandTotal) * 1000) / 10 });
                    }

                    const payload = {
                        public_repos: user.public_repos ?? reposRaw.length,
                        followers: user.followers ?? 0,
                        languages: topLangs,
                        repos: reposRaw.map(r => ({
                            name: r.name || '',
                            description: r.description || '',
                            language: r.language || 'Code',
                            langs: repoLangMap[r.name] || [{ name: r.language || 'Code', pct: 100 }],
                            stars: r.stargazers_count || 0,
                            forks: r.forks_count || 0,
                            url: r.html_url || `https://github.com/${username}`
                        }))
                    };
                    try {
                        localStorage.setItem(cacheKey, JSON.stringify({ ts: Date.now(), data: payload }));
                    } catch (e) {}
                    renderGithub(payload);
                } catch (e) {
                    if (metaEl) metaEl.textContent = '• Open Source & Repositories';
                }
            }

            if ('IntersectionObserver' in window) {
                const ghObserver = new IntersectionObserver((entries) => {
                    if (entries.some(e => e.isIntersecting)) {
                        ghObserver.disconnect();
                        loadGithubTelemetry();
                    }
                }, { rootMargin: '250px' });
                ghObserver.observe(card);
            } else {
                window.addEventListener('load', () => setTimeout(loadGithubTelemetry, 2000));
            }
        })();

        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            });
        }

        // Smooth scroll for in-page #anchor links & cross-page section jumps without #hash in URL
        (function () {
            const pendingSection = sessionStorage.getItem('scrollToSection') || (window.location.hash ? window.location.hash.replace('#', '') : '');
            if (pendingSection) {
                sessionStorage.removeItem('scrollToSection');
                const runScroll = () => {
                    if (typeof window.navigateToHomeSection === 'function') {
                        window.navigateToHomeSection(pendingSection);
                    }
                };
                if (document.readyState === 'complete') {
                    setTimeout(runScroll, 80);
                } else {
                    window.addEventListener('load', () => setTimeout(runScroll, 80));
                }
            }
        })();

        function toggleFaqItem(btn) {
            const panel = btn.nextElementSibling;
            const icon = btn.querySelector('.faq-icon');
            if (!panel) return;
            const isHidden = panel.classList.contains('hidden');
            panel.classList.toggle('hidden', !isHidden);
            btn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
            if (icon) icon.textContent = isHidden ? '−' : '+';
        }

        function refreshPageSpeedMetrics(force = false) {
            const btn = document.getElementById('ps-refresh-btn');
            const badge = document.getElementById('ps-sync-badge');
            if (btn && force) {
                btn.disabled = true;
                btn.textContent = 'PROBING...';
            }

            fetch('/api/pagespeed' + (force ? '?refresh=1' : ''))
                .then(r => r.json())
                .then(res => {
                    if (!res.success || !res.data) return;
                    const d = res.data;
                    const map = {
                        'ps-val-perf': d.performance,
                        'ps-val-acc': d.accessibility,
                        'ps-val-bp': d.best_practices,
                        'ps-val-seo': d.seo,
                        'ps-metric-lcp': d.lcp,
                        'ps-metric-tbt': d.tbt,
                        'ps-metric-cls': d.cls,
                    };
                    Object.entries(map).forEach(([id, val]) => {
                        const el = document.getElementById(id);
                        if (el && val !== undefined) el.textContent = val;
                    });
                    if (badge && d.checked_at) {
                        badge.textContent = 'SYNCED: ' + d.checked_at;
                    }
                })
                .catch(() => {})
                .finally(() => {
                    if (btn && force) {
                        btn.disabled = false;
                        btn.innerHTML = '&#8635; Refresh 24h Probe';
                    }
                });
        }

        // Auto-refresh PageSpeed benchmark every 24h (client triggers background check only when stale)
        (function () {
            const benchEl = document.getElementById('benchmarks');
            if (!benchEl) return;
            const fetchedAt = Number(benchEl.dataset.fetchedAt || 0);
            const ageSeconds = Math.floor(Date.now() / 1000) - fetchedAt;
            if (fetchedAt === 0 || ageSeconds >= 86400) {
                if ('IntersectionObserver' in window) {
                    const psObs = new IntersectionObserver((entries) => {
                        if (entries.some(e => e.isIntersecting)) {
                            psObs.disconnect();
                            refreshPageSpeedMetrics(false);
                        }
                    }, { rootMargin: '250px' });
                    psObs.observe(benchEl);
                } else {
                    window.addEventListener('load', () => setTimeout(() => refreshPageSpeedMetrics(false), 2500));
                }
            }
        })();

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            if (anchor.hasAttribute('data-nav-section')) return;
            anchor.addEventListener('click', (e) => {
                const hash = anchor.getAttribute('href');
                if (!hash || hash === '#') return;
                if (hash === '#about') {
                    e.preventDefault();
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    return;
                }
                const target = document.querySelector(hash);
                if (target) {
                    e.preventDefault();
                    const headerWrap = document.getElementById('site-navbar-wrap');
                    const navOffset = (headerWrap ? headerWrap.offsetHeight : 88) + 18;
                    const top = Math.max(0, target.getBoundingClientRect().top + window.scrollY - navOffset);
                    window.scrollTo({ top, behavior: 'smooth' });
                    if (window.location.hash) {
                        history.replaceState(null, '', window.location.pathname + window.location.search);
                    }
                }
            });
        });

        function toggleReviewForm() {
            const panel = document.getElementById('testimonial-submit-panel');
            if (!panel) return;
            panel.classList.toggle('hidden');
            if (!panel.classList.contains('hidden')) {
                document.getElementById('review-flip-card')?.classList.remove('is-flipped');
                document.getElementById('rev-name')?.focus();
            }
        }

        function flipReviewBack() {
            document.getElementById('review-flip-card')?.classList.remove('is-flipped');
            const btn = document.getElementById('rev-submit-btn');
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<span id="rev-btn-label">Submit Review</span> <svg id="rev-plane-icon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>';
            }
        }

        document.getElementById('review-submit-form')?.addEventListener('submit', (e) => {
            e.preventDefault();
            const btn = document.getElementById('rev-submit-btn');
            const status = document.getElementById('rev-status');
            const flipCard = document.getElementById('review-flip-card');
            const payload = {
                name: document.getElementById('rev-name').value.trim(),
                role: document.getElementById('rev-role').value.trim(),
                project: document.getElementById('rev-project').value.trim(),
                rating: Number(document.getElementById('rev-rating').value || 5),
                quote: document.getElementById('rev-quote').value.trim(),
                website: document.getElementById('rev-website')?.value || '',
            };
            status.className = 'hidden';
            btn.disabled = true;
            btn.innerHTML = '<span id="rev-btn-label">Sending...</span> <svg id="rev-plane-icon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>';

            fetch('/testimonials', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify(payload)
            }).then(r => r.json()).then(res => {
                if (res.success) {
                    const plane = document.getElementById('rev-plane-icon');
                    const label = document.getElementById('rev-btn-label');
                    if (label) label.textContent = 'Sent';
                    if (plane) plane.classList.add('animate-plane-fly');

                    const revEn = document.getElementById('submitted-reviewer-en');
                    const revId = document.getElementById('submitted-reviewer-id');
                    if (revEn) revEn.textContent = payload.name;
                    if (revId) revId.textContent = payload.name;

                    setTimeout(() => {
                        flipCard?.classList.add('is-flipped');
                        e.target.reset();
                    }, 520);
                } else {
                    status.className = 'font-mono text-xs p-3 rounded-xl bg-red-500/15 border border-red-500/35 text-red-400';
                    status.textContent = res.message || 'Please complete your name and review (min 10 chars).';
                    btn.disabled = false;
                    btn.innerHTML = '<span id="rev-btn-label">Submit Review</span> <svg id="rev-plane-icon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>';
                }
            }).catch(() => {
                btn.disabled = false;
                btn.innerHTML = '<span id="rev-btn-label">Submit Review</span> <svg id="rev-plane-icon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>';
            });
        });

        // Interactive Project Scope & Timeline Estimator
        (function () {
            let selectedTypeLabel = 'Web Platform / SaaS';
            let selectedCategory = 'Full Web Development (Design & Code)';
            let baseWeeks = 3;

            const badge = document.getElementById('est-duration-badge');
            const typeBtns = document.querySelectorAll('.est-type-btn');
            const addons = document.querySelectorAll('.est-addon');

            function updateEstimate() {
                let extra = 0;
                addons.forEach(cb => {
                    if (cb.checked) extra += Number(cb.dataset.weeks || 0);
                });
                const minW = baseWeeks + extra;
                const maxW = minW + 1;
                if (badge) badge.textContent = `${minW}–${maxW} WEEKS`;
            }

            typeBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    typeBtns.forEach(b => {
                        b.classList.remove('border-emerald-500/50', 'bg-emerald-500/15', 'dark:text-emerald-300', 'text-emerald-700');
                        b.classList.add('dark:border-white/10', 'border-black/10', 'dark:text-zinc-300', 'text-zinc-700');
                    });
                    btn.classList.add('border-emerald-500/50', 'bg-emerald-500/15', 'dark:text-emerald-300', 'text-emerald-700');
                    btn.classList.remove('dark:border-white/10', 'border-black/10', 'dark:text-zinc-300', 'text-zinc-700');
                    selectedTypeLabel = btn.textContent.trim();
                    selectedCategory = btn.dataset.estType || 'Full Web Development (Design & Code)';
                    baseWeeks = Number(btn.dataset.weeks || 2);
                    updateEstimate();
                });
            });

            addons.forEach(cb => cb.addEventListener('change', updateEstimate));

            window.applyScopeBrief = function () {
                const picked = Array.from(addons).filter(c => c.checked).map(c => c.value);
                const estText = badge ? badge.textContent : '2–3 WEEKS';
                const catEl = document.getElementById('contact-category');
                const msgEl = document.getElementById('contact-message');
                if (typeof flipContactBack === 'function') flipContactBack();
                if (catEl) catEl.value = selectedCategory;
                if (msgEl) {
                    const modules = picked.length ? picked.join(', ') : 'Core Architecture Only';
                    msgEl.value = `Project Type: ${selectedTypeLabel}\nModules: ${modules}\nEstimated Timeline: ${estText}\n\nProject Details:\n`;
                    msgEl.focus();
                }
                document.getElementById('contact')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            };
        })();
    </script>
    @include('partials.floating-widgets')
</body>
</html>
