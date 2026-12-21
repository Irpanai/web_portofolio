<!-- Footer -->
<footer class="mt-16 mb-0 dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-2xl p-6 sm:p-8 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)] transition-colors duration-300">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-8 border-b dark:border-white/10 border-zinc-200/80">
        <!-- Brand & Availability -->
        <div class="md:col-span-5 flex flex-col justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5 mb-3">
                    <span class="w-2.5 h-2.5 dark:bg-white bg-black shrink-0"></span>
                    <span class="text-sm sm:text-base font-bold dark:text-white text-black tracking-wider uppercase">
                        {{ $data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR' }}
                    </span>
                </div>
                <p class="dark:text-zinc-400 text-zinc-600 text-xs sm:text-sm leading-relaxed max-w-sm">
                    {{ $data['hero_role'] ?? 'Full-Stack Web Developer & Software Engineer' }}
                </p>
            </div>
            <div>
                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full dark:bg-[#1a1a1a] bg-zinc-100 border dark:border-[#2a2a2a] border-zinc-200 font-mono text-[10px] tracking-widest uppercase dark:text-zinc-200 text-zinc-800">
                    <span class="w-1.5 h-1.5 rounded-full {{ ($data['hero_availability_status'] ?? '1') == '1' ? 'bg-emerald-500 animate-pulse' : 'bg-red-500' }}"></span>
                    {{ ($data['hero_availability_status'] ?? '1') == '1' ? 'AVAILABLE FOR HIRE' : 'STANDBY MODE' }}
                </span>
            </div>
        </div>

        <!-- Quick Navigation -->
        <div class="md:col-span-4 flex flex-col gap-3">
            <div class="font-mono text-[10px] text-zinc-500 tracking-widest uppercase">
                <span class="lang-en">NAVIGATION</span><span class="lang-id">NAVIGASI</span>
            </div>
            <div class="grid grid-cols-2 gap-y-2.5 gap-x-4 text-xs sm:text-sm font-medium">
                <a href="/#about" class="dark:text-zinc-400 text-zinc-600 hover:text-black dark:hover:text-white transition-colors">
                    <span class="lang-en">About</span><span class="lang-id">Tentang</span>
                </a>
                <a href="/#skills" class="dark:text-zinc-400 text-zinc-600 hover:text-black dark:hover:text-white transition-colors">
                    <span class="lang-en">Skills</span><span class="lang-id">Keahlian</span>
                </a>
                <a href="/#portfolio" class="dark:text-zinc-400 text-zinc-600 hover:text-black dark:hover:text-white transition-colors">
                    <span class="lang-en">Portfolio</span><span class="lang-id">Portofolio</span>
                </a>
                <a href="{{ route('journey') }}" class="dark:text-zinc-400 text-zinc-600 hover:text-black dark:hover:text-white transition-colors">
                    <span class="lang-en">Journey</span><span class="lang-id">Perjalanan</span>
                </a>
                <a href="{{ route('notes.index') }}" class="dark:text-zinc-400 text-zinc-600 hover:text-black dark:hover:text-white transition-colors">
                    <span class="lang-en">Notes</span><span class="lang-id">Catatan</span>
                </a>
                <a href="{{ route('certificates.index') }}" class="dark:text-zinc-400 text-zinc-600 hover:text-black dark:hover:text-white transition-colors">
                    <span class="lang-en">Certificates</span><span class="lang-id">Sertifikat</span>
                </a>
                <a href="{{ route('card.show') }}" class="dark:text-zinc-400 text-zinc-600 hover:text-black dark:hover:text-white transition-colors">
                    <span class="lang-en">Digital Card</span><span class="lang-id">Kartu Digital</span>
                </a>
                <a href="{{ route('resume.show') }}" class="dark:text-zinc-400 text-zinc-600 hover:text-black dark:hover:text-white transition-colors">
                    <span class="lang-en">Web Resume</span><span class="lang-id">Resume Web</span>
                </a>
                <a href="{{ route('now.show') }}" class="dark:text-zinc-400 text-zinc-600 hover:text-black dark:hover:text-white transition-colors">
                    <span class="lang-en">Now</span><span class="lang-id">Sekarang</span>
                </a>
                <a href="{{ route('book.show') }}" class="dark:text-zinc-400 text-zinc-600 hover:text-black dark:hover:text-white transition-colors">
                    <span class="lang-en">Book a Call</span><span class="lang-id">Jadwal Call</span>
                </a>
                <a href="{{ route('match.show') }}" class="dark:text-zinc-400 text-zinc-600 hover:text-black dark:hover:text-white transition-colors">
                    <span class="lang-en">AI Matchmaker</span><span class="lang-id">AI Matchmaker</span>
                </a>
                <a href="{{ route('track.show') }}" class="dark:text-zinc-400 text-zinc-600 hover:text-black dark:hover:text-white transition-colors">
                    <span class="lang-en">Client Tracker</span><span class="lang-id">Lacak Proyek</span>
                </a>
                <a href="{{ route('guestbook.index') }}" class="dark:text-zinc-400 text-zinc-600 hover:text-black dark:hover:text-white transition-colors">
                    <span>Guestbook</span>
                </a>
                <a href="{{ route('status.show') }}" class="dark:text-zinc-400 text-zinc-600 hover:text-black dark:hover:text-white transition-colors">
                    <span>System Status</span>
                </a>
                <a href="{{ route('notes.feed') }}" class="dark:text-zinc-400 text-zinc-600 hover:text-black dark:hover:text-white transition-colors">
                    <span>RSS Feed</span>
                </a>
                <a href="{{ route('cv.view') }}" target="_blank" rel="noopener noreferrer" class="dark:text-emerald-400 text-emerald-600 hover:underline transition-colors">
                    <span class="lang-en">Resume (PDF) &nearr;</span><span class="lang-id">CV (PDF) &nearr;</span>
                </a>
                <a href="/#contact" class="dark:text-zinc-400 text-zinc-600 hover:text-black dark:hover:text-white transition-colors">
                    <span class="lang-en">Contact</span><span class="lang-id">Kontak</span>
                </a>
            </div>
        </div>

        <!-- Location & Direct Email -->
        <div class="md:col-span-3 flex flex-col justify-between gap-4">
            <div class="flex flex-col gap-2">
                <div class="font-mono text-[10px] text-zinc-500 tracking-widest uppercase">BASE // COORDINATES</div>
                <div class="text-xs sm:text-sm font-semibold dark:text-zinc-200 text-zinc-800">Banjarmasin, Indonesia</div>
                <div class="font-mono text-[10px] dark:text-zinc-500 text-zinc-500 tracking-wider">3.3194&deg; S, 114.5908&deg; E</div>
            </div>
            <a href="mailto:{{ $data['contact_email'] ?? 'muhammad.irfnak@gmail.com' }}" class="font-mono text-[11px] dark:text-zinc-300 text-zinc-700 hover:text-emerald-500 dark:hover:text-emerald-400 transition-colors truncate">
                {{ $data['contact_email'] ?? 'muhammad.irfnak@gmail.com' }} &rarr;
            </a>
        </div>
    </div>

    <!-- Bottom Bar -->
    <div class="pt-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 font-mono text-[10px] dark:text-zinc-400 text-zinc-600 tracking-widest uppercase">
        <div>&copy; {{ date('Y') }} {{ rtrim($data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR', '.') }}. ALL RIGHTS RESERVED.</div>
        <div class="flex items-center gap-4">
            <a href="{{ route('status.show') }}" class="inline-flex items-center gap-1.5 text-emerald-400 hover:underline">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                ALL SYSTEMS OPERATIONAL
            </a>
            <span>MIA // SYSTEM V2.5</span>
        </div>
    </div>
</footer>
