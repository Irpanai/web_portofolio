<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Card | {{ $data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR' }}</title>
    @include('partials.seo-meta', ['pageTitle' => 'Digital Card | ' . ($data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR')])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Instrument Sans', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
    </style>
</head>
<body class="dark:bg-[#070707] bg-zinc-50 dark:text-zinc-100 text-zinc-900 min-h-screen flex items-center justify-center p-5">
    @include('partials.command-palette')
    @php
        $email = $data['contact_email'] ?? 'muhammad.irfnak@gmail.com';
        $github = $data['contact_github'] ?? 'https://github.com/Irpanai';
        $cardUrl = route('card.show');
        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=' . urlencode($cardUrl);
    @endphp
    <main class="w-full max-w-md dark:bg-[#121212] bg-white border dark:border-white/15 border-black/10 rounded-3xl p-6 sm:p-8 shadow-2xl">
        <div class="flex items-center justify-between font-mono text-[10px] text-zinc-500 uppercase tracking-widest mb-6">
            <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>ARCH.CARD // ID</span>
            <a href="/" class="hover:text-emerald-400">PORTFOLIO &nearr;</a>
        </div>

        <div class="flex items-center gap-4 mb-6">
            <img src="{{ $data['hero_image'] ?? '/portfolio/fix.jpg' }}" alt="Portrait" class="w-16 h-16 rounded-2xl object-cover border dark:border-white/15 border-black/10">
            <div class="min-w-0">
                <h1 class="text-lg font-bold leading-tight truncate">{{ $data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR' }}</h1>
                <p class="text-xs dark:text-zinc-400 text-zinc-600 mt-1">{{ $data['hero_role'] ?? 'Full-Stack Web Developer & Software Engineer' }}</p>
            </div>
        </div>

        <div class="dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-white/10 border-black/10 rounded-2xl p-5 flex flex-col items-center text-center mb-6">
            <div class="bg-white p-3 rounded-xl mb-3">
                <img src="{{ $qrUrl }}" alt="QR Code for Digital Card" width="160" height="160" class="w-40 h-40">
            </div>
            <div class="font-mono text-[10px] text-zinc-500 uppercase tracking-widest">SCAN TO OPEN DIGITAL CARD</div>
        </div>

        <div class="space-y-2.5 mb-6">
            <a href="{{ route('card.vcard') }}" class="w-full py-3 px-4 rounded-xl bg-emerald-500/20 border border-emerald-500/40 text-emerald-400 hover:bg-emerald-500/30 font-semibold text-sm flex items-center justify-center gap-2 transition-colors">
                Save Contact (.vcf) &darr;
            </a>
            <button type="button" onclick="navigator.clipboard?.writeText('{{ $email }}'); this.textContent='Email Copied!'; setTimeout(()=>this.textContent='Copy Email: {{ $email }}',1800)" class="w-full py-2.5 px-4 rounded-xl dark:bg-white/5 bg-black/5 border dark:border-white/10 border-black/10 text-xs font-mono cursor-pointer">
                Copy Email: {{ $email }}
            </button>
            <div class="grid grid-cols-2 gap-2.5">
                <a href="{{ $github }}" target="_blank" rel="noopener noreferrer" class="py-2.5 px-3 rounded-xl dark:bg-white/5 bg-black/5 border dark:border-white/10 border-black/10 text-xs font-mono text-center hover:text-emerald-400">GitHub &nearr;</a>
                <a href="{{ route('cv.view') }}" target="_blank" rel="noopener noreferrer" class="py-2.5 px-3 rounded-xl dark:bg-white/5 bg-black/5 border dark:border-white/10 border-black/10 text-xs font-mono text-center hover:text-emerald-400">Resume PDF &nearr;</a>
            </div>
        </div>

        <div class="text-center font-mono text-[10px] text-zinc-500">
            {{ $data['contact_location'] ?? 'Banjarmasin, South Kalimantan, ID' }}
        </div>
    </main>
</body>
</html>
