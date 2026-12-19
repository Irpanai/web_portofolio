<!-- Appreciation / Reaction Bar -->
@php
    $reactType = $reactType ?? 'project';
    $reactSlug = $reactSlug ?? 'default';
    $reactCount = (int) ($reactionCount ?? 0);
@endphp
<div class="mt-8 pt-6 border-t dark:border-white/10 border-black/10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <div class="font-mono text-[10px] text-emerald-500 tracking-widest uppercase">FEEDBACK // APPRECIATION</div>
        <div class="text-sm dark:text-zinc-300 text-zinc-700 mt-0.5">
            <span class="lang-en">Found this {{ $reactType === 'note' ? 'article' : 'case study' }} helpful?</span>
            <span class="lang-id">{{ $reactType === 'note' ? 'Artikel' : 'Studi kasus' }} ini bermanfaat?</span>
        </div>
    </div>
    <div class="flex flex-wrap items-center gap-2.5">
        <button type="button" id="reaction-btn" data-type="{{ $reactType }}" data-slug="{{ $reactSlug }}" class="inline-flex items-center justify-center gap-2.5 px-5 py-2.5 rounded-xl dark:bg-emerald-500/15 bg-emerald-500/10 border border-emerald-500/40 dark:text-emerald-300 text-emerald-700 hover:bg-emerald-500/25 font-mono text-xs font-bold transition-all cursor-pointer">
            <span>⚡</span>
            <span id="reaction-label">HELPFUL</span>
            <span class="px-2 py-0.5 rounded-full dark:bg-black/40 bg-white/70 text-[11px]" id="reaction-count">{{ $reactCount }}</span>
        </button>
        <button type="button" id="share-link-btn" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl dark:bg-white/5 bg-black/5 border dark:border-white/15 border-black/15 dark:text-zinc-300 text-zinc-700 hover:border-emerald-500/40 font-mono text-xs font-semibold transition-all cursor-pointer">
            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
            <span id="share-link-label">SHARE</span>
        </button>
    </div>
</div>

<script>
(function () {
    const shareBtn = document.getElementById('share-link-btn');
    const shareLabel = document.getElementById('share-link-label');
    if (shareBtn) {
        shareBtn.addEventListener('click', async () => {
            const url = window.location.href;
            if (navigator.share) {
                try {
                    await navigator.share({ title: document.title, url });
                    return;
                } catch (e) {}
            }
            try {
                await navigator.clipboard.writeText(url);
                if (shareLabel) {
                    shareLabel.textContent = 'LINK COPIED!';
                    setTimeout(() => { shareLabel.textContent = 'SHARE'; }, 1800);
                }
            } catch (e) {}
        });
    }

    const btn = document.getElementById('reaction-btn');
    if (!btn) return;
    const type = btn.dataset.type;
    const slug = btn.dataset.slug;
    const storageKey = `reacted_${type}_${slug}`;
    const countEl = document.getElementById('reaction-count');
    const labelEl = document.getElementById('reaction-label');

    if (localStorage.getItem(storageKey)) {
        btn.classList.add('opacity-80');
        if (labelEl) labelEl.textContent = 'THANK YOU!';
    }

    btn.addEventListener('click', () => {
        if (localStorage.getItem(storageKey)) return;
        btn.disabled = true;
        fetch('/react', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            body: JSON.stringify({ type, slug })
        }).then(r => r.json()).then(res => {
            if (res.success && countEl) {
                countEl.textContent = res.count;
                localStorage.setItem(storageKey, '1');
                if (labelEl) labelEl.textContent = 'THANK YOU!';
            }
        }).finally(() => {
            btn.disabled = false;
        });
    });
})();
</script>
