<style>
    .interactive-card {
        position: relative;
        transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.35s ease, box-shadow 0.35s ease;
    }
    .interactive-card::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: inherit;
        background: radial-gradient(380px circle at var(--card-mx, 50%) var(--card-my, 50%), rgba(16, 185, 129, 0.13), transparent 65%);
        opacity: 0;
        transition: opacity 0.35s ease;
        pointer-events: none;
        z-index: 1;
    }
    .interactive-card > * {
        position: relative;
        z-index: 2;
    }
    @media (hover: hover) {
        .interactive-card:hover {
            transform: translateY(-4px);
            border-color: rgba(16, 185, 129, 0.38) !important;
            box-shadow: 0 14px 32px -10px rgba(0, 0, 0, 0.45), 0 0 0 1px rgba(16, 185, 129, 0.12);
        }
        .interactive-card:hover::before {
            opacity: 1;
        }
    }
</style>

<!-- Static Subtle Background Ambient Glows (Lightweight, no heavy blur) -->
<div aria-hidden="true" class="fixed inset-0 z-0 pointer-events-none" style="background-image: radial-gradient(circle at 12% 10%, rgba(16, 185, 129, 0.065), transparent 40%), radial-gradient(circle at 88% 46%, rgba(255, 255, 255, 0.028), transparent 42%), radial-gradient(circle at 28% 88%, rgba(16, 185, 129, 0.055), transparent 40%);"></div>

<!-- Top Scroll Light Bar -->
<div id="scroll-light-bar" class="fixed top-0 left-0 h-[2px] z-50 pointer-events-none bg-gradient-to-r from-emerald-500/40 via-emerald-400 to-emerald-300 shadow-[0_0_10px_rgba(16,185,129,0.7)]" style="width: 0%;"></div>

<!-- Lightweight Mouse & Scroll Following Ambient Light -->
<div id="ambient-spotlight" aria-hidden="true" class="fixed inset-0 z-0 pointer-events-none" style="--mx: 50vw; --my: 30vh; --sx: 50vw; --sy: 25vh; background-image: radial-gradient(540px circle at var(--mx) var(--my), rgba(16, 185, 129, 0.12), transparent 68%), radial-gradient(620px circle at var(--sx) var(--sy), rgba(16, 185, 129, 0.075), transparent 70%);"></div>

<script>
    (function () {
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        const spotlight = document.getElementById('ambient-spotlight');
        const lightBar = document.getElementById('scroll-light-bar');
        if (!spotlight) return;

        let targetX = window.innerWidth * 0.5;
        let targetY = window.innerHeight * 0.3;
        let currentX = targetX;
        let currentY = targetY;

        let targetSy = window.innerHeight * 0.25;
        let currentSy = targetSy;
        let targetSx = window.innerWidth * 0.5;
        let currentSx = targetSx;

        let rafId = null;
        let hasPointerMoved = false;

        function animate() {
            currentX += (targetX - currentX) * 0.12;
            currentY += (targetY - currentY) * 0.12;
            currentSx += (targetSx - currentSx) * 0.1;
            currentSy += (targetSy - currentSy) * 0.1;

            spotlight.style.setProperty('--mx', `${currentX.toFixed(1)}px`);
            spotlight.style.setProperty('--my', `${currentY.toFixed(1)}px`);
            spotlight.style.setProperty('--sx', `${currentSx.toFixed(1)}px`);
            spotlight.style.setProperty('--sy', `${currentSy.toFixed(1)}px`);

            const settled =
                Math.abs(targetX - currentX) < 0.4 &&
                Math.abs(targetY - currentY) < 0.4 &&
                Math.abs(targetSx - currentSx) < 0.4 &&
                Math.abs(targetSy - currentSy) < 0.4;

            if (!settled) {
                rafId = requestAnimationFrame(animate);
            } else {
                rafId = null;
            }
        }

        function schedule() {
            if (!rafId) {
                rafId = requestAnimationFrame(animate);
            }
        }

        window.addEventListener('pointermove', (e) => {
            if (e.pointerType === 'mouse' || e.pointerType === 'pen') {
                hasPointerMoved = true;
                targetX = e.clientX;
                targetY = e.clientY;
                schedule();

                const card = e.target.closest('.interactive-card');
                if (card) {
                    const rect = card.getBoundingClientRect();
                    card.style.setProperty('--card-mx', `${(e.clientX - rect.left).toFixed(1)}px`);
                    card.style.setProperty('--card-my', `${(e.clientY - rect.top).toFixed(1)}px`);
                }
            }
        }, { passive: true });

        function updateScrollLight() {
            const scrollY = window.scrollY || document.documentElement.scrollTop;
            const maxScroll = Math.max(document.documentElement.scrollHeight - window.innerHeight, 1);
            const ratio = Math.min(1, Math.max(0, scrollY / maxScroll));

            if (lightBar) {
                lightBar.style.width = `${(ratio * 100).toFixed(2)}%`;
            }

            targetSy = window.innerHeight * (0.15 + ratio * 0.72);
            targetSx = window.innerWidth * (0.5 + Math.sin(ratio * Math.PI * 2) * 0.25);

            if (!hasPointerMoved) {
                targetX = targetSx;
                targetY = targetSy;
            }

            schedule();
        }

        window.addEventListener('scroll', updateScrollLight, { passive: true });
        window.addEventListener('resize', updateScrollLight, { passive: true });
        updateScrollLight();
    })();
</script>
