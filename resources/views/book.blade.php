<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Schedule a Call | MIA Portfolio</title>
    @include('partials.seo-meta', ['pageTitle' => 'Schedule a Call | ' . ($data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR'), 'pageDescription' => 'Book a quick discovery call or technical interview slot.'])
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
        html[lang="id"] ul.lang-id { display: block; }
    </style>
</head>
<body class="min-h-screen relative overflow-x-hidden dark:bg-[#080808] bg-zinc-50 dark:text-white text-zinc-900 transition-colors duration-300">
    <div class="fixed inset-0 dark:bg-grid-dark bg-grid-light z-0 pointer-events-none"></div>
    <div class="fixed inset-0 z-0 pointer-events-none dark:bg-[#080808]/80 bg-zinc-50/75"></div>
    @include('partials.ambient-light')
    @include('partials.navbar', ['activePage' => 'book', 'data' => $data])
    @include('partials.command-palette', ['data' => $data])

    <main class="relative z-10 w-full max-w-[1800px] px-5 md:px-8 xl:px-12 mx-auto pt-4 pb-8">
        <div class="h-20 lg:h-24"></div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Left Column: Info & Availability -->
            <div class="lg:col-span-5 dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-2xl p-6 md:p-10 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)]">
                @php $isAvailable = ($data['hero_availability_status'] ?? '1') == '1'; @endphp
                <div class="inline-flex items-center gap-2 dark:bg-[#1a1a1a] bg-zinc-50 border dark:border-[#333] border-zinc-200 px-3 py-1.5 rounded-full mb-6 font-mono text-[10px] dark:text-zinc-300 text-zinc-600 uppercase tracking-widest">
                    <span class="w-1.5 h-1.5 rounded-full {{ $isAvailable ? 'bg-emerald-500 animate-pulse' : 'bg-red-500' }}"></span>
                    <span>ARCH.BOOK // {{ $isAvailable ? 'SLOTS OPEN' : 'STANDBY' }}</span>
                </div>

                <h1 class="text-3xl md:text-5xl font-bold tracking-tight uppercase mb-4">
                    <span class="lang-en">Schedule a Quick Call</span>
                    <span class="lang-id">Jadwalkan Diskusi Singkat</span>
                </h1>

                <p class="dark:text-zinc-400 text-zinc-600 text-sm md:text-base leading-relaxed mb-8">
                    <span class="lang-en">Pick your preferred time slot (WITA / UTC+8) and channel for a technical interview, project scoping, or freelance consultation.</span>
                    <span class="lang-id">Pilih preferensi waktu (WITA / UTC+8) dan kanal komunikasi untuk interview teknis, diskusi scope proyek, atau konsultasi freelance.</span>
                </p>

                <div class="space-y-3 mb-8">
                    <div class="dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-white/10 border-black/10 rounded-xl p-4">
                        <div class="font-mono text-[10px] text-emerald-500 uppercase tracking-widest mb-1">01 // SESSION FORMAT</div>
                        <div class="text-sm font-medium">15–30 min via Google Meet, WhatsApp, or Zoom</div>
                    </div>
                    <div class="dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-white/10 border-black/10 rounded-xl p-4">
                        <div class="font-mono text-[10px] text-emerald-500 uppercase tracking-widest mb-1">02 // INSTANT CONFIRMATION</div>
                        <div class="text-sm font-medium">Request syncs directly to Telegram &amp; Email</div>
                    </div>
                </div>

                <div class="pt-5 border-t dark:border-white/10 border-black/10 flex flex-wrap items-center justify-between gap-3 font-mono text-[11px] text-zinc-500">
                    <span>BASE: {{ $data['contact_location'] ?? 'Banjarmasin, Indonesia' }}</span>
                    <a href="/#contact" class="text-emerald-500 hover:underline">OR SEND MESSAGE &rarr;</a>
                </div>
            </div>

            <!-- Right Column: Booking Form -->
            <form id="book-form" class="lg:col-span-7 dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-2xl p-6 md:p-10 space-y-6 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)]">
                <input type="text" id="book-website" name="website" tabindex="-1" autocomplete="off" class="sr-only" aria-hidden="true">

                <div class="flex items-center justify-between border-b dark:border-white/10 border-black/10 pb-4">
                    <div>
                        <div class="font-mono text-[10px] dark:text-emerald-400 text-emerald-600 tracking-widest uppercase mb-1">TRANSMISSION // BOOKING</div>
                        <h2 class="text-xl md:text-2xl font-bold uppercase tracking-tight">RESERVE TIME SLOT</h2>
                    </div>
                    <span class="font-mono text-[10px] px-2.5 py-1 rounded-full dark:bg-white/5 bg-black/5 border dark:border-white/10 border-black/10 text-zinc-400">UTC+8</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="book-name" class="block font-mono text-[10px] dark:text-zinc-400 text-zinc-500 tracking-widest uppercase mb-2">Full Name *</label>
                        <input id="book-name" type="text" required placeholder="e.g. HR / Client Name" class="w-full dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-[#222] border-zinc-200 rounded-md px-4 py-3 text-sm focus:outline-none focus:border-emerald-500/60">
                    </div>
                    <div>
                        <label for="book-email" class="block font-mono text-[10px] dark:text-zinc-400 text-zinc-500 tracking-widest uppercase mb-2">Email Address *</label>
                        <input id="book-email" type="email" required placeholder="name@company.com" class="w-full dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-[#222] border-zinc-200 rounded-md px-4 py-3 text-sm focus:outline-none focus:border-emerald-500/60">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <label for="book-day" class="block font-mono text-[10px] dark:text-zinc-400 text-zinc-500 tracking-widest uppercase mb-2">Preferred Day</label>
                        <input id="book-day" type="date" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+1 day')) }}" class="w-full dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-[#222] border-zinc-200 rounded-md px-4 py-3 text-sm focus:outline-none focus:border-emerald-500/60">
                    </div>
                    <div>
                        <label for="book-slot" class="block font-mono text-[10px] dark:text-zinc-400 text-zinc-500 tracking-widest uppercase mb-2">Time Slot (WITA)</label>
                        <select id="book-slot" class="w-full dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-[#222] border-zinc-200 rounded-md px-4 py-3 text-sm focus:outline-none focus:border-emerald-500/60">
                            <option value="09:00 – 11:30 WITA">09:00 – 11:30 WITA</option>
                            <option value="13:30 – 16:30 WITA">13:30 – 16:30 WITA</option>
                            <option value="19:30 – 21:00 WITA">19:30 – 21:00 WITA</option>
                        </select>
                    </div>
                    <div>
                        <label for="book-duration" class="block font-mono text-[10px] dark:text-zinc-400 text-zinc-500 tracking-widest uppercase mb-2">Duration</label>
                        <select id="book-duration" class="w-full dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-[#222] border-zinc-200 rounded-md px-4 py-3 text-sm focus:outline-none focus:border-emerald-500/60">
                            <option value="15">15 Minutes</option>
                            <option value="30" selected>30 Minutes</option>
                            <option value="60">60 Minutes</option>
                        </select>
                    </div>
                    <div>
                        <label for="book-channel" class="block font-mono text-[10px] dark:text-zinc-400 text-zinc-500 tracking-widest uppercase mb-2">Channel</label>
                        <select id="book-channel" class="w-full dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-[#222] border-zinc-200 rounded-md px-4 py-3 text-sm focus:outline-none focus:border-emerald-500/60">
                            <option>Google Meet</option>
                            <option>WhatsApp Call / Chat</option>
                            <option>Zoom Meeting</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="book-notes" class="block font-mono text-[10px] dark:text-zinc-400 text-zinc-500 tracking-widest uppercase mb-2">Agenda / Discussion Topic *</label>
                    <textarea id="book-notes" rows="4" required placeholder="Briefly describe the role, project idea, or agenda..." class="w-full dark:bg-[#0a0a0a] bg-zinc-50 border dark:border-[#222] border-zinc-200 rounded-md px-4 py-3 text-sm focus:outline-none focus:border-emerald-500/60"></textarea>
                </div>

                <div id="book-status" class="hidden font-mono text-xs p-3.5 rounded-xl"></div>
                <div id="book-ics-wrap" class="hidden">
                    <button type="button" id="book-ics-btn" class="font-mono text-xs uppercase tracking-wider px-4 py-2.5 rounded-xl dark:bg-white/[0.05] bg-black/[0.05] border dark:border-emerald-500/40 border-emerald-500/30 dark:text-emerald-300 text-emerald-700 hover:bg-emerald-500/20 transition-all cursor-pointer">
                        &#128197; Download Calendar Invite (.ics) &darr;
                    </button>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2">
                    <span class="font-mono text-[10px] text-zinc-500 uppercase tracking-widest">ESTIMATED RESPONSE: &lt; 24 HOURS</span>
                    <button type="submit" id="book-submit-btn" class="w-full sm:w-auto px-7 py-3.5 rounded-xl backdrop-blur-md dark:bg-emerald-500/20 bg-emerald-500/15 border border-emerald-500/40 dark:text-emerald-300 text-emerald-700 hover:bg-emerald-500/30 font-bold text-sm transition-all shadow-lg shadow-emerald-500/10 cursor-pointer">
                        Confirm Call Request &rarr;
                    </button>
                </div>
            </form>
        </div>

        @include('partials.footer', ['data' => $data])
    </main>

    @include('partials.mobile-sidebar', ['activePage' => 'book'])
    @include('partials.floating-widgets')
    <script>
        document.getElementById('book-form')?.addEventListener('submit', (e) => {
            e.preventDefault();
            const btn = document.getElementById('book-submit-btn');
            const status = document.getElementById('book-status');
            const name = document.getElementById('book-name').value.trim();
            const email = document.getElementById('book-email').value.trim();
            const day = document.getElementById('book-day').value;
            const slot = document.getElementById('book-slot').value;
            const duration = Number(document.getElementById('book-duration')?.value || 30);
            const channel = document.getElementById('book-channel').value;
            const notes = document.getElementById('book-notes').value.trim();
            const website = document.getElementById('book-website')?.value || '';
            const icsWrap = document.getElementById('book-ics-wrap');
            const icsBtn = document.getElementById('book-ics-btn');

            btn.disabled = true;
            btn.textContent = 'Sending Request...';

            fetch('/book', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify({
                    name,
                    email,
                    day,
                    slot,
                    duration,
                    channel,
                    notes,
                    website
                })
            }).then(r => r.json()).then(res => {
                status.classList.remove('hidden');
                if (res.success) {
                    status.className = 'font-mono text-xs p-3.5 rounded-xl bg-emerald-500/15 border border-emerald-500/35 text-emerald-400';
                    status.textContent = res.message || ('Call confirmed! Calendar invite (.ics) sent to ' + email);
                    if (res.ics && icsWrap && icsBtn) {
                        icsWrap.classList.remove('hidden');
                        icsBtn.onclick = () => {
                            const blob = new Blob([res.ics], { type: 'text/calendar;charset=utf-8' });
                            const a = document.createElement('a');
                            a.href = URL.createObjectURL(blob);
                            a.download = `call-booking-${day}.ics`;
                            a.click();
                        };
                    }
                    e.target.reset();
                } else {
                    status.className = 'font-mono text-xs p-3.5 rounded-xl bg-red-500/15 border border-red-500/35 text-red-400';
                    status.textContent = res.message || 'Please check all required fields.';
                }
            }).finally(() => {
                btn.disabled = false;
                btn.textContent = 'Confirm Call Request →';
            });
        });
    </script>
</body>
</html>
