<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Engineering Notes | {{ $data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR' }}</title>
    @include('partials.seo-meta', ['pageTitle' => 'Engineering Notes | ' . ($data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR'), 'pageDescription' => 'Technical notes, architecture breakdowns, and performance case studies.'])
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
    @include('partials.navbar', ['activePage' => 'notes', 'data' => $data])
    @include('partials.command-palette', ['data' => $data])

    <main class="relative z-10 w-full max-w-[1800px] px-5 md:px-8 xl:px-12 mx-auto pt-28 pb-20">
        <div class="mb-10 flex flex-col lg:flex-row lg:items-end justify-between gap-6">
            <div>
                <div class="font-mono text-[10px] text-emerald-500 tracking-widest uppercase mb-2">ARCH.NOTES // TECHNICAL JOURNAL</div>
                <h1 class="text-4xl md:text-5xl font-bold tracking-tight uppercase">
                    <span class="lang-en">Engineering Notes</span>
                    <span class="lang-id">Catatan Rekayasa</span>
                </h1>
                <p class="dark:text-zinc-400 text-zinc-600 text-sm md:text-base mt-3 max-w-2xl">
                    <span class="lang-en">Architecture breakdowns, performance tuning logs, and lessons from shipping web, mobile, and IoT systems.</span>
                    <span class="lang-id">Bedah arsitektur, catatan optimasi performa, dan pelajaran dari pengembangan sistem web, mobile, dan IoT.</span>
                </p>
            </div>
            <div class="w-full lg:w-96 flex items-center gap-2">
                <input id="notes-search" type="search" placeholder="Search notes or tags..." class="w-full dark:bg-[#121212] bg-white border dark:border-white/15 border-black/15 rounded-xl px-4 py-2.5 text-sm font-mono focus:outline-none focus:border-emerald-500">
                <a href="{{ route('notes.feed') }}" class="shrink-0 dark:bg-[#121212] bg-white border dark:border-white/15 border-black/15 rounded-xl px-3.5 py-2.5 text-xs font-mono text-emerald-500 hover:border-emerald-500/50 transition-colors">RSS</a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6" id="notes-grid">
            @forelse($notes as $note)
                @php $slug = $note['slug'] ?? \Illuminate\Support\Str::slug($note['title_en'] ?? 'note'); @endphp
                <a href="{{ route('notes.show', $slug) }}" data-note-card data-search="{{ strtolower(($note['title_en'] ?? '').' '.($note['title_id'] ?? '').' '.($note['tag'] ?? '').' '.($note['excerpt_en'] ?? '')) }}" class="dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-2xl p-6 md:p-8 flex flex-col justify-between hover:border-emerald-500/50 transition-all group">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-4 font-mono text-[10px] tracking-widest uppercase">
                            <span class="text-emerald-500">{{ $note['tag'] ?? 'ENGINEERING' }}</span>
                            <span class="text-zinc-500">{{ $note['published_at'] ?? '' }} · {{ $note['read_time'] ?? '4 MIN READ' }}</span>
                        </div>
                        <h2 class="text-2xl font-bold mb-3 group-hover:text-emerald-400 transition-colors">
                            <span class="lang-en">{{ $note['title_en'] ?? '' }}</span>
                            <span class="lang-id">{{ $note['title_id'] ?? ($note['title_en'] ?? '') }}</span>
                        </h2>
                        <p class="dark:text-zinc-400 text-zinc-600 text-sm leading-relaxed mb-6">
                            <span class="lang-en">{{ $note['excerpt_en'] ?? '' }}</span>
                            <span class="lang-id">{{ $note['excerpt_id'] ?? ($note['excerpt_en'] ?? '') }}</span>
                        </p>
                    </div>
                    <div class="font-mono text-xs text-emerald-500 font-semibold flex items-center gap-2">
                        <span class="lang-en">READ ARTICLE &rarr;</span>
                        <span class="lang-id">BACA ARTIKEL &rarr;</span>
                    </div>
                </a>
            @empty
                <div class="col-span-full dark:bg-[#121212] bg-white border dark:border-white/15 border-black/10 rounded-2xl p-10 text-center text-zinc-500 font-mono text-sm">
                    No engineering notes published yet.
                </div>
            @endforelse
        </div>

        @include('partials.footer', ['data' => $data])
    </main>
    @include('partials.mobile-sidebar', ['activePage' => 'notes'])
    @include('partials.floating-widgets')
    <script>
        document.getElementById('notes-search')?.addEventListener('input', (e) => {
            const q = e.target.value.trim().toLowerCase();
            document.querySelectorAll('[data-note-card]').forEach(card => {
                card.classList.toggle('hidden', q !== '' && !(card.dataset.search || '').includes(q));
            });
        });
    </script>
</body>
</html>
