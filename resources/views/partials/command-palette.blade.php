<!-- Command Palette Modal (Ctrl+K / Cmd+K) -->
<div id="cmd-palette-overlay" class="fixed inset-0 z-[90] hidden items-start justify-center pt-[12vh] px-4 bg-black/70 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="cmd-palette-input">
    <div class="w-full max-w-xl dark:bg-[#121212] bg-white border dark:border-white/15 border-black/15 rounded-2xl shadow-2xl overflow-hidden">
        <div class="flex items-center gap-3 px-4 py-3.5 border-b dark:border-white/10 border-black/10">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-emerald-500 shrink-0"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input id="cmd-palette-input" type="text" autocomplete="off" placeholder="Type a command, page, or project..." class="w-full bg-transparent text-sm dark:text-white text-black placeholder-zinc-500 focus:outline-none font-mono">
            <kbd class="hidden sm:inline-block px-2 py-0.5 text-[10px] font-mono rounded dark:bg-white/10 bg-black/5 dark:text-zinc-400 text-zinc-500 border dark:border-white/10 border-black/10">ESC</kbd>
        </div>
        <div id="cmd-palette-list" class="max-h-[55vh] overflow-y-auto p-2 space-y-1"></div>
        <div class="px-4 py-2.5 border-t dark:border-white/10 border-black/10 flex items-center justify-between text-[10px] font-mono text-zinc-500">
            <span>↑↓ Navigate · ↵ Open · Esc Close</span>
            <span id="cmd-footer-hint">Ctrl+K / Alt+K / /</span>
        </div>
    </div>
</div>

@php
    $cmdItems = [
        ['group' => 'NAV', 'label' => 'Home / About', 'hint' => 'Section · Top', 'section' => 'about'],
        ['group' => 'NAV', 'label' => 'Technical Skills', 'hint' => 'Section · Skills', 'section' => 'skills'],
        ['group' => 'NAV', 'label' => 'Experience & Education', 'hint' => 'Section · Experience', 'section' => 'experience'],
        ['group' => 'NAV', 'label' => 'Featured Portfolio', 'hint' => 'Section · Portfolio', 'section' => 'portfolio'],
        ['group' => 'NAV', 'label' => 'Services & Scope Estimator', 'hint' => 'Section · Services', 'section' => 'services'],
        ['group' => 'NAV', 'label' => 'Client Testimonials', 'hint' => 'Section · Reviews', 'section' => 'testimonials'],
        ['group' => 'NAV', 'label' => 'Start a Collaboration / Contact', 'hint' => 'Section · Contact', 'section' => 'contact'],
        ['group' => 'PAGE', 'label' => 'Engineering Notes & Blog', 'hint' => '/notes', 'url' => route('notes.index')],
        ['group' => 'PAGE', 'label' => 'Certificates & Awards Vault', 'hint' => '/certificates', 'url' => route('certificates.index')],
        ['group' => 'PAGE', 'label' => 'Developer Journey Timeline', 'hint' => '/journey', 'url' => route('journey')],
        ['group' => 'PAGE', 'label' => 'Digital Business Card & QR', 'hint' => '/card', 'url' => route('card.show')],
        ['group' => 'PAGE', 'label' => 'Dynamic Web Resume (Print PDF)', 'hint' => '/resume', 'url' => route('resume.show')],
        ['group' => 'PAGE', 'label' => 'Now & Changelog', 'hint' => '/now', 'url' => route('now.show')],
        ['group' => 'PAGE', 'label' => 'Schedule a Quick Call', 'hint' => '/book', 'url' => route('book.show')],
        ['group' => 'PAGE', 'label' => 'AI Role & Project Matchmaker', 'hint' => '/match', 'url' => route('match.show')],
        ['group' => 'PAGE', 'label' => 'Client Project Progress Tracker', 'hint' => '/track', 'url' => route('track.show')],
        ['group' => 'PAGE', 'label' => 'Developer Guestbook Wall', 'hint' => '/guestbook', 'url' => route('guestbook.index')],
        ['group' => 'PAGE', 'label' => 'Live System Health & Status', 'hint' => '/status', 'url' => route('status.show')],
        ['group' => 'PAGE', 'label' => 'Notes RSS Feed', 'hint' => '/feed.xml', 'url' => route('notes.feed')],
        ['group' => 'PAGE', 'label' => 'View / Download CV (PDF)', 'hint' => '/cv', 'url' => route('cv.view')],
        ['group' => 'PAGE', 'label' => 'CMS Control Panel', 'hint' => '/dashboard', 'url' => '/dashboard'],
        ['group' => 'ACTION', 'label' => 'Toggle Dark / Light Theme', 'hint' => 'Theme', 'action' => 'theme'],
        ['group' => 'ACTION', 'label' => 'Switch Language (EN / ID)', 'hint' => 'Language', 'action' => 'lang'],
        ['group' => 'ACTION', 'label' => 'Copy Contact Email', 'hint' => $data['contact_email'] ?? 'muhammad.irfnak@gmail.com', 'action' => 'copy_email'],
    ];
    foreach (($data['projects'] ?? []) as $proj) {
        if (!empty($proj['id'])) {
            $cmdItems[] = [
                'group' => 'PROJECT',
                'label' => $proj['title_en'] ?? 'Case Study',
                'hint' => $proj['category'] ?? 'Project',
                'url' => route('projects.show', $proj['id']),
            ];
        }
    }
    foreach (($data['notes'] ?? []) as $n) {
        $slug = $n['slug'] ?? \Illuminate\Support\Str::slug($n['title_en'] ?? '');
        if (!empty($slug)) {
            $cmdItems[] = [
                'group' => 'NOTE',
                'label' => $n['title_en'] ?? 'Note',
                'hint' => $n['tag'] ?? 'Article',
                'url' => route('notes.show', $slug),
            ];
        }
    }
