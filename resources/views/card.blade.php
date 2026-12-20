<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Digital Card | {{ $data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR' }}</title>
    @include('partials.seo-meta', ['seoTitle' => 'Digital Business Card | ' . ($data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR'), 'seoDescription' => 'Scan QR code or save contact vCard (.vcf) for Muhammad Irfan Akbar.'])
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
    @include('partials.navbar', ['activePage' => 'card', 'data' => $data])
    @include('partials.command-palette', ['data' => $data])

    @php
        $email = $data['contact_email'] ?? 'muhammad.irfnak@gmail.com';
        $github = $data['contact_github'] ?? 'https://github.com/Irpanai';
        $linkedin = $data['contact_linkedin'] ?? '';
        $location = $data['contact_location'] ?? 'Banjarmasin, South Kalimantan, ID';
        $isAvailable = ($data['hero_availability_status'] ?? '1') == '1';
        $cardUrl = route('card.show');
        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=240x240&data=' . urlencode($cardUrl);
    @endphp

    <main class="relative z-10 w-full max-w-[1800px] px-5 md:px-8 xl:px-12 mx-auto pt-4 pb-8">
        <div class="h-20 lg:h-24"></div>

        <!-- Page Header -->
        <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <div class="font-mono text-[10px] text-emerald-500 tracking-widest uppercase mb-2">ARCH.CARD // DIGITAL PASS</div>
                <h1 class="text-3xl md:text-5xl font-bold tracking-tight uppercase">
                    <span class="lang-en">Digital Business Card</span>
                    <span class="lang-id">Kartu Nama Digital</span>
                </h1>
            </div>
            <button type="button" id="share-card-btn" class="w-max font-mono text-[11px] px-4 py-2 rounded-full dark:bg-white/5 bg-black/5 border dark:border-white/15 border-black/15 dark:text-zinc-300 text-zinc-700 hover:border-emerald-500/40 uppercase tracking-wider transition-colors cursor-pointer">
                <span id="share-card-label">Share Card Link &nearr;</span>
            </button>
        </div>

        <!-- Physical Business Card Style Layout -->
        <div class="max-w-4xl mx-auto">
            <div class="relative dark:bg-[#121212]/95 bg-white/95 border dark:border-emerald-500/30 border-emerald-500/25 rounded-3xl p-6 sm:p-8 md:p-10 shadow-[0_0_60px_rgba(16,185,129,0.08),inset_0_1px_0_rgba(255,255,255,0.06)] overflow-hidden">
                <!-- Subtle Card Top Strip -->
                <div class="flex flex-wrap items-center justify-between gap-3 pb-6 mb-6 border-b dark:border-white/10 border-black/10 font-mono text-[10px] tracking-widest uppercase">
                    <div class="flex items-center gap-2 dark:text-emerald-400 text-emerald-600">
                        <span class="w-2 h-2 rounded-full {{ $isAvailable ? 'bg-emerald-500 animate-pulse' : 'bg-red-500' }}"></span>
                        <span>{{ $isAvailable ? 'STATUS: AVAILABLE FOR HIRE' : 'STATUS: STANDBY' }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-zinc-500">
                        <span>ID // ARCH-01</span>
                        <span class="px-2 py-0.5 rounded bg-emerald-500/15 border border-emerald-500/30 text-emerald-400">VERIFIED</span>
                    </div>
                </div>

                <!-- Card Body: Left Identity & Actions, Right QR Badge -->
                <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                    <div class="md:col-span-7 flex flex-col justify-between gap-6">
                        <div class="flex items-start gap-4 sm:gap-5">
                            <img src="{{ $data['hero_image'] ?? '/portfolio/fix.jpg' }}" alt="{{ $data['hero_name'] ?? 'Portrait' }}" class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl object-cover object-top border-2 border-emerald-500/40 shrink-0 shadow-lg" style="object-position: center {{ $data['hero_image_align'] ?? '14' }}%;">
                            <div class="min-w-0">
                                <h2 class="text-xl sm:text-2xl font-bold tracking-tight uppercase leading-snug dark:text-white text-black">
                                    {{ $data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR, S.TR.KOM.' }}
                                </h2>
                                <p class="text-sm font-medium dark:text-emerald-400 text-emerald-700 mt-1">
                                    {{ $data['hero_role'] ?? 'Full-Stack Web Developer & Software Engineer' }}
                                </p>
                                <div class="font-mono text-[11px] dark:text-zinc-400 text-zinc-600 mt-2">
                                    {{ $location }}
                                </div>
                            </div>
                        </div>

                        <!-- Card Quick Actions -->
                        <div class="space-y-3">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <a href="{{ route('card.vcard') }}" class="py-3 px-4 rounded-xl backdrop-blur-md dark:bg-emerald-500/20 bg-emerald-500/15 border border-emerald-500/40 dark:text-emerald-300 text-emerald-700 hover:bg-emerald-500/30 font-bold text-xs font-mono uppercase tracking-wider flex items-center justify-center gap-2 transition-colors">
                                    Save Contact (.vcf) &darr;
                                </a>
                                <button type="button" onclick="navigator.clipboard?.writeText('{{ $email }}'); this.textContent='EMAIL COPIED!'; setTimeout(()=>this.textContent='COPY EMAIL',1800)" class="py-3 px-4 rounded-xl dark:bg-white/5 bg-black/5 border dark:border-white/15 border-black/15 dark:text-zinc-200 text-zinc-800 hover:border-emerald-500/40 text-xs font-mono uppercase tracking-wider cursor-pointer transition-colors">
                                    COPY EMAIL
                                </button>
                            </div>

                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 font-mono text-xs">
                                <a href="{{ $github }}" target="_blank" rel="noopener noreferrer" class="py-2.5 px-3 rounded-xl dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-white/10 border-black/10 text-center dark:text-zinc-300 text-zinc-700 hover:border-emerald-500/40 transition-colors">GitHub &nearr;</a>
                                @if(!empty($linkedin))
                                <a href="{{ $linkedin }}" target="_blank" rel="noopener noreferrer" class="py-2.5 px-3 rounded-xl dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-white/10 border-black/10 text-center dark:text-zinc-300 text-zinc-700 hover:border-emerald-500/40 transition-colors">LinkedIn &nearr;</a>
                                @else
                                <a href="{{ route('book.show') }}" class="py-2.5 px-3 rounded-xl dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-white/10 border-black/10 text-center dark:text-zinc-300 text-zinc-700 hover:border-emerald-500/40 transition-colors">Schedule &nearr;</a>
                                @endif
                                <a href="{{ route('resume.show') }}" class="col-span-2 sm:col-span-1 py-2.5 px-3 rounded-xl dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-white/10 border-black/10 text-center dark:text-zinc-300 text-zinc-700 hover:border-emerald-500/40 transition-colors">Web Resume &nearr;</a>
                            </div>
                        </div>

                        <div class="pt-4 border-t dark:border-white/10 border-black/10 flex flex-wrap items-center justify-between gap-2 font-mono text-[10px] dark:text-zinc-400 text-zinc-600">
                            <span class="truncate">{{ $email }}</span>
                            <span>IRPANAI.VERCEL.APP</span>
                        </div>
                    </div>

                    <!-- Right: QR Code Pass -->
                    <div class="md:col-span-5 dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-white/10 border-black/10 rounded-2xl p-6 flex flex-col items-center justify-center text-center">
                        <div class="bg-white p-3.5 rounded-2xl shadow-md mb-4">
                            <img src="{{ $qrUrl }}" alt="QR Code for Digital Card" width="180" height="180" class="w-40 h-40 sm:w-44 sm:h-44">
                        </div>
                        <div class="font-mono text-[10px] text-emerald-500 tracking-widest uppercase mb-1">SCAN QR TO CONNECT</div>
                        <div class="font-mono text-[10px] dark:text-zinc-400 text-zinc-600">
                            <span class="lang-en">Instant mobile contact &amp; portfolio pass</span>
                            <span class="lang-id">Simpan kontak &amp; buka portofolio instan</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include('partials.footer', ['data' => $data])
    </main>

    @include('partials.mobile-sidebar', ['activePage' => 'card'])
    @include('partials.floating-widgets')
    <script>
        document.getElementById('share-card-btn')?.addEventListener('click', async () => {
            const label = document.getElementById('share-card-label');
            const url = window.location.href;
            if (navigator.share) {
                try {
                    await navigator.share({ title: document.title, url });
                    return;
                } catch (e) {}
            }
            try {
                await navigator.clipboard.writeText(url);
                if (label) {
                    label.textContent = 'LINK COPIED!';
                    setTimeout(() => { label.textContent = 'Share Card Link ↗'; }, 1800);
                }
            } catch (e) {}
        });
    </script>
</body>
</html>
