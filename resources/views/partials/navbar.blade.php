@php
    $page = $activePage ?? 'home';
    $isHome = $page === 'home';
    $isJourney = $page === 'journey';
    $isProject = $page === 'project';
    $isNotes = $page === 'notes';
    $isCertificates = $page === 'certificates';
    $isBook = $page === 'book';
    $isNow = $page === 'now';
    $prefix = $isHome ? '' : '/';
    $activeClass = 'dark:text-white text-black font-medium dark:bg-[#2a2a2a] bg-zinc-100 px-4 xl:px-5 py-2 rounded-full whitespace-nowrap';
    $inactiveClass = 'dark:text-zinc-400 text-zinc-500 hover:text-black dark:hover:text-white dark:hover:bg-[#1a1a1a] hover:bg-zinc-50 transition-colors px-4 xl:px-5 py-2 rounded-full whitespace-nowrap';
@endphp

<!-- Fixed Navbar (Plain at top, Glass Card when scrolled) -->
<header id="site-navbar-wrap" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 pointer-events-none">
    <div class="w-full max-w-[1800px] px-5 md:px-8 xl:px-12 mx-auto pt-4 md:pt-6">
        <nav id="site-navbar" class="pointer-events-auto flex flex-col lg:flex-row items-center justify-between gap-4 transition-all duration-300 rounded-2xl lg:rounded-full border border-transparent px-0 py-1">
            <!-- Left: Brand & Mobile Actions -->
            <div class="flex items-center justify-between w-full lg:w-auto">
                <a href="/" class="flex items-center gap-3 min-w-0">
                    <div class="w-3 h-3 dark:bg-white bg-black hidden sm:block shrink-0"></div>
                    <span class="font-bold dark:text-white text-black tracking-wider sm:tracking-widest text-[11px] sm:text-sm md:text-base lg:text-lg uppercase truncate">{{ $data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR' }}</span>
                    <span class="dark:text-zinc-600 text-zinc-400 font-mono text-[10px] tracking-widest ml-2 hidden xl:inline-block shrink-0">/ ARCH.01 // SYSTEM</span>
                </a>

                <div class="flex items-center gap-2 lg:hidden">
                    <button type="button" onclick="openCommandPalette()" aria-label="Open command palette" class="dark:bg-[#121212] bg-white border dark:border-[#222] border-zinc-200 dark:text-zinc-400 text-zinc-500 dark:hover:text-white hover:text-black px-2.5 h-8 rounded-full flex items-center justify-center font-mono text-[10px] transition-colors shadow-sm cursor-pointer">⌘K</button>
                    <button onclick="toggleTheme()" aria-label="Toggle theme" class="dark:bg-[#121212] bg-white border dark:border-[#222] border-zinc-200 dark:text-zinc-400 text-zinc-500 dark:hover:text-white hover:text-black w-8 h-8 rounded-full flex items-center justify-center transition-colors shadow-sm cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.2 4.2l1.4 1.4M18.4 18.4l1.4 1.4M1 12h2M21 12h2M4.2 19.8l1.4-1.4M18.4 5.6l1.4-1.4"/></svg>
                    </button>
                    <button onclick="toggleMobileMenu()" aria-label="Open navigation menu" class="dark:bg-[#121212] bg-white border dark:border-[#222] border-zinc-200 dark:text-zinc-400 text-zinc-500 dark:hover:text-white hover:text-black w-8 h-8 rounded-full flex items-center justify-center transition-colors shadow-sm cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
                    </button>
                </div>
            </div>

            <!-- Center: Navigation Links (Desktop) -->
            <div class="hidden lg:flex dark:bg-[#121212] bg-white border dark:border-[#222] border-zinc-200 rounded-full px-2 py-1.5 gap-1 text-sm shadow-sm" id="desktop-nav-links">
                <a href="{{ $prefix }}#about" data-nav-section="about" class="{{ $isHome ? $activeClass : $inactiveClass }}">
                    <span class="lang-en">About</span><span class="lang-id">Tentang</span>
                </a>
                <a href="{{ $prefix }}#skills" data-nav-section="skills" class="{{ $inactiveClass }}">
                    <span class="lang-en">Skills</span><span class="lang-id">Keahlian</span>
                </a>
                <a href="{{ $prefix }}#experience" data-nav-section="experience" class="{{ $inactiveClass }}">
                    <span class="lang-en">Experience</span><span class="lang-id">Pengalaman</span>
                </a>
                <a href="{{ $prefix }}#portfolio" data-nav-section="portfolio" class="{{ $isProject ? $activeClass : $inactiveClass }}">
                    <span class="lang-en">Portfolio</span><span class="lang-id">Portofolio</span>
                </a>
                <a href="{{ $prefix }}#services" data-nav-section="services" class="{{ $inactiveClass }}">
                    <span class="lang-en">Services</span><span class="lang-id">Layanan</span>
                </a>
                <a href="{{ $prefix }}#contact" data-nav-section="contact" class="{{ $inactiveClass }}">
                    <span class="lang-en">Contact</span><span class="lang-id">Kontak</span>
                </a>
                <a href="{{ route('journey') }}" class="{{ $isJourney ? $activeClass : $inactiveClass }}">
                    <span class="lang-en">Journey</span><span class="lang-id">Perjalanan</span>
                </a>
            </div>

            <!-- Right: Actions (Desktop) -->
            <div class="hidden lg:flex items-center gap-3">
                <button type="button" onclick="openCommandPalette()" aria-label="Open command palette" class="dark:bg-[#121212] bg-white border dark:border-[#222] border-zinc-200 dark:hover:bg-[#1a1a1a] hover:bg-zinc-50 dark:text-zinc-400 text-zinc-600 px-3 py-1.5 rounded-full text-[11px] font-mono flex items-center gap-1.5 transition-colors shadow-sm cursor-pointer">
                    <span>⌘K</span>
                </button>
                <div class="dark:bg-[#121212] bg-white border dark:border-[#222] border-zinc-200 rounded-full p-1 flex text-xs font-mono cursor-pointer shadow-sm" onclick="toggleLang()">
                    <span id="lang-en-btn" class="dark:bg-white bg-black dark:text-black text-white px-3 py-1.5 rounded-full font-bold transition-colors">EN</span>
                    <span id="lang-id-btn" class="dark:text-zinc-400 text-zinc-500 px-3 py-1.5 rounded-full transition-colors">ID</span>
                </div>

                <button onclick="toggleTheme()" id="theme-btn" aria-label="Toggle theme" class="dark:bg-[#121212] bg-white border dark:border-[#222] border-zinc-200 dark:text-zinc-400 text-zinc-500 dark:hover:text-white hover:text-black w-9 h-9 rounded-full flex items-center justify-center transition-colors shadow-sm cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.2 4.2l1.4 1.4M18.4 18.4l1.4 1.4M1 12h2M21 12h2M4.2 19.8l1.4-1.4M18.4 5.6l1.4-1.4"/></svg>
                </button>

                <a href="/dashboard" class="dark:bg-[#121212] bg-white border dark:border-[#222] border-zinc-200 dark:hover:bg-[#1a1a1a] hover:bg-zinc-50 dark:text-zinc-300 text-zinc-600 px-4 py-2 rounded-full text-xs font-mono flex items-center gap-2 transition-colors shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-zinc-400"></span> CMS
                </a>
            </div>
        </nav>
    </div>
</header>

<!-- Spacer for fixed navbar (rendered inside main container) -->

<script>
    (function () {
        const nav = document.getElementById('site-navbar');
        if (!nav) return;

        const scrolledClasses = [
            'dark:bg-[#0c0c0c]/90', 'bg-white/90', 'backdrop-blur-md',
            'dark:border-white/15', 'border-black/10', 'px-4', 'sm:px-5', 'py-2.5', 'shadow-xl'
        ];
        const topClasses = ['border-transparent', 'px-0', 'py-1'];

        function syncNavbar() {
            const isScrolled = (window.scrollY || document.documentElement.scrollTop) > 24;
            if (isScrolled) {
                nav.classList.remove(...topClasses);
                nav.classList.add(...scrolledClasses);
            } else {
                nav.classList.remove(...scrolledClasses);
                nav.classList.add(...topClasses);
            }
        }

        window.addEventListener('scroll', syncNavbar, { passive: true });
        syncNavbar();

        @if ($isHome)
        const activeClasses = @json(explode(' ', $activeClass));
        const inactiveClasses = @json(explode(' ', $inactiveClass));
        const navLinks = Array.from(document.querySelectorAll('#desktop-nav-links a[data-nav-section]'));
        const sectionIds = ['about', 'skills', 'experience', 'portfolio', 'services', 'contact'];
        let currentActiveSection = 'about';
        let clickLockUntil = 0;

        function setActiveNav(sectionKey) {
            if (!sectionKey) return;
            currentActiveSection = sectionKey;
            navLinks.forEach(link => {
                const isMatch = link.getAttribute('data-nav-section') === sectionKey;
                link.classList.remove(...activeClasses, ...inactiveClasses);
                link.classList.add(...(isMatch ? activeClasses : inactiveClasses));
            });
        }

        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                const target = link.getAttribute('data-nav-section');
                if (target) {
                    clickLockUntil = Date.now() + 850;
                    setActiveNav(target);
                }
            });
        });

        function syncActiveSection() {
            if (Date.now() < clickLockUntil) return;
            const scrollPos = (window.scrollY || document.documentElement.scrollTop) + 220;
            let matched = 'about';

            for (const id of sectionIds) {
                if (id === 'about') continue;
                const el = document.getElementById(id);
                if (!el) continue;
                const top = el.getBoundingClientRect().top + window.scrollY;
                if (scrollPos >= top) {
                    // On desktop, #services and #contact share the same row top; preserve explicit selection
                    if (id === 'contact' && matched === 'services') {
                        const servicesEl = document.getElementById('services');
                        const servicesTop = servicesEl ? servicesEl.getBoundingClientRect().top + window.scrollY : top;
                        if (Math.abs(top - servicesTop) < 30 && currentActiveSection === 'contact') {
                            matched = 'contact';
                        } else if (Math.abs(top - servicesTop) >= 30) {
                            matched = 'contact';
                        }
                    } else {
                        matched = id;
                    }
                }
            }

            if (matched !== currentActiveSection) {
                setActiveNav(matched);
            }
        }

        let scrollSpyTicking = false;
        window.addEventListener('scroll', () => {
            if (!scrollSpyTicking) {
                scrollSpyTicking = true;
                requestAnimationFrame(() => {
                    syncActiveSection();
                    scrollSpyTicking = false;
                });
            }
        }, { passive: true });

        window.addEventListener('hashchange', () => {
            const hash = window.location.hash.replace('#', '');
            if (sectionIds.includes(hash)) {
                clickLockUntil = Date.now() + 850;
                setActiveNav(hash);
            }
        });

        const initialHash = window.location.hash.replace('#', '');
        if (sectionIds.includes(initialHash)) {
            setActiveNav(initialHash);
        } else {
            syncActiveSection();
        }
        @endif
    })();
</script>