@endphp

<script>
(function () {
    const items = @json($cmdItems);
    const contactEmail = @json($data['contact_email'] ?? 'muhammad.irfnak@gmail.com');
    let activeIdx = 0;
    let filtered = items;

    function getEls() {
        return {
            overlay: document.getElementById('cmd-palette-overlay'),
            input: document.getElementById('cmd-palette-input'),
            list: document.getElementById('cmd-palette-list')
        };
    }

    function render() {
        const { list } = getEls();
        if (!list) return;
        if (!filtered.length) {
            list.innerHTML = '<div class="px-4 py-8 text-center text-xs font-mono text-zinc-500">No matching commands found.</div>';
            return;
        }
        list.innerHTML = filtered.map((item, idx) => {
            const isActive = idx === activeIdx;
            return `<button type="button" data-cmd-idx="${idx}" class="w-full text-left px-3.5 py-2.5 rounded-xl flex items-center justify-between gap-3 transition-colors cursor-pointer ${isActive ? 'dark:bg-emerald-500/20 bg-emerald-500/15 dark:text-emerald-300 text-emerald-700' : 'dark:text-zinc-200 text-zinc-800 dark:hover:bg-white/5 hover:bg-black/5'}">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="font-mono text-[9px] px-1.5 py-0.5 rounded dark:bg-white/10 bg-black/5 text-zinc-500 shrink-0">${item.group}</span>
                    <span class="text-sm font-medium truncate">${item.label}</span>
                </div>
                <span class="font-mono text-[10px] text-zinc-500 truncate max-w-[140px] shrink-0">${item.hint || ''}</span>
            </button>`;
        }).join('');

        list.querySelectorAll('[data-cmd-idx]').forEach(btn => {
            btn.addEventListener('click', () => executeItem(filtered[Number(btn.dataset.cmdIdx)]));
        });
    }

    function navigateToHomeSection(sectionId) {
        if (!sectionId) return;
        const isHome = window.location.pathname === '/' || window.location.pathname === '';
        if (isHome) {
            if (sectionId === 'about') {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                const targetEl = document.getElementById(sectionId);
                if (targetEl) {
                    const headerWrap = document.getElementById('site-navbar-wrap');
                    const navOffset = (headerWrap ? headerWrap.offsetHeight : 88) + 18;
                    const top = Math.max(0, targetEl.getBoundingClientRect().top + window.scrollY - navOffset);
                    window.scrollTo({ top, behavior: 'smooth' });
                }
            }
            if (window.location.hash) {
                history.replaceState(null, '', window.location.pathname + window.location.search);
            }
        } else {
            sessionStorage.setItem('scrollToSection', sectionId);
            window.location.href = '/';
        }
    }
    window.navigateToHomeSection = navigateToHomeSection;

    function executeItem(item) {
        if (!item) return;
        closePalette();
        if (item.action === 'theme' && typeof toggleTheme === 'function') {
            toggleTheme();
        } else if (item.action === 'lang' && typeof toggleLang === 'function') {
            toggleLang();
        } else if (item.action === 'copy_email') {
            navigator.clipboard?.writeText(contactEmail);
        } else if (item.section) {
            navigateToHomeSection(item.section);
        } else if (item.url) {
            window.location.href = item.url;
        }
    }

    window.openCommandPalette = function () {
        const { overlay, input } = getEls();
        if (!overlay) return;
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
        filtered = items;
        activeIdx = 0;
        if (input) {
            input.value = '';
            setTimeout(() => input.focus(), 20);
        }
        render();
    };

    function closePalette() {
        const { overlay } = getEls();
        if (!overlay) return;
        overlay.classList.add('hidden');
        overlay.classList.remove('flex');
    }

    window.addEventListener('keydown', (e) => {
        const tag = (e.target?.tagName || '').toLowerCase();
        const isTyping = tag === 'input' || tag === 'textarea' || tag === 'select' || e.target?.isContentEditable;
        const isPaletteShortcut = ((e.ctrlKey || e.metaKey || e.altKey) && e.key.toLowerCase() === 'k')
            || (!isTyping && !e.ctrlKey && !e.metaKey && !e.altKey && e.key === '/');

        if (isPaletteShortcut) {
            e.preventDefault();
            e.stopPropagation();
            const { overlay } = getEls();
            if (overlay && overlay.classList.contains('hidden')) {
                window.openCommandPalette();
            } else {
                closePalette();
            }
            return;
        }

        const { overlay } = getEls();
        if (!overlay || overlay.classList.contains('hidden')) return;

        if (e.key === 'Escape') {
            closePalette();
        } else if (e.key === 'ArrowDown') {
            e.preventDefault();
            activeIdx = Math.min(activeIdx + 1, Math.max(0, filtered.length - 1));
            render();
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            activeIdx = Math.max(activeIdx - 1, 0);
            render();
        } else if (e.key === 'Enter') {
            e.preventDefault();
            executeItem(filtered[activeIdx]);
        }
    }, true);

    document.addEventListener('DOMContentLoaded', () => {
        const { overlay, input } = getEls();
        if (overlay) {
            overlay.addEventListener('click', (e) => {
                if (e.target === overlay) closePalette();
            });
        }
        const isMac = /Mac|iPhone|iPad|iPod/i.test(navigator.platform || navigator.userAgent || '');
        document.querySelectorAll('.cmd-shortcut-label').forEach(el => {
            el.textContent = isMac ? '⌘K' : 'Ctrl+K';
        });
        const footerHint = document.getElementById('cmd-footer-hint');
        if (footerHint) {
            footerHint.textContent = isMac ? '⌘K / /' : 'Ctrl+K · Alt+K · /';
        }
        if (input) {
            input.addEventListener('input', () => {
                const q = input.value.trim().toLowerCase();
                filtered = q
                    ? items.filter(i => i.label.toLowerCase().includes(q) || i.group.toLowerCase().includes(q) || (i.hint || '').toLowerCase().includes(q))
                    : items;
                activeIdx = 0;
                render();
            });
        }
    });

    // Intercept any /#section links globally so URL bar stays clean without #hash
    document.addEventListener('click', (e) => {
        const anchor = e.target.closest('a[href^="/#"]');
        if (!anchor) return;
        const href = anchor.getAttribute('href') || '';
        const sec = href.replace('/#', '').trim();
        if (!sec) return;
        e.preventDefault();
        navigateToHomeSection(sec);
    });
})();
</script>
