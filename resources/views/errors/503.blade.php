<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>503 — Scheduled Maintenance | MIA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', ui-monospace, monospace; }
        .bg-grid-dark {
            background-image: linear-gradient(to right, #1f1f1f 1px, transparent 1px),
                              linear-gradient(to bottom, #1f1f1f 1px, transparent 1px);
            background-size: 40px 40px;
        }
        @keyframes mascot-503 {
            0%, 24.9% { background-position: 0% 33.333%; }      /* Thinking chin-tap */
            25%, 49.9% { background-position: 100% 33.333%; }   /* Excited Aha! */
            50%, 74.9% { background-position: 66.666% 0%; }     /* Friendly wave */
            75%, 100% { background-position: 100% 0%; }         /* Thumbs up */
        }
        .mascot-animated {
            background-image: url('/portfolio/bot-mascot-16-sprite.jpg');
            background-size: 400% 400%;
            background-repeat: no-repeat;
            animation: mascot-503 3.2s steps(1, end) infinite;
        }
    </style>
</head>
<body class="min-h-screen bg-[#080808] text-white flex items-center justify-center p-5 relative overflow-hidden">
    <div class="fixed inset-0 bg-grid-dark z-0 pointer-events-none"></div>
    <div class="fixed inset-0 z-0 pointer-events-none bg-[radial-gradient(circle_at_center,rgba(16,185,129,0.14)_0%,rgba(8,8,8,0.88)_65%)]"></div>

    <main class="relative z-10 w-full max-w-2xl bg-[#121212]/95 border border-white/15 rounded-3xl p-7 sm:p-10 md:p-12 text-center shadow-[0_0_60px_rgba(16,185,129,0.08)]">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/15 border border-emerald-500/35 font-mono text-[10px] text-emerald-400 uppercase tracking-widest mb-6">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
            ARCH.01 // SYSTEM UPGRADE IN PROGRESS
        </div>

        <div class="relative w-40 h-40 sm:w-44 sm:h-44 mx-auto mb-6" style="width: 168px; height: 168px;">
            <div class="absolute inset-0 rounded-3xl bg-emerald-500/20 blur-xl animate-pulse"></div>
            <div class="relative w-full h-full rounded-3xl p-1 bg-gradient-to-tr from-emerald-500/70 via-emerald-300/50 to-white/20 shadow-2xl">
                <div class="w-full h-full rounded-[20px] overflow-hidden bg-[#0d0d0d] mascot-animated" role="img" aria-label="Animated Irfan Mascot during maintenance"></div>
                <span class="absolute -bottom-2 -right-2 px-2.5 py-0.5 rounded-full bg-[#0a0a0a] border border-emerald-500/50 font-mono text-[11px] font-bold text-emerald-400 shadow-lg">503</span>
            </div>
        </div>

        <h1 class="text-4xl sm:text-5xl font-bold tracking-tight uppercase text-white mb-3">Scheduled Maintenance</h1>
        <p class="text-zinc-300 text-sm sm:text-base leading-relaxed max-w-md mx-auto mb-8">
            We are deploying system improvements and database optimizations. Everything will be back online shortly — thank you for your patience!
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            <button type="button" onclick="window.location.reload()" class="w-full sm:w-auto whitespace-nowrap px-6 py-3 rounded-xl bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 hover:bg-emerald-500/30 font-semibold text-sm transition-colors cursor-pointer">
                &#x21bb; Check Status Again
            </button>
            <a href="mailto:muhammad.irfnak@gmail.com" class="w-full sm:w-auto whitespace-nowrap px-5 py-3 rounded-xl bg-white/5 border border-white/15 text-zinc-300 hover:bg-white/10 font-mono text-xs uppercase tracking-wider transition-colors">
                Direct Email &rarr;
            </a>
        </div>
    </main>
</body>
</html>
