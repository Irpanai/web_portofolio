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
    <button type="button" id="reaction-btn" data-type="{{ $reactType }}" data-slug="{{ $reactSlug }}" class="inline-flex items-center justify-center gap-2.5 px-5 py-2.5 rounded-xl dark:bg-emerald-500/15 bg-emerald-500/10 border border-emerald-500/40 dark:text-emerald-300 text-emerald-700 hover:bg-emerald-500/25 font-mono text-xs font-bold transition-all cursor-pointer">
        <span>⚡</span>
        <span id="reaction-label">HELPFUL</span>
        <span class="px-2 py-0.5 rounded-full dark:bg-black/40 bg-white/70 text-[11px]" id="reaction-count">{{ $reactCount }}</span>
    </button>
</div>

<script>
(function () {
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
