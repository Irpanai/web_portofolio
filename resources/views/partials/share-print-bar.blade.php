@php
    $shareUrl = $shareUrl ?? url()->current();
    $shareTitle = $shareTitle ?? 'MIA Portfolio';
    $encodedUrl = urlencode($shareUrl);
    $encodedText = urlencode($shareTitle . ' — ' . $shareUrl);
    $barId = $barId ?? 'share-print-' . substr(md5($shareUrl), 0, 6);
@endphp

<div class="no-print mt-8 pt-6 border-t dark:border-white/10 border-black/10 flex flex-wrap items-center justify-between gap-4">
    <div class="flex flex-wrap items-center gap-2">
        <span class="font-mono text-[10px] uppercase tracking-widest dark:text-zinc-400 text-zinc-600 mr-1">
            <span class="lang-en">SHARE:</span><span class="lang-id">BAGIKAN:</span>
        </span>
        <a href="https://wa.me/?text={{ $encodedText }}" target="_blank" rel="noopener noreferrer" class="font-mono text-[11px] px-3 py-1.5 rounded-full dark:bg-white/[0.04] bg-black/[0.04] border dark:border-white/10 border-black/10 hover:border-emerald-500/40 dark:text-zinc-300 text-zinc-700 transition-all">
            WhatsApp
        </a>
        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $encodedUrl }}" target="_blank" rel="noopener noreferrer" class="font-mono text-[11px] px-3 py-1.5 rounded-full dark:bg-white/[0.04] bg-black/[0.04] border dark:border-white/10 border-black/10 hover:border-emerald-500/40 dark:text-zinc-300 text-zinc-700 transition-all">
            LinkedIn
        </a>
        <a href="https://twitter.com/intent/tweet?text={{ urlencode($shareTitle) }}&url={{ $encodedUrl }}" target="_blank" rel="noopener noreferrer" class="font-mono text-[11px] px-3 py-1.5 rounded-full dark:bg-white/[0.04] bg-black/[0.04] border dark:border-white/10 border-black/10 hover:border-emerald-500/40 dark:text-zinc-300 text-zinc-700 transition-all">
            X / Post
        </a>
        <button type="button" onclick="copyShareLink('{{ $shareUrl }}', '{{ $barId }}-copy')" id="{{ $barId }}-copy" class="font-mono text-[11px] px-3 py-1.5 rounded-full dark:bg-white/[0.04] bg-black/[0.04] border dark:border-white/10 border-black/10 hover:border-emerald-500/40 dark:text-emerald-400 text-emerald-600 transition-all cursor-pointer">
            Copy Link
        </button>
    </div>

    <button type="button" onclick="window.print()" class="font-mono text-[11px] uppercase tracking-wider px-4 py-2 rounded-full dark:bg-emerald-500/15 bg-emerald-500/10 border border-emerald-500/35 dark:text-emerald-300 text-emerald-700 hover:bg-emerald-500/25 transition-all inline-flex items-center gap-2 cursor-pointer">
        <span>&#128424;</span>
        <span class="lang-en">Export / Print PDF</span>
        <span class="lang-id">Cetak / Simpan PDF</span>
    </button>
</div>

<style>
@media print {
    header, #site-navbar-wrap, #mobile-sidebar, #floating-ai-widget, #scroll-top-btn, #cmd-palette-overlay, #project-lightbox, .no-print, footer {
        display: none !important;
    }
    body {
        background: #ffffff !important;
        color: #111111 !important;
    }
    .interactive-card, article {
        border-color: #d4d4d8 !important;
        background: #ffffff !important;
        color: #111111 !important;
        box-shadow: none !important;
    }
}
</style>

<script>
if (typeof window.copyShareLink !== 'function') {
    window.copyShareLink = function (url, btnId) {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(url).then(() => {
                const btn = document.getElementById(btnId);
                if (btn) {
                    const orig = btn.textContent;
                    btn.textContent = 'Copied!';
                    setTimeout(() => { btn.textContent = orig; }, 1800);
                }
            });
        }
    };
}
</script>
