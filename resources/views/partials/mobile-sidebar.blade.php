<!-- Mobile Sidebar Overlay (Shared across subpages) -->
@php $prefix = ($activePage ?? '') === 'home' ? '' : '/'; @endphp
<div id="mobile-sidebar" class="fixed inset-0 z-[60] transform translate-x-full transition-transform duration-300 lg:hidden" style="visibility: hidden;">
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="toggleMobileMenu()"></div>
    <div class="absolute top-0 right-0 w-72 h-full dark:bg-[#0a0a0a] bg-white border-l dark:border-[#222] border-zinc-200 shadow-2xl flex flex-col p-6 overflow-y-auto">
        <div class="flex justify-between items-center mb-8">
            <div class="font-bold tracking-widest uppercase text-sm dark:text-white text-black">MENU</div>
            <button type="button" onclick="toggleMobileMenu()" aria-label="Close menu" class="dark:bg-[#1a1a1a] bg-zinc-100 border dark:border-[#333] border-zinc-200 dark:text-white text-black w-8 h-8 rounded-full flex items-center justify-center transition-colors cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <div class="flex flex-col gap-3.5 text-sm font-medium">
            <a href="{{ $prefix }}#about" onclick="toggleMobileMenu()" class="dark:text-zinc-300 text-zinc-700 hover:text-black dark:hover:text-white transition-colors border-b dark:border-[#222] border-zinc-100 pb-2.5"><span class="lang-en">About</span><span class="lang-id">Tentang</span></a>
            <a href="{{ $prefix }}#skills" onclick="toggleMobileMenu()" class="dark:text-zinc-300 text-zinc-700 hover:text-black dark:hover:text-white transition-colors border-b dark:border-[#222] border-zinc-100 pb-2.5"><span class="lang-en">Skills</span><span class="lang-id">Keahlian</span></a>
            <a href="{{ $prefix }}#experience" onclick="toggleMobileMenu()" class="dark:text-zinc-300 text-zinc-700 hover:text-black dark:hover:text-white transition-colors border-b dark:border-[#222] border-zinc-100 pb-2.5"><span class="lang-en">Experience</span><span class="lang-id">Pengalaman</span></a>
            <a href="{{ $prefix }}#portfolio" onclick="toggleMobileMenu()" class="dark:text-zinc-300 text-zinc-700 hover:text-black dark:hover:text-white transition-colors border-b dark:border-[#222] border-zinc-100 pb-2.5"><span class="lang-en">Portfolio</span><span class="lang-id">Portofolio</span></a>
            <a href="{{ $prefix }}#contact" onclick="toggleMobileMenu()" class="dark:text-zinc-300 text-zinc-700 hover:text-black dark:hover:text-white transition-colors border-b dark:border-[#222] border-zinc-100 pb-2.5"><span class="lang-en">Contact</span><span class="lang-id">Kontak</span></a>
            <a href="{{ route('journey') }}" class="dark:text-zinc-300 text-zinc-700 hover:text-black dark:hover:text-white transition-colors border-b dark:border-[#222] border-zinc-100 pb-2.5"><span class="lang-en">Journey</span><span class="lang-id">Perjalanan</span></a>
            <a href="{{ route('notes.index') }}" class="dark:text-zinc-300 text-zinc-700 hover:text-black dark:hover:text-white transition-colors border-b dark:border-[#222] border-zinc-100 pb-2.5"><span class="lang-en">Notes</span><span class="lang-id">Catatan</span></a>
            <a href="{{ route('book.show') }}" class="dark:text-emerald-400 text-emerald-600 font-semibold transition-colors border-b dark:border-[#222] border-zinc-100 pb-2.5"><span class="lang-en">Schedule a Call</span><span class="lang-id">Jadwalkan Call</span></a>
            <a href="{{ route('certificates.index') }}" class="dark:text-zinc-300 text-zinc-700 hover:text-black dark:hover:text-white transition-colors border-b dark:border-[#222] border-zinc-100 pb-2.5"><span class="lang-en">Certificates</span><span class="lang-id">Sertifikat</span></a>
            <a href="{{ route('card.show') }}" class="dark:text-zinc-300 text-zinc-700 hover:text-black dark:hover:text-white transition-colors border-b dark:border-[#222] border-zinc-100 pb-2.5"><span class="lang-en">Digital Card</span><span class="lang-id">Kartu Digital</span></a>
            <a href="{{ route('cv.view') }}" target="_blank" rel="noopener noreferrer" class="dark:text-emerald-400 text-emerald-600 font-semibold transition-colors pb-2"><span class="lang-en">View CV (PDF) &nearr;</span><span class="lang-id">Lihat CV (PDF) &nearr;</span></a>
        </div>
        <div class="mt-auto pt-6 flex flex-col gap-3">
            <div class="dark:bg-[#1a1a1a] bg-zinc-100 border dark:border-[#333] border-zinc-200 rounded-full p-1 flex justify-between text-xs font-mono cursor-pointer" onclick="toggleLang()">
                <span class="px-5 py-2 rounded-full font-bold w-1/2 text-center dark:bg-white bg-black dark:text-black text-white">EN / ID</span>
                <span class="px-5 py-2 rounded-full w-1/2 text-center dark:text-zinc-400 text-zinc-500">SWITCH</span>
            </div>
            <a href="/dashboard" class="dark:bg-white bg-black dark:text-black text-white px-4 py-3 rounded-full text-center font-bold text-xs uppercase tracking-widest">CMS PANEL</a>
        </div>
    </div>
</div>
<script>
    if (typeof window.toggleMobileMenu !== 'function') {
        window.toggleMobileMenu = function () {
            const sidebar = document.getElementById('mobile-sidebar');
            if (!sidebar) return;
            const isHidden = sidebar.classList.contains('translate-x-full');
            if (isHidden) {
                sidebar.style.visibility = 'visible';
                sidebar.classList.remove('translate-x-full');
            } else {
                sidebar.classList.add('translate-x-full');
                setTimeout(() => { sidebar.style.visibility = 'hidden'; }, 300);
            }
        };
    }
</script>
