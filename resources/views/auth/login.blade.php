<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SYSTEM LOGIN // PORTFOLIO CMS</title>
    @vite('resources/css/app.css')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        .bg-grid-dark {
            background-size: 40px 40px;
            background-image: linear-gradient(to right, #1f1f1f 1px, transparent 1px),
                              linear-gradient(to bottom, #1f1f1f 1px, transparent 1px);
        }
        @keyframes login-mascot-greet {
            0%, 30% { background-position: 66.666% 0%; }      /* Cheerful wave */
            30.1%, 48% { background-position: 33.333% 0%; }   /* Friendly blink */
            48.1%, 74% { background-position: 0% 0%; }        /* Warm smile */
            74.1%, 100% { background-position: 100% 0%; }     /* Thumbs up */
        }
        @keyframes login-mascot-error {
            0%, 50% { background-position: 0% 100%; }         /* Confused scratch */
            50.1%, 100% { background-position: 33.333% 100%; }/* Shrug */
        }
        .login-mascot-sprite {
            background-image: url('/portfolio/bot-mascot-16-sprite.jpg');
            background-size: 400% 400%;
            background-repeat: no-repeat;
            animation: login-mascot-greet 3.4s steps(1, end) infinite;
        }
        .login-mascot-sprite.has-error {
            animation: login-mascot-error 1.8s steps(1, end) infinite;
        }
        .login-mascot-sprite.is-peeking {
            background-position: 33.333% 0%;
            animation: none;
        }
    </style>
</head>
<body class="bg-[#080808] text-white min-h-screen flex flex-col items-center justify-center relative overflow-hidden p-5 selection:bg-emerald-500 selection:text-black">

    <!-- Background Elements matching Landing Page -->
    <div class="fixed inset-0 bg-grid-dark z-0 pointer-events-none"></div>
    <div class="fixed inset-0 bg-[#080808]/80 z-0 pointer-events-none"></div>
    @include('partials.ambient-light')

    <main class="relative z-10 w-full max-w-md">
        <!-- Header + Animated Greeting Mascot -->
        <div class="mb-7 text-center">
            <div class="relative w-24 h-24 mx-auto mb-4" style="width: 96px; height: 96px;">
                <div class="absolute inset-0 rounded-full bg-emerald-500/20 blur-xl animate-pulse"></div>
                <div class="relative w-full h-full rounded-full p-1 bg-gradient-to-tr from-emerald-500 via-emerald-300 to-zinc-400 shadow-xl shadow-emerald-500/20">
                    <div id="login-mascot" class="w-full h-full rounded-full overflow-hidden bg-[#0d0d0d] login-mascot-sprite {{ $errors->any() ? 'has-error' : '' }}" role="img" aria-label="Animated Irfan Mascot greeting"></div>
                </div>
                <span class="absolute -bottom-1 -right-2 px-2 py-0.5 rounded-full bg-[#0a0a0a] border border-emerald-500/45 font-mono text-[9px] font-bold text-emerald-400 shadow-md">
                    {{ $errors->any() ? 'RETRY?' : 'HI!' }}
                </span>
            </div>
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#121212] border border-white/15 font-mono text-[10px] text-emerald-400 uppercase tracking-widest mb-3 shadow-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                CMS.AUTH // SECURE TERMINAL
            </div>
            <h1 class="text-3xl sm:text-4xl font-bold tracking-tight uppercase mb-1.5">ACCESS TERMINAL</h1>
            <p class="font-mono text-[11px] text-zinc-400 tracking-widest uppercase">ARCH.01 // PORTFOLIO CONTROL PANEL</p>
        </div>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/40 text-red-400 font-mono text-xs p-4 mb-6 rounded-2xl backdrop-blur-md">
                @foreach ($errors->all() as $error)
                    <div>&gt; ERROR: {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- Glassmorphic Login Card -->
        <form method="POST" action="{{ route('login') }}" class="bg-[#121212]/90 backdrop-blur-md border border-white/15 rounded-2xl p-7 sm:p-8 shadow-[0_0_60px_rgba(16,185,129,0.08),inset_0_1px_0_rgba(255,255,255,0.06)]">
            @csrf

            <div class="mb-5">
                <label for="email" class="block font-mono text-[10px] text-zinc-400 tracking-widest uppercase mb-2">CREDENTIAL_ID (EMAIL)</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@domain.com"
                       class="w-full bg-[#0a0a0a] border border-white/10 text-white px-4 py-3 rounded-xl font-mono text-sm focus:outline-none focus:border-emerald-500/60 focus:ring-2 focus:ring-emerald-500/15 transition-all placeholder:text-zinc-600">
            </div>

            <div class="mb-7">
                <label for="password" class="block font-mono text-[10px] text-zinc-400 tracking-widest uppercase mb-2">ACCESS_KEY (PASSWORD)</label>
                <div class="relative">
                    <input id="password" type="password" name="password" required placeholder="••••••••••••"
                           class="w-full bg-[#0a0a0a] border border-white/10 text-white px-4 py-3 pr-11 rounded-xl font-mono text-sm focus:outline-none focus:border-emerald-500/60 focus:ring-2 focus:ring-emerald-500/15 transition-all placeholder:text-zinc-600">
                    <button type="button" onclick="const p=document.getElementById('password'); p.type = p.type==='password'?'text':'password';" aria-label="Toggle password visibility" class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-500 hover:text-emerald-400 transition-colors cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 hover:bg-emerald-500/30 font-bold uppercase tracking-widest text-xs font-mono py-4 rounded-xl transition-all shadow-lg shadow-emerald-500/10 flex items-center justify-center gap-2 cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" y1="12" x2="3" y2="12"></line></svg>
                INITIATE LOGIN
            </button>
        </form>

        <div class="mt-7 text-center">
            <a href="/" class="font-mono text-[11px] text-zinc-400 hover:text-emerald-400 tracking-widest uppercase transition-colors">
                &larr; RETURN TO PORTFOLIO
            </a>
        </div>
    </main>
    <script>
        (function () {
            const mascot = document.getElementById('login-mascot');
            const pwInput = document.getElementById('password');
            if (!mascot || !pwInput) return;
            pwInput.addEventListener('focus', () => mascot.classList.add('is-peeking'));
            pwInput.addEventListener('blur', () => mascot.classList.remove('is-peeking'));
        })();
    </script>
</body>
</html>
