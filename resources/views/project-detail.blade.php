<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $project['title_en'] }} — Case Study | MIA Portfolio</title>
    @include('partials.seo-meta', [
        'data' => $data,
        'seoTitle' => ($project['title_en'] ?? 'Case Study') . ' — ' . ($data['hero_name'] ?? 'Muhammad Irfan Akbar'),
        'seoDescription' => $project['description_en'] ?? '',
        'seoImage' => route('og.image', ['type' => 'project', 'slug' => $project['id'] ?? '1']),
        'seoType' => 'article',
    ])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        .bg-grid-dark { background-image: linear-gradient(to right, #1f1f1f 1px, transparent 1px), linear-gradient(to bottom, #1f1f1f 1px, transparent 1px); background-size: 40px 40px; }
        .bg-grid-light { background-image: linear-gradient(to right, #e5e5e5 1px, transparent 1px), linear-gradient(to bottom, #e5e5e5 1px, transparent 1px); background-size: 40px 40px; }
        .lang-id { display: none; }
        html[lang="id"] .lang-en { display: none; }
        html[lang="id"] .lang-id { display: inline; }
    </style>
    <script>
        if (localStorage.theme === 'light') {
            document.documentElement.classList.remove('dark');
        } else {
            document.documentElement.classList.add('dark');
        }
        if (localStorage.lang === 'id') {
            document.documentElement.setAttribute('lang', 'id');
        }
    </script>
</head>
<body class="min-h-screen relative overflow-x-hidden dark:bg-[#080808] bg-zinc-50 dark:text-white text-zinc-900 transition-colors duration-300">
    <div class="fixed inset-0 dark:bg-grid-dark bg-grid-light z-0 pointer-events-none"></div>
    <div class="fixed inset-0 z-0 pointer-events-none dark:bg-[#080808]/80 bg-zinc-50/75"></div>
    @include('partials.ambient-light')
    @include('partials.navbar', ['activePage' => 'project', 'data' => $data])
    @include('partials.command-palette', ['data' => $data])

    <div class="relative z-10 w-full max-w-[1800px] px-5 md:px-8 xl:px-12 mx-auto pt-4 pb-8">
        <div class="h-20 lg:h-24"></div>

        <!-- Breadcrumb & Back -->
        @php
            $rawGallery = (string) ($project['gallery_images'] ?? '');
            $extraGallery = array_values(array_filter(array_map('trim', preg_split("/\r\n|\n|\r/", $rawGallery) ?: [])));
            $allSlides = array_values(array_filter(array_merge([! empty($project['image']) ? $project['image'] : null], $extraGallery)));
            $videoUrl = trim((string) ($project['demo_video_url'] ?? ''));
            $youtubeId = null;
            if ($videoUrl !== '' && preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([A-Za-z0-9_-]{11})~', $videoUrl, $ytMatch)) {
                $youtubeId = $ytMatch[1];
            }
            $isDirectVideo = $videoUrl !== '' && preg_match('~\.(mp4|webm)(\?.*)?$~i', $videoUrl);
        @endphp
        <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
            <a href="/" onclick="event.preventDefault(); sessionStorage.setItem('scrollToSection', 'portfolio'); window.location.href='/';" class="inline-flex items-center gap-2 font-mono text-xs uppercase tracking-widest dark:bg-white/[0.04] bg-black/[0.04] border dark:border-white/10 border-black/10 px-4 py-2 rounded-full dark:text-zinc-300 text-zinc-700 hover:border-emerald-500/40 dark:hover:text-emerald-400 hover:text-emerald-600 transition-all">
                <span>&larr;</span>
                <span class="lang-en">Back to Portfolio</span>
                <span class="lang-id">Kembali ke Portofolio</span>
            </a>
            <div class="font-mono text-[10px] dark:text-emerald-400 text-emerald-600 tracking-widest uppercase">
                PORTFOLIO // CASE_STUDY_{{ sprintf('%02d', $project['id']) }}
            </div>
        </div>

        <!-- Hero Card -->
        <div class="interactive-card dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-2xl overflow-hidden shadow-[inset_0_1px_0_rgba(255,255,255,0.06)] mb-10">
            @if (!empty($project['image']))
                <div onclick="openProjectLightbox(0)" class="w-full h-64 sm:h-80 md:h-[460px] relative overflow-hidden border-b dark:border-white/10 border-black/10 cursor-zoom-in group">
                    <img src="{{ $project['image'] }}" alt="{{ $project['title_en'] }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.02]">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/15 to-transparent"></div>
                    <div class="absolute top-4 right-4 font-mono text-[10px] uppercase tracking-widest px-3 py-1 rounded-full bg-black/60 border border-white/15 text-zinc-200 backdrop-blur-md opacity-90 group-hover:border-emerald-400/50 group-hover:text-emerald-300 transition-all">
                        <span class="lang-en">&#128269; Click to Zoom</span>
                        <span class="lang-id">&#128269; Klik untuk Perbesar</span>
                    </div>
                    <div class="absolute bottom-5 left-6 right-6 flex flex-wrap items-center justify-between gap-3">
                        <span class="font-mono text-[10px] uppercase tracking-widest px-3 py-1.5 rounded-full bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 backdrop-blur-md">
                            {{ $project['category'] ?? 'PROJECT' }}
                        </span>
                        <span class="font-mono text-xs text-zinc-200 bg-black/50 backdrop-blur-md px-3 py-1 rounded-full border border-white/15">
                            {{ $project['year'] ?? '2025' }}
                        </span>
                    </div>
                </div>
            @endif

            <div class="p-6 md:p-10">
                <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-8">
                    <div class="flex-1">
                        <h1 class="text-3xl md:text-5xl font-bold dark:text-white text-black tracking-tight mb-4">
                            <span class="lang-en">{{ $project['title_en'] }}</span>
                            <span class="lang-id">{{ $project['title_id'] ?? $project['title_en'] }}</span>
                        </h1>
                        <p class="dark:text-zinc-300 text-zinc-700 text-base md:text-lg leading-relaxed mb-6">
                            <span class="lang-en">{{ $project['description_en'] }}</span>
                            <span class="lang-id">{{ $project['description_id'] ?? $project['description_en'] }}</span>
                        </p>
                        @php
                            $tags = array_filter(array_map('trim', explode(',', $project['tags'] ?? '')));
                        @endphp
                        @if (count($tags))
                            <div class="flex flex-wrap gap-2">
                                @foreach ($tags as $tag)
                                    <span class="font-mono text-[11px] px-3 py-1.5 rounded-lg dark:bg-white/[0.04] bg-black/[0.04] border dark:border-white/10 border-black/10 dark:text-emerald-300 text-emerald-700">
                                        {{ $tag }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="lg:w-80 shrink-0 flex flex-col gap-4 dark:bg-white/[0.02] bg-black/[0.02] border dark:border-white/10 border-black/10 rounded-xl p-5">
                        <div>
                            <div class="font-mono text-[10px] text-zinc-500 uppercase tracking-widest mb-1">ROLE</div>
                            <div class="text-sm font-semibold dark:text-white text-black">
                                <span class="lang-en">End-to-End Architecture &amp; Engineering</span>
                                <span class="lang-id">Arsitektur &amp; Pengembangan End-to-End</span>
                            </div>
                        </div>
                        <div>
                            <div class="font-mono text-[10px] text-zinc-500 uppercase tracking-widest mb-1">TIMELINE</div>
                            <div class="text-sm font-semibold dark:text-white text-black">{{ $project['year'] ?? '2025' }}</div>
                        </div>
                        @if (!empty($project['link']) && $project['link'] !== '#')
                            <a href="{{ $project['link'] }}" target="_blank" rel="noopener noreferrer" class="mt-2 backdrop-blur-md dark:bg-emerald-500/20 bg-emerald-500/15 border border-emerald-500/40 dark:text-emerald-300 text-emerald-700 font-bold text-sm px-5 py-3 rounded-xl flex items-center justify-between hover:bg-emerald-500/30 transition-all">
                                <span class="lang-en">Visit Live / Repo</span>
                                <span class="lang-id">Kunjungi Situs / Repo</span>
                                <span>&nearr;</span>
                            </a>
                        @endif
                        <a href="/" onclick="event.preventDefault(); sessionStorage.setItem('scrollToSection', 'contact'); window.location.href='/';" class="dark:bg-white/[0.04] bg-black/[0.04] border dark:border-white/10 border-black/10 dark:text-zinc-200 text-zinc-800 font-semibold text-sm px-5 py-3 rounded-xl flex items-center justify-between hover:border-emerald-500/40 transition-all">
                            <span class="lang-en">Discuss Similar Project</span>
                            <span class="lang-id">Diskusikan Proyek Serupa</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Case Study Breakdown Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-14">
            <div class="interactive-card dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-xl p-6">
                <div class="font-mono text-[10px] dark:text-emerald-400 text-emerald-600 uppercase tracking-widest mb-2">01 // CHALLENGE</div>
                <h2 class="text-lg font-bold dark:text-white text-black mb-2">
                    <span class="lang-en">Problem &amp; Objectives</span>
                    <span class="lang-id">Tantangan &amp; Tujuan</span>
                </h2>
                <p class="text-sm dark:text-zinc-400 text-zinc-600 leading-relaxed">
                    <span class="lang-en">Designed to solve real operational bottlenecks with clean user workflows, reliable data integrity, and responsive cross-device execution.</span>
                    <span class="lang-id">Dirancang untuk menyelesaikan kendala operasional nyata melalui alur kerja yang intuitif, integritas data yang andal, dan performa responsif di berbagai perangkat.</span>
                </p>
            </div>
            <div class="interactive-card dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-xl p-6">
                <div class="font-mono text-[10px] dark:text-emerald-400 text-emerald-600 uppercase tracking-widest mb-2">02 // ARCHITECTURE</div>
                <h2 class="text-lg font-bold dark:text-white text-black mb-2">
                    <span class="lang-en">Stack &amp; Engineering</span>
                    <span class="lang-id">Teknologi &amp; Arsitektur</span>
                </h2>
                <p class="text-sm dark:text-zinc-400 text-zinc-600 leading-relaxed">
                    <span class="lang-en">Built using {{ count($tags) ? implode(', ', $tags) : 'modern full-stack architecture' }} with modular code structure, API security, and optimized queries.</span>
                    <span class="lang-id">Dibangun menggunakan {{ count($tags) ? implode(', ', $tags) : 'arsitektur full-stack modern' }} dengan struktur kode modular, keamanan API, dan query yang teroptimasi.</span>
                </p>
            </div>
            <div class="interactive-card dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-xl p-6">
                <div class="font-mono text-[10px] dark:text-emerald-400 text-emerald-600 uppercase tracking-widest mb-2">03 // OUTCOME</div>
                <h2 class="text-lg font-bold dark:text-white text-black mb-2">
                    <span class="lang-en">Deliverable &amp; Impact</span>
                    <span class="lang-id">Hasil &amp; Dampak</span>
                </h2>
                <p class="text-sm dark:text-zinc-400 text-zinc-600 leading-relaxed">
                    <span class="lang-en">Delivered a production-ready digital solution with streamlined usability, maintainable codebase, and measurable workflow efficiency.</span>
                    <span class="lang-id">Menghasilkan solusi digital siap produksi dengan pengalaman pengguna yang mulus, kode yang mudah dirawat, dan efisiensi kerja yang terukur.</span>
                </p>
            </div>
        </div>

        @if ($videoUrl !== '')
            <div class="mb-14">
                <div class="flex items-center justify-between gap-4 mb-4">
                    <div>
                        <div class="font-mono text-[10px] dark:text-emerald-400 text-emerald-600 uppercase tracking-widest mb-1">04 // VIDEO WALKTHROUGH</div>
                        <h2 class="text-2xl font-bold dark:text-white text-black tracking-tight uppercase">
                            <span class="lang-en">Interactive Demo &amp; Walkthrough</span>
                            <span class="lang-id">Demo Video &amp; Penjelasan Sistem</span>
                        </h2>
                    </div>
                </div>

                <div class="interactive-card dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-2xl p-3 md:p-4 overflow-hidden">
                    @if ($youtubeId)
                        <div class="w-full aspect-video rounded-xl overflow-hidden bg-black border dark:border-white/10 border-black/10">
                            <iframe
                                src="https://www.youtube-nocookie.com/embed/{{ $youtubeId }}"
                                title="{{ $project['title_en'] }} Video Demo"
                                class="w-full h-full"
                                loading="lazy"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen></iframe>
                        </div>
                    @elseif ($isDirectVideo)
                        <video controls preload="metadata" class="w-full aspect-video rounded-xl bg-black border dark:border-white/10 border-black/10">
                            <source src="{{ $videoUrl }}">
                        </video>
                    @else
                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 p-4">
                            <div>
                                <div class="font-mono text-xs dark:text-emerald-400 text-emerald-600 uppercase tracking-wider mb-1">EXTERNAL VIDEO STREAM</div>
                                <p class="text-sm dark:text-zinc-300 text-zinc-700">
                                    <span class="lang-en">Watch the full recorded walkthrough and live feature demonstration.</span>
                                    <span class="lang-id">Tonton rekaman demo lengkap dan alur penggunaan fitur secara langsung.</span>
                                </p>
                            </div>
                            <a href="{{ $videoUrl }}" target="_blank" rel="noopener noreferrer" class="shrink-0 font-mono text-xs uppercase tracking-widest px-5 py-3 rounded-xl bg-emerald-500/20 border border-emerald-500/40 dark:text-emerald-300 text-emerald-700 font-bold hover:bg-emerald-500/30 transition-all">
                                <span class="lang-en">Watch Video Demo &nearr;</span>
                                <span class="lang-id">Tonton Demo Video &nearr;</span>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        @if (count($extraGallery) > 0)
            <div class="mb-14">
                <div class="flex flex-wrap items-end justify-between gap-4 mb-5">
                    <div>
                        <div class="font-mono text-[10px] dark:text-emerald-400 text-emerald-600 uppercase tracking-widest mb-1">VISUAL GALLERY // SCREENSHOTS</div>
                        <h2 class="text-2xl font-bold dark:text-white text-black tracking-tight uppercase">
                            <span class="lang-en">Interface &amp; System Captures</span>
                            <span class="lang-id">Tangkapan Layar &amp; Antarmuka</span>
                        </h2>
                    </div>
                    <span class="font-mono text-[11px] dark:text-zinc-400 text-zinc-600">
                        {{ count($extraGallery) }} {{ count($extraGallery) === 1 ? 'SCREENSHOT' : 'SCREENSHOTS' }} · CLICK TO ZOOM
                    </span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($extraGallery as $gIdx => $imgUrl)
                        @php $slideIndex = !empty($project['image']) ? ($gIdx + 1) : $gIdx; @endphp
                        <button type="button" onclick="openProjectLightbox({{ $slideIndex }})" class="interactive-card group text-left dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-xl overflow-hidden cursor-zoom-in focus:outline-none focus:border-emerald-500/60 transition-all">
                            <div class="w-full h-52 sm:h-56 relative overflow-hidden bg-zinc-900">
                                <img src="{{ $imgUrl }}" alt="{{ $project['title_en'] }} Screenshot {{ $gIdx + 1 }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end justify-between p-4">
                                    <span class="font-mono text-[10px] uppercase tracking-widest text-emerald-300 bg-black/70 border border-emerald-500/40 px-2.5 py-1 rounded-full">
                                        CAPTURE_{{ sprintf('%02d', $gIdx + 1) }}
                                    </span>
                                    <span class="font-mono text-xs text-white bg-black/70 border border-white/20 px-2.5 py-1 rounded-full">ZOOM +</span>
                                </div>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>
        @endif

        @include('partials.reaction-bar', ['reactType' => 'project', 'reactSlug' => (string) ($project['id'] ?? '1'), 'reactionCount' => $reactionCount ?? 0])
        @include('partials.share-print-bar', ['shareUrl' => url()->current(), 'shareTitle' => $project['title_en'] ?? 'Case Study'])

        <!-- Other Projects -->
        @if (count($relatedProjects))
            <div>
                <div class="font-mono text-[10px] text-zinc-500 uppercase tracking-widest mb-2">EXPLORE MORE</div>
                <h3 class="text-2xl font-bold dark:text-white text-black tracking-tight uppercase mb-6">
                    <span class="lang-en">Other Case Studies</span>
                    <span class="lang-id">Studi Kasus Lainnya</span>
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($relatedProjects as $rel)
                        <a href="{{ route('projects.show', $rel['id']) }}" class="interactive-card dark:bg-[#121212]/90 bg-white/90 border dark:border-white/15 border-black/10 rounded-xl p-5 flex flex-col justify-between group">
                            <div>
                                <div class="font-mono text-[10px] dark:text-emerald-400 text-emerald-600 uppercase tracking-widest mb-2">{{ $rel['category'] ?? 'PROJECT' }}</div>
                                <h4 class="text-lg font-bold dark:text-white text-black group-hover:text-emerald-400 transition-colors mb-2">
                                    <span class="lang-en">{{ $rel['title_en'] }}</span>
                                    <span class="lang-id">{{ $rel['title_id'] ?? $rel['title_en'] }}</span>
                                </h4>
                                <p class="text-xs dark:text-zinc-400 text-zinc-600 line-clamp-2">
                                    <span class="lang-en">{{ $rel['description_en'] }}</span>
                                    <span class="lang-id">{{ $rel['description_id'] ?? $rel['description_en'] }}</span>
                                </p>
                            </div>
                            <div class="mt-4 pt-3 border-t dark:border-white/10 border-black/10 font-mono text-[10px] dark:text-zinc-400 text-zinc-500 flex justify-between items-center">
                                <span>{{ $rel['year'] ?? '2025' }}</span>
                                <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        @include('partials.footer', ['data' => $data])
    </div>

    <!-- Mobile Sidebar -->
    <div id="mobile-sidebar" class="fixed inset-0 z-50 flex justify-end transition-transform duration-300 translate-x-full lg:hidden" style="visibility: hidden;">
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" onclick="toggleMobileMenu()"></div>
        <div class="relative w-72 max-w-[85vw] dark:bg-[#121212] bg-white h-full border-l dark:border-[#222] border-zinc-200 p-6 flex flex-col z-10 shadow-2xl">
            <div class="flex justify-between items-center mb-8 border-b dark:border-[#222] border-zinc-100 pb-4">
                <span class="font-bold dark:text-white text-black tracking-widest text-sm uppercase">NAVIGATION</span>
                <button onclick="toggleMobileMenu()" class="dark:text-zinc-400 text-zinc-500 hover:text-black dark:hover:text-white p-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <div class="flex flex-col gap-4 text-base font-medium">
                <a href="/#about" class="dark:text-zinc-300 text-zinc-700 border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">About</span><span class="lang-id">Tentang</span></a>
                <a href="/#skills" class="dark:text-zinc-300 text-zinc-700 border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Skills</span><span class="lang-id">Keahlian</span></a>
                <a href="/#experience" class="dark:text-zinc-300 text-zinc-700 border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Experience</span><span class="lang-id">Pengalaman</span></a>
                <a href="/#portfolio" class="dark:text-white text-black font-semibold border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Portfolio</span><span class="lang-id">Portofolio</span></a>
                <a href="/#contact" class="dark:text-zinc-300 text-zinc-700 border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Contact</span><span class="lang-id">Kontak</span></a>
                <a href="{{ route('journey') }}" class="dark:text-zinc-300 text-zinc-700 border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Journey</span><span class="lang-id">Perjalanan</span></a>
                <a href="{{ route('notes.index') }}" class="dark:text-zinc-300 text-zinc-700 border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Notes</span><span class="lang-id">Catatan</span></a>
                <a href="{{ route('book.show') }}" class="dark:text-emerald-400 text-emerald-600 font-semibold border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Schedule</span><span class="lang-id">Jadwal</span></a>
                <a href="{{ route('certificates.index') }}" class="dark:text-zinc-300 text-zinc-700 border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Certificates</span><span class="lang-id">Sertifikat</span></a>
                <a href="{{ route('card.show') }}" class="dark:text-zinc-300 text-zinc-700 border-b dark:border-[#222] border-zinc-100 pb-3"><span class="lang-en">Digital Card</span><span class="lang-id">Kartu Digital</span></a>
                <a href="{{ route('cv.view') }}" target="_blank" class="dark:text-emerald-400 text-emerald-600 font-semibold pb-3"><span class="lang-en">View CV (PDF) &nearr;</span><span class="lang-id">Lihat CV (PDF) &nearr;</span></a>
            </div>
            <div class="mt-auto flex flex-col gap-4">
                <div class="dark:bg-[#1a1a1a] bg-zinc-100 border dark:border-[#333] border-zinc-200 rounded-full p-1 flex justify-between text-xs font-mono cursor-pointer" onclick="toggleLang()">
                    <span id="lang-en-sidebar-btn" class="dark:bg-white bg-black dark:text-black text-white px-6 py-2.5 rounded-full font-bold w-1/2 text-center">EN</span>
                    <span id="lang-id-sidebar-btn" class="dark:text-zinc-400 text-zinc-500 px-6 py-2.5 rounded-full w-1/2 text-center">ID</span>
                </div>
                <a href="/dashboard" class="dark:bg-white bg-black dark:text-black text-white px-4 py-3 rounded-full text-center font-bold text-xs uppercase tracking-widest">CMS PANEL</a>
            </div>
        </div>
    </div>

    <!-- Full-Screen Lightbox Zoom Modal -->
    @if (count($allSlides) > 0)
        <div id="project-lightbox" class="fixed inset-0 z-[90] hidden items-center justify-center bg-black/90 backdrop-blur-md p-4 md:p-8" onclick="if(event.target === this) closeProjectLightbox()">
            <button type="button" onclick="closeProjectLightbox()" aria-label="Close Lightbox" class="absolute top-4 right-4 md:top-6 md:right-6 w-11 h-11 rounded-full bg-white/10 hover:bg-emerald-500/30 border border-white/20 text-white flex items-center justify-center font-mono text-lg transition-all z-10">
                &times;
            </button>

            @if (count($allSlides) > 1)
                <button type="button" onclick="stepProjectLightbox(-1)" aria-label="Previous Image" class="absolute left-3 md:left-6 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white/10 hover:bg-emerald-500/30 border border-white/20 text-white flex items-center justify-center font-mono text-lg transition-all z-10">
                    &larr;
                </button>
                <button type="button" onclick="stepProjectLightbox(1)" aria-label="Next Image" class="absolute right-3 md:right-6 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white/10 hover:bg-emerald-500/30 border border-white/20 text-white flex items-center justify-center font-mono text-lg transition-all z-10">
                    &rarr;
                </button>
            @endif

            <div class="max-w-6xl w-full flex flex-col items-center gap-3">
                <img id="project-lightbox-img" src="{{ $allSlides[0] }}" alt="{{ $project['title_en'] }}" class="max-h-[82vh] max-w-full w-auto object-contain rounded-xl border border-white/15 shadow-2xl">
                <div class="flex items-center gap-3 font-mono text-xs text-zinc-300 bg-white/[0.06] border border-white/10 px-4 py-1.5 rounded-full">
                    <span id="project-lightbox-counter" class="text-emerald-400 font-bold">1 / {{ count($allSlides) }}</span>
                    <span class="text-zinc-500">|</span>
                    <span class="truncate max-w-[240px] sm:max-w-md">{{ $project['title_en'] }}</span>
                </div>
            </div>
        </div>
    @endif

    <script>
        const projectLightboxSlides = @json($allSlides);
        let activeLightboxIndex = 0;

        function openProjectLightbox(index) {
            if (!projectLightboxSlides.length) return;
            const modal = document.getElementById('project-lightbox');
            if (!modal) return;
            activeLightboxIndex = ((index % projectLightboxSlides.length) + projectLightboxSlides.length) % projectLightboxSlides.length;
            syncProjectLightbox();
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeProjectLightbox() {
            const modal = document.getElementById('project-lightbox');
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }

        function stepProjectLightbox(delta) {
            if (!projectLightboxSlides.length) return;
            activeLightboxIndex = ((activeLightboxIndex + delta) % projectLightboxSlides.length + projectLightboxSlides.length) % projectLightboxSlides.length;
            syncProjectLightbox();
        }

        function syncProjectLightbox() {
            const img = document.getElementById('project-lightbox-img');
            const counter = document.getElementById('project-lightbox-counter');
            if (img) img.src = projectLightboxSlides[activeLightboxIndex];
            if (counter) counter.textContent = (activeLightboxIndex + 1) + ' / ' + projectLightboxSlides.length;
        }

        document.addEventListener('keydown', (e) => {
            const modal = document.getElementById('project-lightbox');
            if (!modal || modal.classList.contains('hidden')) return;
            if (e.key === 'Escape') closeProjectLightbox();
            if (e.key === 'ArrowRight') stepProjectLightbox(1);
            if (e.key === 'ArrowLeft') stepProjectLightbox(-1);
        });

        function toggleMobileMenu() {
            const sidebar = document.getElementById('mobile-sidebar');
            if (sidebar.classList.contains('translate-x-full')) {
                sidebar.style.visibility = 'visible';
                sidebar.classList.remove('translate-x-full');
            } else {
                sidebar.classList.add('translate-x-full');
                setTimeout(() => { sidebar.style.visibility = 'hidden'; }, 300);
            }
        }

        function toggleTheme() {
            const html = document.documentElement;
            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                localStorage.theme = 'light';
            } else {
                html.classList.add('dark');
                localStorage.theme = 'dark';
            }
        }

        function applyLanguageUI(lang) {
            const enBtn = document.getElementById('lang-en-btn');
            const idBtn = document.getElementById('lang-id-btn');
            const enSide = document.getElementById('lang-en-sidebar-btn');
            const idSide = document.getElementById('lang-id-sidebar-btn');
            const active = ['dark:bg-white', 'bg-black', 'dark:text-black', 'text-white', 'font-bold'];
            const inactive = ['dark:text-zinc-400', 'text-zinc-500'];
            if (lang === 'id') {
                document.documentElement.setAttribute('lang', 'id');
                [enBtn, enSide].forEach(b => { if (b) { b.classList.remove(...active); b.classList.add(...inactive); } });
                [idBtn, idSide].forEach(b => { if (b) { b.classList.remove(...inactive); b.classList.add(...active); } });
            } else {
                document.documentElement.setAttribute('lang', 'en');
                [idBtn, idSide].forEach(b => { if (b) { b.classList.remove(...active); b.classList.add(...inactive); } });
                [enBtn, enSide].forEach(b => { if (b) { b.classList.remove(...inactive); b.classList.add(...active); } });
            }
        }

        function toggleLang() {
            const next = document.documentElement.getAttribute('lang') === 'id' ? 'en' : 'id';
            localStorage.lang = next;
            applyLanguageUI(next);
        }

        applyLanguageUI(localStorage.lang === 'id' ? 'id' : 'en');
    </script>

    @include('partials.floating-widgets', ['data' => $data])
</body>
</html>
