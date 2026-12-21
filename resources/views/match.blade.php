<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AI Role Matchmaker | MIA Portfolio</title>
    @include('partials.seo-meta', ['seoTitle' => 'AI Job & Project Matchmaker | MIA Portfolio', 'seoDescription' => 'Paste a job description or project brief to evaluate skill alignment and relevant case studies.'])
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
    @include('partials.navbar', ['activePage' => 'match', 'data' => $data])
    @include('partials.command-palette', ['data' => $data])

    <main class="relative z-10 w-full max-w-[1800px] px-5 md:px-8 xl:px-12 mx-auto pt-4 pb-8">
        <div class="h-20 lg:h-24"></div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-6 dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-2xl p-6 md:p-8 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)]">
                <div class="inline-flex items-center gap-2 font-mono text-[10px] uppercase tracking-widest px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/35 text-emerald-400 mb-4">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    IRFAN.AI // ROLE &amp; PROJECT MATCHMAKER
                </div>
                <h1 class="text-3xl md:text-4xl font-bold tracking-tight uppercase mb-3">
                    <span class="lang-en">Skill Alignment Analyzer</span>
                    <span class="lang-id">Analisis Kecocokan Proyek &amp; Role</span>
                </h1>
                <p class="dark:text-zinc-400 text-zinc-600 text-sm leading-relaxed mb-5">
                    <span class="lang-en">Paste a Job Description or Project Brief below to see instant skill match score, verified strengths, and relevant case studies.</span>
                    <span class="lang-id">Tempelkan Job Description atau kebutuhan proyek di bawah untuk melihat skor kecocokan, keahlian terkait, dan studi kasus relevan secara instan.</span>
                </p>

                <div class="flex flex-wrap gap-2 mb-4">
                    <button type="button" onclick="fillMatchPreset('laravel')" class="font-mono text-[10px] px-3 py-1.5 rounded-full dark:bg-white/[0.04] bg-black/[0.04] border dark:border-white/10 border-black/10 hover:border-emerald-500/40 cursor-pointer">
                        + Full-Stack Laravel + Tailwind
                    </button>
                    <button type="button" onclick="fillMatchPreset('iot')" class="font-mono text-[10px] px-3 py-1.5 rounded-full dark:bg-white/[0.04] bg-black/[0.04] border dark:border-white/10 border-black/10 hover:border-emerald-500/40 cursor-pointer">
                        + Flutter Mobile + ESP32 IoT
                    </button>
                    <button type="button" onclick="fillMatchPreset('uiux')" class="font-mono text-[10px] px-3 py-1.5 rounded-full dark:bg-white/[0.04] bg-black/[0.04] border dark:border-white/10 border-black/10 hover:border-emerald-500/40 cursor-pointer">
                        + UI/UX Figma &amp; Frontend
                    </button>
                </div>

                <form id="match-form" class="space-y-4">
                    <textarea id="match-query" rows="7" required minlength="10" placeholder="e.g. Looking for a Full-Stack Laravel & Tailwind CSS engineer experienced in REST APIs, MySQL, and modern responsive UI..." class="w-full dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-[#222] border-zinc-200 rounded-xl p-4 text-sm focus:outline-none focus:border-emerald-500/60"></textarea>
                    <button type="submit" id="match-btn" class="w-full py-3.5 rounded-xl backdrop-blur-md dark:bg-emerald-500/20 bg-emerald-500/15 border border-emerald-500/40 dark:text-emerald-300 text-emerald-700 hover:bg-emerald-500/30 font-bold text-sm transition-all cursor-pointer">
                        <span class="lang-en">Analyze Match Score &rarr;</span>
                        <span class="lang-id">Analisis Kecocokan &rarr;</span>
                    </button>
                </form>
            </div>

            <div class="lg:col-span-6 dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-2xl p-6 md:p-8 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)]">
                <div class="font-mono text-[10px] text-zinc-500 uppercase tracking-widest mb-4">MATCH EVALUATION RESULT</div>
                <div id="match-placeholder" class="py-16 text-center dark:text-zinc-500 text-zinc-400 font-mono text-xs">
                    Waiting for Job Description or Project Brief input...
                </div>
                <div id="match-result" class="hidden space-y-6">
                    <div class="flex items-center justify-between gap-4 pb-5 border-b dark:border-white/10 border-black/10">
                        <div>
                            <div id="match-verdict" class="font-mono text-xs text-emerald-400 uppercase tracking-widest mb-1"></div>
                            <div class="text-xs text-zinc-500 font-mono" id="match-source"></div>
                        </div>
                        <div class="text-right">
                            <div id="match-score" class="text-4xl md:text-5xl font-bold text-emerald-400"></div>
                            <div class="font-mono text-[10px] text-zinc-500 uppercase">ALIGNMENT</div>
                        </div>
                    </div>

                    <p id="match-summary" class="text-sm dark:text-zinc-300 text-zinc-700 leading-relaxed"></p>

                    <div>
                        <div class="font-mono text-[10px] text-zinc-500 uppercase tracking-widest mb-2">MATCHED COMPETENCIES</div>
                        <div id="match-skills" class="flex flex-wrap gap-2"></div>
                    </div>

                    <div>
                        <div class="font-mono text-[10px] text-zinc-500 uppercase tracking-widest mb-2">RELEVANT CASE STUDIES</div>
                        <div id="match-projects" class="space-y-2.5"></div>
                    </div>

                    <div class="pt-3 flex flex-wrap gap-3">
                        <a href="{{ route('book.show') }}" class="font-mono text-xs uppercase tracking-wider px-5 py-2.5 rounded-full bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 hover:bg-emerald-500/30 transition-all">
                            Book Discovery Call &rarr;
                        </a>
                        <a href="{{ route('resume.show') }}" class="font-mono text-xs uppercase tracking-wider px-5 py-2.5 rounded-full dark:bg-white/[0.04] bg-black/[0.04] border dark:border-white/10 border-black/10 hover:border-emerald-500/40 transition-all">
                            View Web Resume
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @include('partials.footer', ['data' => $data])
    </main>

    @include('partials.mobile-sidebar', ['activePage' => 'match'])
    @include('partials.floating-widgets', ['data' => $data])

    <script>
        function fillMatchPreset(type) {
            const box = document.getElementById('match-query');
            if (!box) return;
            const presets = {
                laravel: 'We need a Full-Stack Laravel & PHP developer with strong MySQL, REST API architecture, Tailwind CSS, Git, and production deployment optimization experience.',
                iot: 'Seeking an engineer experienced in Flutter mobile apps, Dart, ESP32 microcontrollers, IoT sensor telemetry, and Python/Laravel backend integration.',
                uiux: 'Looking for a UI/UX Designer & Frontend Engineer proficient in Figma prototyping, design systems, Tailwind CSS, JavaScript, and responsive web slicing.'
            };
            box.value = presets[type] || '';
        }

        document.getElementById('match-form')?.addEventListener('submit', (e) => {
            e.preventDefault();
            const query = document.getElementById('match-query').value.trim();
            const btn = document.getElementById('match-btn');
            const lang = document.documentElement.getAttribute('lang') === 'id' ? 'id' : 'en';
            btn.disabled = true;

            fetch('/match', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify({ query, lang })
            }).then(r => r.json()).then(res => {
                if (!res.success) return;
                document.getElementById('match-placeholder').classList.add('hidden');
                document.getElementById('match-result').classList.remove('hidden');
                document.getElementById('match-verdict').textContent = res.verdict;
                document.getElementById('match-score').textContent = res.score + '%';
                document.getElementById('match-source').textContent = 'ENGINE: ' + String(res.source || 'local').toUpperCase();
                document.getElementById('match-summary').textContent = lang === 'id' ? res.summary_id : res.summary_en;
                document.getElementById('match-skills').innerHTML = (res.matched_skills || []).map(s =>
                    `<span class="font-mono text-[10px] px-2.5 py-1 rounded-full dark:bg-emerald-500/15 bg-emerald-500/10 border border-emerald-500/30 dark:text-emerald-300 text-emerald-700">${s}</span>`
                ).join('');
                document.getElementById('match-projects').innerHTML = (res.relevant_projects || []).map(p =>
                    `<a href="${p.url}" class="block dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-white/10 border-black/10 hover:border-emerald-500/40 rounded-xl p-3.5 transition-all">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-semibold text-sm dark:text-white text-black">${p.title}</span>
                            <span class="font-mono text-[10px] text-emerald-400">${p.category} &nearr;</span>
                        </div>
                        <div class="font-mono text-[10px] text-zinc-500 mt-1">${p.tags}</div>
                    </a>`
                ).join('');
            }).finally(() => {
                btn.disabled = false;
            });
        });
    </script>
</body>
</html>
