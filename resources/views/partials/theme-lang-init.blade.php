<script>
    function applyLanguage(lang) {
        const html = document.documentElement;
        const enBtn = document.getElementById('lang-en-btn');
        const idBtn = document.getElementById('lang-id-btn');
        const enSidebarBtn = document.getElementById('lang-en-sidebar-btn');
        const idSidebarBtn = document.getElementById('lang-id-sidebar-btn');

        const activeClass = "dark:bg-white bg-black dark:text-black text-white px-3 py-1.5 rounded-full font-bold transition-colors";
        const inactiveClass = "dark:text-zinc-400 text-zinc-500 px-3 py-1.5 rounded-full transition-colors";
        const activeSide = "dark:bg-white bg-black dark:text-black text-white px-6 py-2.5 rounded-full font-bold transition-colors w-1/2 text-center";
        const inactiveSide = "dark:text-zinc-400 text-zinc-500 px-6 py-2.5 rounded-full transition-colors w-1/2 text-center";

        html.setAttribute('lang', lang);
        localStorage.setItem('lang', lang);

        if (enBtn && idBtn) {
            enBtn.className = lang === 'en' ? activeClass : inactiveClass;
            idBtn.className = lang === 'id' ? activeClass : inactiveClass;
        }
        if (enSidebarBtn && idSidebarBtn) {
            enSidebarBtn.className = lang === 'en' ? activeSide : inactiveSide;
            idSidebarBtn.className = lang === 'id' ? activeSide : inactiveSide;
        }
    }

    function toggleLang() {
        const current = document.documentElement.getAttribute('lang') || 'en';
        applyLanguage(current === 'id' ? 'en' : 'id');
    }

    function applyTheme(theme) {
        const html = document.documentElement;
        const themeBtn = document.getElementById('theme-btn');
        if (theme === 'light') {
            html.classList.remove('dark');
            if (themeBtn) themeBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>';
        } else {
            html.classList.add('dark');
            if (themeBtn) themeBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.2 4.2l1.4 1.4M18.4 18.4l1.4 1.4M1 12h2M21 12h2M4.2 19.8l1.4-1.4M18.4 5.6l1.4-1.4"/></svg>';
        }
        localStorage.setItem('theme', theme);
    }

    function toggleTheme() {
        applyTheme(document.documentElement.classList.contains('dark') ? 'light' : 'dark');
    }

    document.addEventListener('DOMContentLoaded', function () {
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'light' || savedTheme === 'dark') {
            applyTheme(savedTheme);
        }
        const savedLang = localStorage.getItem('lang');
        if (savedLang === 'id' || savedLang === 'en') {
            applyLanguage(savedLang);
        }
    });
</script>
