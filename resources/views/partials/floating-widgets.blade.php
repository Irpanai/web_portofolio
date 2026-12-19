<style>
    @keyframes bot-bob {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-5px); }
    }
    .bot-mascot-float {
        animation: bot-bob 3s ease-in-out infinite;
    }
    .bot-mascot-float:hover {
        animation-play-state: paused;
    }
    @keyframes bot-sprite-idle {
        0%, 24% { background-position: 0% 0%; }          /* Calm smile */
        24.1%, 31% { background-position: 33.333% 0%; }  /* Blink */
        31.1%, 48% { background-position: 66.666% 0%; }  /* Wave */
        48.1%, 62% { background-position: 100% 0%; }     /* Thumbs up */
        62.1%, 78% { background-position: 0% 66.666%; }  /* Cool wink */
        78.1%, 100% { background-position: 100% 66.666%; } /* Proud nod */
    }
    @keyframes bot-sprite-talk {
        0%, 24% { background-position: 33.333% 33.333%; }   /* Talking */
        24.1%, 49% { background-position: 66.666% 33.333%; } /* Explaining palm */
        49.1%, 74% { background-position: 100% 33.333%; }   /* Excited Aha! */
        74.1%, 100% { background-position: 33.333% 66.666%; } /* Pointing forward */
    }
    @keyframes bot-sprite-think {
        0%, 45% { background-position: 0% 33.333%; }     /* Chin tap thinking */
        45.1%, 75% { background-position: 100% 33.333%; } /* Aha! */
        75.1%, 100% { background-position: 33.333% 0%; }  /* Blink */
    }
    @keyframes bot-sprite-celebrate {
        0%, 35% { background-position: 100% 100%; }      /* Big laugh */
        35.1%, 70% { background-position: 100% 0%; }     /* Thumbs up */
        70.1%, 100% { background-position: 66.666% 66.666%; } /* Wow! */
    }
    @keyframes bot-sprite-contact {
        0%, 50% { background-position: 66.666% 100%; }   /* Heart grateful */
        50.1%, 100% { background-position: 33.333% 66.666%; } /* Pointing */
    }
    @keyframes bot-sprite-error {
        0%, 50% { background-position: 0% 100%; }        /* Confused scratch */
        50.1%, 100% { background-position: 33.333% 100%; } /* Shrug */
    }
    .bot-sprite-live.sprite-ready {
        background-image: url('/portfolio/bot-mascot-16-sprite.jpg');
        background-size: 400% 400%;
        background-repeat: no-repeat;
        animation: bot-sprite-idle 6s steps(1, end) infinite;
    }
    #ai-bot-toggle:hover .bot-sprite-live.sprite-ready {
        background-position: 66.666% 0%;
        animation: none;
    }
    .bot-sprite-live.sprite-ready.is-thinking {
        animation: bot-sprite-think 1.3s steps(1, end) infinite;
    }
    .bot-sprite-live.sprite-ready.is-talking {
        animation: bot-sprite-talk 0.8s steps(1, end) infinite;
    }
    .bot-sprite-live.sprite-ready.mood-celebrate {
        animation: bot-sprite-celebrate 1.8s steps(1, end) infinite;
    }
    .bot-sprite-live.sprite-ready.mood-contact {
        animation: bot-sprite-contact 1.8s steps(1, end) infinite;
    }
    .bot-sprite-live.sprite-ready.mood-error {
        animation: bot-sprite-error 1.8s steps(1, end) infinite;
    }
    .bot-sprite-live.sprite-ready img {
        opacity: 0;
    }
    @keyframes typing-dot {
        0%, 80%, 100% { transform: scale(0.7); opacity: 0.4; }
        40% { transform: scale(1); opacity: 1; }
    }
    .ai-dot-1 { animation: typing-dot 1.2s infinite ease-in-out 0s; }
    .ai-dot-2 { animation: typing-dot 1.2s infinite ease-in-out 0.2s; }
    .ai-dot-3 { animation: typing-dot 1.2s infinite ease-in-out 0.4s; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<!-- Floating Scroll-to-Top + AI Bot Mascot -->
<div class="fixed bottom-5 right-5 sm:bottom-7 sm:right-7 z-40 flex flex-col items-end gap-3 pointer-events-none">

    <!-- AI Chat Window -->
    <div id="ai-chat-window" class="pointer-events-auto hidden opacity-0 translate-y-4 transition-all duration-300 w-[calc(100vw-2.5rem)] sm:w-[375px] max-h-[75vh] dark:bg-[#121212] bg-white border dark:border-[#2a2a2a] border-zinc-200 rounded-2xl shadow-2xl flex flex-col overflow-hidden mb-1">
        <!-- Header -->
        <div class="px-4 py-3.5 border-b dark:border-[#222] border-zinc-200 dark:bg-[#0c0c0c] bg-zinc-50 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="relative w-10 h-10 shrink-0">
                    <div class="w-full h-full rounded-full overflow-hidden border-2 border-emerald-500/70 dark:bg-[#181818] bg-zinc-100 bot-sprite-live" id="ai-header-avatar">
                        <img src="/portfolio/bot-mascot.png" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='/portfolio/profile.jpg';" alt="Irfan AI Bot" class="w-full h-full object-cover">
                    </div>
                    <span class="absolute bottom-0 right-0 w-2.5 h-2.5 rounded-full bg-emerald-500 ring-2 dark:ring-[#0c0c0c] ring-white"></span>
                </div>
                <div>
                    <div class="text-xs font-bold dark:text-white text-black tracking-wide flex items-center gap-1.5">
                        IRFAN.AI
                        <span class="font-mono text-[9px] px-1.5 py-0.5 rounded bg-emerald-500/15 text-emerald-500 font-semibold">ONLINE</span>
                    </div>
                    <div class="font-mono text-[10px] dark:text-zinc-400 text-zinc-500">
                        <span class="lang-en">Portfolio Assistant</span>
                        <span class="lang-id">Asisten Portofolio</span>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="toggleLang()" title="Ganti Bahasa / Switch Language" class="font-mono text-[10px] px-2 py-1 rounded-lg dark:bg-[#1a1a1a] bg-zinc-200/70 dark:text-zinc-300 text-zinc-700 hover:border-emerald-500 border border-transparent transition-colors cursor-pointer">
                    <span class="lang-en">EN &harr; ID</span>
                    <span class="lang-id">ID &harr; EN</span>
                </button>
                <button type="button" onclick="toggleAiChat()" aria-label="Close AI Chat" class="w-8 h-8 rounded-full dark:bg-[#1a1a1a] bg-zinc-200/70 dark:text-zinc-400 text-zinc-600 hover:text-black dark:hover:text-white flex items-center justify-center transition-colors cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
        </div>

        <!-- Messages -->
        <div id="ai-chat-messages" class="p-4 flex-1 overflow-y-auto flex flex-col gap-3 text-xs sm:text-[13px] min-h-[240px] max-h-[340px]">
            <div class="flex items-start gap-2.5">
                <div class="w-7 h-7 rounded-full overflow-hidden border border-emerald-500/40 shrink-0 mt-0.5 bot-sprite-live">
                    <img src="/portfolio/bot-mascot.png" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='/portfolio/profile.jpg';" alt="Bot" class="w-full h-full object-cover">
                </div>
                <div class="dark:bg-[#1a1a1a] bg-zinc-100 dark:text-zinc-200 text-zinc-800 px-3.5 py-2.5 rounded-2xl rounded-tl-sm leading-relaxed border dark:border-[#262626] border-zinc-200">
                    <span class="lang-en">Hi! I'm Irfan's AI assistant. Ask me anything about his projects, skills, education, or how to hire him.</span>
                    <span class="lang-id">Halo! Saya asisten AI Irfan. Silakan tanya apa saja tentang profil, proyek, keahlian, pendidikan, atau cara menghubunginya.</span>
                </div>
            </div>
        </div>

        <!-- Quick Prompt Chips (Single-row horizontal scroll) -->
        <div class="px-4 pb-2.5 flex items-center gap-1.5 overflow-x-auto whitespace-nowrap no-scrollbar">
            <button type="button" onclick="sendQuickPrompt(this)" data-en="Who is Irfan?" data-id="Siapa Irfan?" class="shrink-0 text-[10.5px] font-mono px-2.5 py-1 rounded-full dark:bg-[#1a1a1a] bg-zinc-100 border dark:border-[#2a2a2a] border-zinc-200 dark:text-zinc-300 text-zinc-700 hover:border-emerald-500 dark:hover:text-emerald-400 hover:text-emerald-600 transition-colors cursor-pointer">
                <span class="lang-en">Who is Irfan?</span><span class="lang-id">Siapa Irfan?</span>
            </button>
            <button type="button" onclick="sendQuickPrompt(this)" data-en="What projects has he built?" data-id="Apa saja proyeknya?" class="shrink-0 text-[10.5px] font-mono px-2.5 py-1 rounded-full dark:bg-[#1a1a1a] bg-zinc-100 border dark:border-[#2a2a2a] border-zinc-200 dark:text-zinc-300 text-zinc-700 hover:border-emerald-500 dark:hover:text-emerald-400 hover:text-emerald-600 transition-colors cursor-pointer">
                <span class="lang-en">Projects</span><span class="lang-id">Proyek</span>
            </button>
            <button type="button" onclick="sendQuickPrompt(this)" data-en="What is his tech stack & skills?" data-id="Apa keahlian & tech stack-nya?" class="shrink-0 text-[10.5px] font-mono px-2.5 py-1 rounded-full dark:bg-[#1a1a1a] bg-zinc-100 border dark:border-[#2a2a2a] border-zinc-200 dark:text-zinc-300 text-zinc-700 hover:border-emerald-500 dark:hover:text-emerald-400 hover:text-emerald-600 transition-colors cursor-pointer">
                <span class="lang-en">Tech Stack</span><span class="lang-id">Tech Stack</span>
            </button>
            <button type="button" onclick="sendQuickPrompt(this)" data-en="Tell me about his work experience" data-id="Apa pengalaman kerjanya?" class="shrink-0 text-[10.5px] font-mono px-2.5 py-1 rounded-full dark:bg-[#1a1a1a] bg-zinc-100 border dark:border-[#2a2a2a] border-zinc-200 dark:text-zinc-300 text-zinc-700 hover:border-emerald-500 dark:hover:text-emerald-400 hover:text-emerald-600 transition-colors cursor-pointer">
                <span class="lang-en">Experience</span><span class="lang-id">Pengalaman</span>
            </button>
            <button type="button" onclick="sendQuickPrompt(this)" data-en="Education, GPA & awards?" data-id="Pendidikan, IPK & prestasi lomba?" class="shrink-0 text-[10.5px] font-mono px-2.5 py-1 rounded-full dark:bg-[#1a1a1a] bg-zinc-100 border dark:border-[#2a2a2a] border-zinc-200 dark:text-zinc-300 text-zinc-700 hover:border-emerald-500 dark:hover:text-emerald-400 hover:text-emerald-600 transition-colors cursor-pointer">
                <span class="lang-en">GPA & Awards</span><span class="lang-id">IPK & Lomba</span>
            </button>
            <button type="button" onclick="sendQuickPrompt(this)" data-en="What BNSP certifications does he have?" data-id="Apa saja sertifikasi BNSP-nya?" class="shrink-0 text-[10.5px] font-mono px-2.5 py-1 rounded-full dark:bg-[#1a1a1a] bg-zinc-100 border dark:border-[#2a2a2a] border-zinc-200 dark:text-zinc-300 text-zinc-700 hover:border-emerald-500 dark:hover:text-emerald-400 hover:text-emerald-600 transition-colors cursor-pointer">
                <span class="lang-en">BNSP Certs</span><span class="lang-id">Sertifikasi BNSP</span>
            </button>
            <button type="button" onclick="sendQuickPrompt(this)" data-en="What services does he offer?" data-id="Layanan jasa apa yang tersedia?" class="shrink-0 text-[10.5px] font-mono px-2.5 py-1 rounded-full dark:bg-[#1a1a1a] bg-zinc-100 border dark:border-[#2a2a2a] border-zinc-200 dark:text-zinc-300 text-zinc-700 hover:border-emerald-500 dark:hover:text-emerald-400 hover:text-emerald-600 transition-colors cursor-pointer">
                <span class="lang-en">Services</span><span class="lang-id">Layanan</span>
            </button>
            <button type="button" onclick="sendQuickPrompt(this)" data-en="How to contact or download CV?" data-id="Cara kontak & unduh CV?" class="shrink-0 text-[10.5px] font-mono px-2.5 py-1 rounded-full dark:bg-[#1a1a1a] bg-zinc-100 border dark:border-[#2a2a2a] border-zinc-200 dark:text-zinc-300 text-zinc-700 hover:border-emerald-500 dark:hover:text-emerald-400 hover:text-emerald-600 transition-colors cursor-pointer">
                <span class="lang-en">Contact & CV</span><span class="lang-id">Kontak & CV</span>
            </button>
        </div>

        <!-- Input -->
        <form onsubmit="submitAiChat(event)" class="p-3 border-t dark:border-[#222] border-zinc-200 dark:bg-[#0c0c0c] bg-zinc-50 flex items-center gap-2">
            <input id="ai-chat-input" type="text" autocomplete="off" maxlength="500" placeholder="Tanya dalam Bahasa Indonesia / English..." class="flex-1 dark:bg-[#181818] bg-white border dark:border-[#2a2a2a] border-zinc-300 dark:text-white text-zinc-900 rounded-xl px-3.5 py-2.5 text-xs focus:outline-none focus:border-emerald-500 transition-colors">
            <button type="submit" id="ai-chat-send" aria-label="Send message" class="w-9 h-9 rounded-xl backdrop-blur-md dark:bg-emerald-500/20 bg-emerald-500/15 border border-emerald-500/40 hover:bg-emerald-500/30 dark:text-emerald-300 text-emerald-700 flex items-center justify-center shrink-0 transition-all cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
            </button>
        </form>
    </div>

    <!-- Action Buttons Stack -->
    <div class="pointer-events-auto flex flex-col items-center gap-3">
        <!-- Scroll To Top Button with Circular Progress -->
        <button type="button" id="scroll-to-top-btn" onclick="scrollToTopSmooth()" aria-label="Kembali ke atas" title="Kembali ke atas" class="opacity-0 translate-y-4 pointer-events-none transition-all duration-300 relative w-11 h-11 rounded-full dark:bg-[#121212] bg-white border dark:border-[#2a2a2a] border-zinc-200 dark:text-white text-black shadow-lg hover:border-emerald-500 dark:hover:text-emerald-400 hover:text-emerald-600 hover:-translate-y-0.5 flex items-center justify-center cursor-pointer">
            <svg class="absolute inset-0 w-full h-full -rotate-90 pointer-events-none" viewBox="0 0 44 44">
                <circle cx="22" cy="22" r="19" fill="none" stroke="currentColor" stroke-width="2" class="dark:text-white/10 text-zinc-200" />
                <circle id="scroll-top-ring" cx="22" cy="22" r="19" fill="none" stroke="#10b981" stroke-width="2.2" stroke-linecap="round" stroke-dasharray="119.38" stroke-dashoffset="119.38" />
            </svg>
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" class="relative z-10"><polyline points="18 15 12 9 6 15"></polyline></svg>
        </button>

        <!-- Floating AI Mascot Button -->
        <button type="button" id="ai-bot-toggle" onclick="toggleAiChat()" aria-label="Buka AI Assistant" class="bot-mascot-float group relative w-14 h-14 rounded-full p-0.5 bg-gradient-to-tr from-emerald-500 via-emerald-400 to-zinc-300 shadow-xl shadow-emerald-500/20 hover:scale-105 transition-transform cursor-pointer">
            <div class="w-full h-full rounded-full overflow-hidden dark:bg-[#121212] bg-white bot-sprite-live" id="ai-float-avatar">
                <img src="/portfolio/bot-mascot.png" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='/portfolio/profile.jpg';" alt="Chat with Irfan AI" class="w-full h-full object-cover">
            </div>
            <span class="absolute -top-0.5 -right-0.5 flex h-3.5 w-3.5">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-emerald-500 border-2 dark:border-[#080808] border-white"></span>
            </span>
            <span class="hidden sm:block pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity absolute right-full mr-3 top-1/2 -translate-y-1/2 whitespace-nowrap font-mono text-[10px] dark:bg-[#121212] bg-white dark:text-white text-black border dark:border-[#2a2a2a] border-zinc-200 px-2.5 py-1.5 rounded-lg shadow-lg">
                <span class="lang-en">Ask IRFAN.AI</span>
                <span class="lang-id">Tanya IRFAN.AI</span>
            </span>
        </button>
    </div>
</div>

<script>
    function scrollToTopSmooth() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    (function () {
        const btn = document.getElementById('scroll-to-top-btn');
        const ring = document.getElementById('scroll-top-ring');
        const circumference = 119.38;

        function onScroll() {
            const scrollY = window.scrollY || document.documentElement.scrollTop;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const ratio = docHeight > 0 ? Math.min(1, Math.max(0, scrollY / docHeight)) : 0;

            if (ring) {
                ring.style.strokeDashoffset = (circumference * (1 - ratio)).toFixed(2);
            }
            if (btn) {
                if (scrollY > 280) {
                    btn.classList.remove('opacity-0', 'translate-y-4', 'pointer-events-none');
                } else {
                    btn.classList.add('opacity-0', 'translate-y-4', 'pointer-events-none');
                }
            }
        }

        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    })();

    function toggleAiChat() {
        const win = document.getElementById('ai-chat-window');
        if (!win) return;
        if (win.classList.contains('hidden')) {
            win.classList.remove('hidden');
            requestAnimationFrame(() => {
                win.classList.remove('opacity-0', 'translate-y-4');
            });
            const input = document.getElementById('ai-chat-input');
            if (input) setTimeout(() => input.focus(), 180);
        } else {
            win.classList.add('opacity-0', 'translate-y-4');
            setTimeout(() => win.classList.add('hidden'), 260);
        }
    }

    function appendChatBubble(text, isUser, moodClass = '') {
        const container = document.getElementById('ai-chat-messages');
        if (!container) return null;

        const wrapper = document.createElement('div');
        wrapper.className = isUser ? 'flex justify-end' : 'flex items-start gap-2.5';

        if (isUser) {
            const bubble = document.createElement('div');
            bubble.className = 'bg-emerald-500 text-black font-medium px-3.5 py-2.5 rounded-2xl rounded-tr-sm max-w-[82%] leading-relaxed whitespace-pre-line';
            bubble.textContent = text;
            wrapper.appendChild(bubble);
        } else {
            const avatar = document.createElement('div');
            avatar.className = ('w-7 h-7 rounded-full overflow-hidden border border-emerald-500/40 shrink-0 mt-0.5 bot-sprite-live sprite-ready ' + moodClass).trim();
            const img = document.createElement('img');
            img.src = '/portfolio/bot-mascot.png';
            img.onerror = function () { this.onerror = null; this.src = '/portfolio/profile.jpg'; };
            img.alt = 'Bot';
            img.className = 'w-full h-full object-cover';
            avatar.appendChild(img);

            const bubble = document.createElement('div');
            bubble.className = 'dark:bg-[#1a1a1a] bg-zinc-100 dark:text-zinc-200 text-zinc-800 px-3.5 py-2.5 rounded-2xl rounded-tl-sm max-w-[84%] leading-relaxed border dark:border-[#262626] border-zinc-200 whitespace-pre-line';
            bubble.textContent = text;

            wrapper.appendChild(avatar);
            wrapper.appendChild(bubble);
        }

        container.appendChild(wrapper);
        container.scrollTop = container.scrollHeight;
        return wrapper;
    }

    function appendTypingIndicator() {
        const container = document.getElementById('ai-chat-messages');
        if (!container) return null;

        const wrapper = document.createElement('div');
        wrapper.id = 'ai-typing-indicator';
        wrapper.className = 'flex items-start gap-2.5';
        wrapper.innerHTML = `
            <div class="w-7 h-7 rounded-full overflow-hidden border border-emerald-500/40 shrink-0 mt-0.5 bot-sprite-live sprite-ready is-thinking">
                <img src="/portfolio/bot-mascot.png" onerror="this.onerror=null;this.src='/portfolio/profile.jpg';" alt="Bot" class="w-full h-full object-cover">
            </div>
            <div class="dark:bg-[#1a1a1a] bg-zinc-100 px-4 py-3 rounded-2xl rounded-tl-sm border dark:border-[#262626] border-zinc-200 flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 ai-dot-1"></span>
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 ai-dot-2"></span>
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 ai-dot-3"></span>
            </div>
        `;
        container.appendChild(wrapper);
        container.scrollTop = container.scrollHeight;
        return wrapper;
    }

    function sendQuickPrompt(btn) {
        const lang = document.documentElement.getAttribute('lang') || 'id';
        const text = lang === 'en' ? btn.dataset.en : btn.dataset.id;
        const input = document.getElementById('ai-chat-input');
        if (input && text) {
            input.value = text;
            submitAiChat(new Event('submit'));
        }
    }

    function submitAiChat(event) {
        event.preventDefault();
        const input = document.getElementById('ai-chat-input');
        const sendBtn = document.getElementById('ai-chat-send');
        if (!input) return;

        const message = input.value.trim();
        if (!message) return;

        const lang = document.documentElement.getAttribute('lang') || 'id';
        appendChatBubble(message, true);
        input.value = '';
        input.disabled = true;
        if (sendBtn) sendBtn.disabled = true;

        const typingEl = appendTypingIndicator();
        const floatAv = document.getElementById('ai-float-avatar');
        const headAv = document.getElementById('ai-header-avatar');
        const moodClasses = ['is-thinking', 'is-talking', 'mood-celebrate', 'mood-contact', 'mood-error'];
        [floatAv, headAv].forEach(el => {
            if (!el) return;
            el.classList.remove(...moodClasses);
            el.classList.add('is-thinking');
        });

        fetch('{{ route('ai.chat') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ message, lang })
        })
        .then(res => res.json())
        .then(data => {
            if (typingEl) typingEl.remove();
            if (data && data.success && data.reply) {
                const lower = data.reply.toLowerCase();
                let mood = '';
                if (/(juara|award|cum laude|3\.90|bnsp|proyek|project|laravel|flutter|iot)/.test(lower)) {
                    mood = 'mood-celebrate';
                } else if (/(email|kontak|contact|hire|whatsapp|schedule|call|@)/.test(lower)) {
                    mood = 'mood-contact';
                }
                appendChatBubble(data.reply, false, mood);
                [floatAv, headAv].forEach(el => {
                    if (!el) return;
                    el.classList.remove('is-thinking');
                    el.classList.add('is-talking');
                });
                setTimeout(() => {
                    [floatAv, headAv].forEach(el => {
                        if (!el) return;
                        el.classList.remove('is-talking');
                        if (mood) el.classList.add(mood);
                    });
                    setTimeout(() => {
                        [floatAv, headAv].forEach(el => el?.classList.remove('mood-celebrate', 'mood-contact', 'mood-error'));
                    }, 3200);
                }, 1400);
            } else {
                appendChatBubble(lang === 'en' ? 'Sorry, something went wrong. Please try again.' : 'Maaf, terjadi kendala. Silakan coba lagi.', false, 'mood-error');
                [floatAv, headAv].forEach(el => {
                    el?.classList.remove('is-thinking');
                    el?.classList.add('mood-error');
                });
            }
        })
        .catch(() => {
            if (typingEl) typingEl.remove();
            [floatAv, headAv].forEach(el => {
                el?.classList.remove('is-thinking', 'is-talking');
                el?.classList.add('mood-error');
            });
            appendChatBubble(lang === 'en' ? 'Connection error. Please try again.' : 'Koneksi terputus. Silakan coba lagi.', false, 'mood-error');
        })
        .finally(() => {
            input.disabled = false;
            if (sendBtn) sendBtn.disabled = false;
            input.focus();
        });
    }
    window.addEventListener('load', () => {
        const activateSprite = () => {
            document.querySelectorAll('.bot-sprite-live').forEach(el => el.classList.add('sprite-ready'));
        };
        if ('requestIdleCallback' in window) {
            requestIdleCallback(activateSprite, { timeout: 1200 });
        } else {
            setTimeout(activateSprite, 400);
        }
    });
</script>
