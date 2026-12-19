<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Route Not Found | ARCH.01</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .bg-grid-dark { background-image: linear-gradient(to right, #1f1f1f 1px, transparent 1px), linear-gradient(to bottom, #1f1f1f 1px, transparent 1px); background-size: 40px 40px; }
    </style>
</head>
<body class="min-h-screen bg-[#080808] text-white flex items-center justify-center p-5 relative overflow-hidden">
    <div class="fixed inset-0 bg-grid-dark z-0 pointer-events-none"></div>
    <div class="fixed inset-0 z-0 pointer-events-none bg-[#080808]/80"></div>

    <main class="relative z-10 w-full max-w-xl bg-[#121212]/95 border border-white/15 rounded-2xl p-8 md:p-12 text-center shadow-2xl">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/35 font-mono text-[10px] text-emerald-400 uppercase tracking-widest mb-6">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
            ARCH.01 // 404 ROUTE NOT FOUND
        </div>

        <h1 class="text-6xl md:text-7xl font-bold tracking-tight text-white mb-4">404</h1>
        <p class="text-zinc-400 text-sm md:text-base leading-relaxed mb-8">
            The requested route does not exist or has been moved. Return to the main portfolio or explore engineering notes and credentials below.
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="/" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 hover:bg-emerald-500/30 font-semibold text-sm transition-colors">
                &larr; Back to Portfolio
            </a>
            <a href="/notes" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-white/5 border border-white/15 text-zinc-300 hover:bg-white/10 font-mono text-xs uppercase tracking-wider transition-colors">
                Engineering Notes
            </a>
            <a href="/book" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-white/5 border border-white/15 text-zinc-300 hover:bg-white/10 font-mono text-xs uppercase tracking-wider transition-colors">
                Schedule Call
            </a>
        </div>
    </main>
</body>
</html>
