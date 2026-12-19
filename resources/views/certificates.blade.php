<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificates & Awards | {{ $data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR' }}</title>
    @include('partials.seo-meta', ['pageTitle' => 'Certificates & Awards | ' . ($data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR'), 'pageDescription' => 'National BNSP certifications and competition awards vault.'])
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
    @include('partials.navbar', ['activePage' => 'certificates', 'data' => $data])
    @include('partials.command-palette', ['data' => $data])

    <main class="relative z-10 w-full max-w-[1800px] px-5 md:px-8 xl:px-12 mx-auto pt-28 pb-12">
        <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <div class="font-mono text-[10px] text-emerald-500 tracking-widest uppercase mb-2">CREDENTIALS VAULT // VERIFIED</div>
                <h1 class="text-4xl md:text-5xl font-bold tracking-tight uppercase">
                    <span class="lang-en">Certificates & Awards</span>
                    <span class="lang-id">Sertifikat & Penghargaan</span>
                </h1>
            </div>
            <div class="flex flex-wrap gap-2 font-mono text-[10px]">
                <button type="button" data-cert-filter="ALL" class="cert-filter-btn px-4 py-2 rounded-full bg-emerald-500/20 border border-emerald-500/40 text-emerald-400 cursor-pointer">ALL</button>
                <button type="button" data-cert-filter="CERTIFICATION" class="cert-filter-btn px-4 py-2 rounded-full dark:bg-[#121212] bg-white border dark:border-white/15 border-black/15 text-zinc-400 cursor-pointer">BNSP / CERTS</button>
                <button type="button" data-cert-filter="AWARD" class="cert-filter-btn px-4 py-2 rounded-full dark:bg-[#121212] bg-white border dark:border-white/15 border-black/15 text-zinc-400 cursor-pointer">AWARDS</button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($credentials as $cred)
                @php $type = strtoupper($cred['type'] ?? 'CERTIFICATION'); @endphp
                <div data-cert-card data-type="{{ $type }}" class="dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-2xl p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-4 font-mono text-[10px]">
                            <span class="px-2.5 py-1 rounded-full {{ $type === 'AWARD' ? 'bg-amber-500/15 text-amber-400 border border-amber-500/30' : 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' }}">{{ $type }}</span>
                            <span class="text-zinc-500">{{ $cred['year'] ?? '' }}</span>
                        </div>
                        <h2 class="text-xl font-bold mb-2">
                            <span class="lang-en">{{ $cred['title_en'] ?? '' }}</span>
                            <span class="lang-id">{{ $cred['title_id'] ?? ($cred['title_en'] ?? '') }}</span>
                        </h2>
                        <div class="font-mono text-xs text-zinc-500 mb-4">{{ $cred['issuer'] ?? '' }}</div>
                        <p class="dark:text-zinc-400 text-zinc-600 text-sm leading-relaxed mb-6">
                            <span class="lang-en">{{ $cred['summary_en'] ?? '' }}</span>
                            <span class="lang-id">{{ $cred['summary_id'] ?? ($cred['summary_en'] ?? '') }}</span>
                        </p>
                    </div>
                    <div class="pt-4 border-t dark:border-white/10 border-black/10 flex items-center justify-between gap-2 font-mono text-[11px]">
                        <span class="text-zinc-500 truncate">ID: {{ $cred['credential_id'] ?? 'VERIFIED' }}</span>
                        <div class="flex items-center gap-2 shrink-0">
                            @if(!empty($cred['credential_id']))
                            <button type="button" onclick="navigator.clipboard?.writeText('{{ $cred['credential_id'] }}'); this.textContent='COPIED!'; setTimeout(()=>this.textContent='COPY ID',1500)" class="px-2.5 py-1 rounded-lg dark:bg-white/5 bg-black/5 hover:text-emerald-400 cursor-pointer">COPY ID</button>
                            @endif
                            @if(!empty($cred['verify_url']))
                            <a href="{{ $cred['verify_url'] }}" target="_blank" rel="noopener noreferrer" class="px-2.5 py-1 rounded-lg bg-emerald-500/20 text-emerald-400">VERIFY &nearr;</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @include('partials.footer', ['data' => $data])
    </main>
    @include('partials.mobile-sidebar', ['activePage' => 'certificates'])
    @include('partials.floating-widgets')
    <script>
        document.querySelectorAll('.cert-filter-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const filter = btn.dataset.certFilter;
                document.querySelectorAll('.cert-filter-btn').forEach(b => {
                    b.classList.remove('bg-emerald-500/20', 'border-emerald-500/40', 'text-emerald-400');
                    b.classList.add('text-zinc-400');
                });
                btn.classList.add('bg-emerald-500/20', 'border-emerald-500/40', 'text-emerald-400');
                btn.classList.remove('text-zinc-400');
                document.querySelectorAll('[data-cert-card]').forEach(card => {
                    card.classList.toggle('hidden', filter !== 'ALL' && card.dataset.type !== filter);
                });
            });
        });
    </script>
</body>
</html>
