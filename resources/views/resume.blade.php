<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume | {{ $data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR' }}</title>
    @include('partials.seo-meta', ['pageTitle' => 'Resume | ' . ($data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR'), 'pageDescription' => 'Dynamic ATS-friendly web resume synchronized with portfolio CMS.'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Instrument Sans', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; color: #000000 !important; }
            .resume-sheet { box-shadow: none !important; border: none !important; padding: 0 !important; max-width: 100% !important; }
        }
    </style>
</head>
<body class="bg-zinc-100 text-zinc-900 min-h-screen py-8 px-4 sm:px-6">
    <!-- Top Print Action Bar -->
    <div class="no-print max-w-4xl mx-auto mb-6 flex flex-wrap items-center justify-between gap-3 bg-white border border-zinc-200 rounded-2xl px-5 py-3 shadow-sm">
        <a href="/" class="font-mono text-xs text-zinc-600 hover:text-black">&larr; Back to Portfolio</a>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('cv.view') }}" target="_blank" rel="noopener noreferrer" class="font-mono text-xs px-3.5 py-2 rounded-xl border border-zinc-200 text-zinc-700 hover:bg-zinc-50">Static PDF &nearr;</a>
            <button type="button" onclick="window.print()" class="font-mono text-xs font-bold px-4 py-2 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 cursor-pointer">Print / Save PDF</button>
        </div>
    </div>

    <!-- ATS-Friendly Resume Sheet -->
    <main class="resume-sheet max-w-4xl mx-auto bg-white border border-zinc-200 rounded-2xl p-6 sm:p-10 md:p-12 shadow-sm">
        <header class="border-b border-zinc-200 pb-6 mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight uppercase text-black">{{ $data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR, S.TR.KOM.' }}</h1>
                <p class="text-base font-medium text-emerald-700 mt-1">{{ $data['hero_role'] ?? 'Full-Stack Web Developer & Software Engineer' }}</p>
            </div>
            <div class="font-mono text-xs text-zinc-600 space-y-1 sm:text-right">
                <div>{{ $data['contact_email'] ?? 'muhammad.irfnak@gmail.com' }}</div>
                <div>{{ $data['contact_location'] ?? 'Banjarmasin, Indonesia' }}</div>
                <div>{{ $data['contact_github'] ?? 'https://github.com/Irpanai' }}</div>
            </div>
        </header>

        <!-- Summary -->
        <section class="mb-6">
            <h2 class="font-mono text-xs font-bold tracking-widest uppercase text-zinc-500 mb-2">PROFILE SUMMARY</h2>
            <p class="text-sm text-zinc-700 leading-relaxed">{{ $data['hero_bio_en'] ?? '' }}</p>
        </section>

        <!-- Key Highlights -->
        @if(!empty($data['stats']))
        <section class="mb-6 grid grid-cols-3 gap-3 bg-zinc-50 border border-zinc-200 rounded-xl p-4">
            @foreach($data['stats'] as $stat)
            <div>
                <div class="text-xl font-bold text-black">{{ $stat['value'] ?? '' }}</div>
                <div class="font-mono text-[10px] text-zinc-500 uppercase">{{ $stat['label_en'] ?? '' }}</div>
            </div>
            @endforeach
        </section>
        @endif

        <!-- Experience -->
        @if(!empty($data['experiences']))
        <section class="mb-6">
            <h2 class="font-mono text-xs font-bold tracking-widest uppercase text-zinc-500 mb-3">EXPERIENCE &amp; EDUCATION</h2>
            <div class="space-y-4">
                @foreach($data['experiences'] as $exp)
                <div class="border-l-2 border-emerald-500 pl-4">
                    <div class="flex flex-wrap justify-between gap-2">
                        <h3 class="text-sm font-bold text-black">{{ $exp['role_en'] ?? ($exp['title_en'] ?? '') }}</h3>
                        <span class="font-mono text-xs text-zinc-500">{{ $exp['period'] ?? ($exp['year'] ?? '') }}</span>
                    </div>
                    <div class="text-xs font-medium text-emerald-700 mb-1">{{ $exp['company'] ?? ($exp['organization'] ?? '') }}</div>
                    <p class="text-xs text-zinc-600 leading-relaxed">{{ $exp['description_en'] ?? '' }}</p>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Selected Projects -->
        @if(!empty($data['projects']))
        <section class="mb-6">
            <h2 class="font-mono text-xs font-bold tracking-widest uppercase text-zinc-500 mb-3">SELECTED PROJECTS</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach(array_slice($data['projects'], 0, 4) as $proj)
                <div class="border border-zinc-200 rounded-xl p-3.5">
                    <div class="flex justify-between items-center gap-2 mb-1">
                        <h3 class="text-sm font-bold text-black">{{ $proj['title_en'] ?? '' }}</h3>
                        <span class="font-mono text-[10px] text-zinc-500">{{ $proj['year'] ?? '' }}</span>
                    </div>
                    <p class="text-xs text-zinc-600 leading-relaxed mb-2">{{ \Illuminate\Support\Str::limit($proj['description_en'] ?? '', 120) }}</p>
                    <div class="font-mono text-[10px] text-emerald-700">{{ $proj['tags'] ?? '' }}</div>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Technical Skills & Credentials -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 border-t border-zinc-200">
            <section>
                <h2 class="font-mono text-xs font-bold tracking-widest uppercase text-zinc-500 mb-2">TECHNICAL STACK</h2>
                <p class="text-xs text-zinc-700 leading-relaxed">{{ $data['core_tools'] ?? '' }}</p>
            </section>
            <section>
                <h2 class="font-mono text-xs font-bold tracking-widest uppercase text-zinc-500 mb-2">CERTIFICATIONS &amp; AWARDS</h2>
                <ul class="space-y-1 text-xs text-zinc-700">
                    @foreach(array_slice($data['credentials'] ?? [], 0, 4) as $cred)
                    <li>• {{ $cred['title_en'] ?? '' }} ({{ $cred['year'] ?? '' }})</li>
                    @endforeach
                </ul>
            </section>
        </div>
    </main>
</body>
</html>
