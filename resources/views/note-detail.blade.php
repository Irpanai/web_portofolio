<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $note['title_en'] ?? 'Engineering Note' }} | MIA Portfolio</title>
    @include('partials.seo-meta', [
        'seoTitle' => ($note['title_en'] ?? 'Note') . ' | ' . ($data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR'),
        'seoDescription' => $note['excerpt_en'] ?? '',
        'seoImage' => route('og.image', ['type' => 'note', 'slug' => $note['slug'] ?? 'note']),
        'seoType' => 'article',
    ])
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

    @php
        $renderLines = function (?string $raw): array {
            return preg_split("/\r\n|\n|\r/", (string) $raw) ?: [];
        };
    @endphp

    <main class="relative z-10 w-full max-w-[1800px] px-5 md:px-8 xl:px-12 mx-auto pt-28 pb-12">
        <a href="{{ route('notes.index') }}" class="inline-flex items-center gap-2 font-mono text-xs text-zinc-500 hover:text-emerald-500 mb-8 transition-colors">
            &larr; <span class="lang-en">BACK TO ENGINEERING NOTES</span><span class="lang-id">KEMBALI KE CATATAN REKAYASA</span>
        </a>

        <article class="dark:bg-[#121212] bg-white border dark:border-white/15 border-black/10 rounded-2xl p-6 md:p-12">
            <div class="flex flex-wrap items-center justify-between gap-3 font-mono text-[11px] uppercase tracking-widest mb-4">
                <span class="text-emerald-500">{{ $note['tag'] ?? 'ENGINEERING' }}</span>
                <span class="text-zinc-500">{{ $note['published_at'] ?? '' }} · {{ $note['read_time'] ?? '4 MIN READ' }}</span>
            </div>

            <h1 class="text-3xl md:text-5xl font-bold tracking-tight mb-6">
                <span class="lang-en">{{ $note['title_en'] ?? '' }}</span>
                <span class="lang-id">{{ $note['title_id'] ?? ($note['title_en'] ?? '') }}</span>
            </h1>

            <p class="dark:text-zinc-400 text-zinc-600 text-base md:text-lg leading-relaxed pb-8 mb-8 border-b dark:border-white/10 border-black/10">
                <span class="lang-en">{{ $note['excerpt_en'] ?? '' }}</span>
                <span class="lang-id">{{ $note['excerpt_id'] ?? ($note['excerpt_en'] ?? '') }}</span>
            </p>

            <div class="space-y-4 text-sm md:text-base leading-relaxed dark:text-zinc-300 text-zinc-700 lang-en">
                @foreach($renderLines($note['content_en'] ?? '') as $line)
                    @php $trim = trim($line); @endphp
                    @if(str_starts_with($trim, '### '))
                        <h3 class="text-xl font-bold dark:text-white text-black pt-4">{{ substr($trim, 4) }}</h3>
                    @elseif(str_starts_with($trim, '## '))
                        <h2 class="text-2xl font-bold dark:text-white text-black pt-4">{{ substr($trim, 3) }}</h2>
                    @elseif(str_starts_with($trim, '- '))
                        <div class="flex gap-2.5 pl-2"><span class="text-emerald-500">•</span><span>{{ substr($trim, 2) }}</span></div>
                    @elseif($trim !== '')
                        <p>{{ $trim }}</p>
                    @endif
                @endforeach
            </div>

            <div class="space-y-4 text-sm md:text-base leading-relaxed dark:text-zinc-300 text-zinc-700 lang-id">
                @foreach($renderLines($note['content_id'] ?? ($note['content_en'] ?? '')) as $line)
                    @php $trim = trim($line); @endphp
                    @if(str_starts_with($trim, '### '))
                        <h3 class="text-xl font-bold dark:text-white text-black pt-4">{{ substr($trim, 4) }}</h3>
                    @elseif(str_starts_with($trim, '## '))
                        <h2 class="text-2xl font-bold dark:text-white text-black pt-4">{{ substr($trim, 3) }}</h2>
                    @elseif(str_starts_with($trim, '- '))
                        <div class="flex gap-2.5 pl-2"><span class="text-emerald-500">•</span><span>{{ substr($trim, 2) }}</span></div>
                    @elseif($trim !== '')
                        <p>{{ $trim }}</p>
                    @endif
                @endforeach
            </div>
            @include('partials.reaction-bar', ['reactType' => 'note', 'reactSlug' => (string) ($note['slug'] ?? 'note'), 'reactionCount' => $reactionCount ?? 0])
            @include('partials.share-print-bar', ['shareUrl' => url()->current(), 'shareTitle' => $note['title_en'] ?? 'Engineering Note'])
        </article>

        @include('partials.footer', ['data' => $data])
    </main>
    @include('partials.mobile-sidebar', ['activePage' => 'notes'])
    @include('partials.floating-widgets')
</body>
</html>
