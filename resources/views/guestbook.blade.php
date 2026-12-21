<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Developer Guestbook | MIA Portfolio</title>
    @include('partials.seo-meta', ['seoTitle' => 'Developer Guestbook | MIA Portfolio', 'seoDescription' => 'Leave a note, feedback, or digital signature on the portfolio visitor wall.'])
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
    @include('partials.navbar', ['activePage' => 'guestbook', 'data' => $data])
    @include('partials.command-palette', ['data' => $data])

    <main class="relative z-10 w-full max-w-[1800px] px-5 md:px-8 xl:px-12 mx-auto pt-4 pb-8">
        <div class="h-20 lg:h-24"></div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Sign Guestbook Form -->
            <form id="guestbook-form" class="lg:col-span-5 dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-2xl p-6 md:p-8 space-y-5 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)]">
                <input type="text" id="gb-website" name="website" tabindex="-1" autocomplete="off" class="sr-only" aria-hidden="true">

                <div class="inline-flex items-center gap-2 font-mono text-[10px] uppercase tracking-widest px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/35 text-emerald-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    MIA.WALL // PUBLIC GUESTBOOK
                </div>
                <h1 class="text-3xl font-bold tracking-tight uppercase">
                    <span class="lang-en">Sign the Guestbook</span>
                    <span class="lang-id">Tulis di Guestbook</span>
                </h1>
                <p class="dark:text-zinc-400 text-zinc-600 text-sm leading-relaxed">
                    <span class="lang-en">Drop a quick hello, feedback, or tech greeting on the visitor wall.</span>
                    <span class="lang-id">Tinggalkan sapaan singkat, masukan, atau kesan kunjungan Anda di dinding portofolio ini.</span>
                </p>

                <div>
                    <label for="gb-name" class="block font-mono text-[10px] dark:text-zinc-400 text-zinc-500 tracking-widest uppercase mb-2">Name / Handle *</label>
                    <input id="gb-name" type="text" required maxlength="80" placeholder="e.g. Alex / @alexdev" class="w-full dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-[#222] border-zinc-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500/60">
                </div>

                <div>
                    <label for="gb-role" class="block font-mono text-[10px] dark:text-zinc-400 text-zinc-500 tracking-widest uppercase mb-2">Role Badge</label>
                    <select id="gb-role" class="w-full dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-[#222] border-zinc-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500/60">
                        <option value="Developer">Developer</option>
                        <option value="Recruiter">Recruiter / HR</option>
                        <option value="Client">Client</option>
                        <option value="Visitor">Visitor</option>
                    </select>
                </div>

                <div>
                    <label for="gb-message" class="block font-mono text-[10px] dark:text-zinc-400 text-zinc-500 tracking-widest uppercase mb-2">Message *</label>
                    <textarea id="gb-message" rows="4" required minlength="3" maxlength="500" placeholder="Write a short message..." class="w-full dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-[#222] border-zinc-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500/60"></textarea>
                </div>

                <div id="gb-status" class="hidden font-mono text-xs p-3 rounded-xl"></div>

                <button type="submit" id="gb-btn" class="w-full py-3.5 rounded-xl dark:bg-emerald-500/20 bg-emerald-500/15 border border-emerald-500/40 dark:text-emerald-300 text-emerald-700 hover:bg-emerald-500/30 font-bold text-sm transition-all cursor-pointer">
                    Post Signature &rarr;
                </button>
            </form>

            <!-- Guestbook Wall -->
            <div class="lg:col-span-7 space-y-4">
                <div class="flex items-center justify-between px-1">
                    <span class="font-mono text-[10px] uppercase tracking-widest text-zinc-500">VISITOR SIGNATURES ({{ count($entries) }})</span>
                </div>
                <div id="guestbook-list" class="space-y-4">
                    @forelse($entries as $entry)
                        <div class="interactive-card dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-2xl p-5">
                            <div class="flex items-center justify-between gap-2 mb-2.5">
                                <div class="flex items-center gap-2.5">
                                    <span class="font-bold text-sm dark:text-white text-black">{{ $entry->name }}</span>
                                    <span class="font-mono text-[10px] px-2.5 py-0.5 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-400">
                                        {{ $entry->role_badge }}
                                    </span>
                                </div>
                                <span class="font-mono text-[10px] text-zinc-500">{{ $entry->created_at?->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm dark:text-zinc-300 text-zinc-700 leading-relaxed">{{ $entry->message }}</p>
                        </div>
                    @empty
                        <div id="gb-empty" class="dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-2xl p-10 text-center font-mono text-xs text-zinc-500">
                            Be the first to sign the developer guestbook!
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        @include('partials.footer', ['data' => $data])
    </main>

    @include('partials.mobile-sidebar', ['activePage' => 'guestbook'])
    @include('partials.floating-widgets', ['data' => $data])

    <script>
        document.getElementById('guestbook-form')?.addEventListener('submit', (e) => {
            e.preventDefault();
            const btn = document.getElementById('gb-btn');
            const status = document.getElementById('gb-status');
            const name = document.getElementById('gb-name').value.trim();
            const role_badge = document.getElementById('gb-role').value;
            const message = document.getElementById('gb-message').value.trim();
            const website = document.getElementById('gb-website')?.value || '';

            btn.disabled = true;
            fetch('/guestbook', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify({ name, role_badge, message, website })
            }).then(r => r.json()).then(res => {
                status.classList.remove('hidden');
                if (res.success && res.entry) {
                    status.className = 'font-mono text-xs p-3 rounded-xl bg-emerald-500/15 border border-emerald-500/35 text-emerald-400';
                    status.textContent = 'Signature posted to guestbook!';
                    document.getElementById('gb-empty')?.remove();
                    const list = document.getElementById('guestbook-list');
                    if (list) {
                        const card = document.createElement('div');
                        card.className = 'interactive-card dark:bg-[#121212]/90 bg-white/90 border dark:border-emerald-500/35 border-emerald-500/30 rounded-2xl p-5';
                        card.innerHTML = `<div class="flex items-center justify-between gap-2 mb-2.5">
                            <div class="flex items-center gap-2.5">
                                <span class="font-bold text-sm dark:text-white text-black"></span>
                                <span class="font-mono text-[10px] px-2.5 py-0.5 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-400"></span>
                            </div>
                            <span class="font-mono text-[10px] text-zinc-500">just now</span>
                        </div>
                        <p class="text-sm dark:text-zinc-300 text-zinc-700 leading-relaxed"></p>`;
                        card.querySelector('.font-bold').textContent = res.entry.name;
                        card.querySelector('.rounded-full').textContent = res.entry.role_badge;
                        card.querySelector('p').textContent = res.entry.message;
                        list.prepend(card);
                    }
                    e.target.reset();
                } else {
                    status.className = 'font-mono text-xs p-3 rounded-xl bg-red-500/15 border border-red-500/35 text-red-400';
                    status.textContent = res.message || 'Please check your input.';
                }
            }).finally(() => {
                btn.disabled = false;
            });
        });
    </script>
</body>
</html>
