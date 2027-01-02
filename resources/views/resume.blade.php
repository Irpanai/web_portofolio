<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV / Resume | MIA Portfolio</title>
    @include('partials.seo-meta', ['pageTitle' => 'CV & Resume | ' . ($data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR'), 'pageDescription' => 'Curriculum Vitae ATS-Friendly Modern — Muhammad Irfan Akbar, S.Tr.Kom.'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Instrument Sans', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        .lang-en { display: none; }
        html[data-cv-lang="en"] .lang-id { display: none; }
        html[data-cv-lang="en"] .lang-en { display: inline; }
        @page { size: A4; margin: 12mm 14mm; }
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; color: #111111 !important; padding: 0 !important; }
            .resume-sheet { box-shadow: none !important; border: none !important; padding: 0 !important; max-width: 100% !important; border-radius: 0 !important; }
        }
    </style>
</head>
<body class="bg-zinc-100 text-zinc-900 min-h-screen py-8 px-4 sm:px-6">
    <!-- Top Print Action Bar -->
    <div class="no-print max-w-4xl mx-auto mb-6 flex flex-wrap items-center justify-between gap-3 bg-white border border-zinc-200 rounded-2xl px-5 py-3 shadow-sm">
        <a href="/" class="font-mono text-xs text-zinc-600 hover:text-black">&larr; <span class="lang-id">Kembali ke Portofolio</span><span class="lang-en">Back to Portfolio</span></a>
        <div class="flex flex-wrap items-center gap-2.5">
            <div class="inline-flex border border-zinc-200 rounded-xl p-0.5 font-mono text-[11px]">
                <button type="button" onclick="setCvLang('id')" id="cv-btn-id" class="px-2.5 py-1 rounded-lg bg-zinc-900 text-white font-bold cursor-pointer">ID</button>
                <button type="button" onclick="setCvLang('en')" id="cv-btn-en" class="px-2.5 py-1 rounded-lg text-zinc-600 cursor-pointer">EN</button>
            </div>
            <a href="{{ route('cv.view') }}" target="_blank" rel="noopener noreferrer" class="font-mono text-xs px-3.5 py-2 rounded-xl border border-zinc-200 text-zinc-700 hover:bg-zinc-50">PDF Resmi &nearr;</a>
            <a href="{{ route('cv.download') }}" class="font-mono text-xs px-3.5 py-2 rounded-xl border border-zinc-200 text-zinc-700 hover:bg-zinc-50">Unduh PDF &darr;</a>
            <button type="button" onclick="window.print()" class="font-mono text-xs font-bold px-4 py-2 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 cursor-pointer"><span class="lang-id">Cetak / Simpan PDF</span><span class="lang-en">Print / Save PDF</span></button>
        </div>
    </div>

    <!-- ATS-Friendly Modern Resume Sheet -->
    <main class="resume-sheet max-w-4xl mx-auto bg-white border border-zinc-200 rounded-2xl p-6 sm:p-10 md:p-12 shadow-sm">
        <header class="border-b-2 border-zinc-900 pb-5 mb-5 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight uppercase text-black">{{ $data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR, S.TR.KOM.' }}</h1>
                <p class="text-sm sm:text-base font-semibold text-emerald-700 mt-1">{{ $data['hero_role'] ?? 'Full-Stack Web Developer & Software Engineer' }}</p>
            </div>
            <div class="font-mono text-[11px] text-zinc-600 space-y-0.5 sm:text-right">
                <div>{{ $data['contact_email'] ?? 'muhammad.irfnak@gmail.com' }}</div>
                <div>{{ $data['contact_location'] ?? 'Banjarmasin, Kalimantan Selatan, Indonesia' }}</div>
                <div>github.com/Irpanai &middot; irpanai.vercel.app</div>
            </div>
        </header>

        <!-- Ringkasan Profesional -->
        <section class="mb-5">
            <h2 class="font-mono text-[11px] font-bold tracking-widest uppercase text-zinc-800 border-b border-zinc-200 pb-1 mb-2">
                <span class="lang-id">RINGKASAN PROFESIONAL</span>
                <span class="lang-en">PROFESSIONAL SUMMARY</span>
            </h2>
            <p class="text-[13px] text-zinc-700 leading-relaxed">
                <span class="lang-id">{{ $data['hero_bio_id'] ?? '' }} Berpengalaman membangun platform web Laravel &amp; React, aplikasi mobile Flutter, utilitas desktop super ringan berbasis Rust + Tauri v2, hingga sistem IoT ESP32 dengan 3 sertifikasi kompetensi nasional BNSP dan predikat Cum Laude (IPK 3.90).</span>
                <span class="lang-en">{{ $data['hero_bio_en'] ?? '' }}</span>
            </p>
        </section>

        <!-- Pendidikan -->
        <section class="mb-5">
            <h2 class="font-mono text-[11px] font-bold tracking-widest uppercase text-zinc-800 border-b border-zinc-200 pb-1 mb-2.5">
                <span class="lang-id">PENDIDIKAN</span>
                <span class="lang-en">EDUCATION</span>
            </h2>
            <div class="space-y-2.5">
                <div class="flex flex-wrap justify-between items-baseline gap-2">
                    <div>
                        <span class="text-sm font-bold text-black">Politeknik Negeri Banjarmasin</span>
                        <span class="text-xs text-zinc-700"> — D4 Sistem Informasi Kota Cerdas (IPK 3.90 / 4.00 · Cum Laude)</span>
                    </div>
                    <span class="font-mono text-[11px] text-zinc-500">2022 – 2026</span>
                </div>
                <div class="flex flex-wrap justify-between items-baseline gap-2">
                    <div>
                        <span class="text-sm font-bold text-black">SMKN 2 Banjarmasin</span>
                        <span class="text-xs text-zinc-700"> — Teknik Multimedia</span>
                    </div>
                    <span class="font-mono text-[11px] text-zinc-500">2019 – 2022</span>
                </div>
            </div>
        </section>

        <!-- Pengalaman Kerja & Organisasi -->
        @if(!empty($data['experiences']))
        <section class="mb-5">
            <h2 class="font-mono text-[11px] font-bold tracking-widest uppercase text-zinc-800 border-b border-zinc-200 pb-1 mb-2.5">
                <span class="lang-id">PENGALAMAN KERJA &amp; ORGANISASI</span>
                <span class="lang-en">EXPERIENCE &amp; LEADERSHIP</span>
            </h2>
            <div class="space-y-3.5">
                @foreach($data['experiences'] as $exp)
                <div>
                    <div class="flex flex-wrap justify-between items-baseline gap-2">
                        <h3 class="text-sm font-bold text-black">
                            <span class="lang-id">{{ $exp['role_id'] ?? ($exp['role_en'] ?? '') }}</span>
                            <span class="lang-en">{{ $exp['role_en'] ?? '' }}</span>
                        </h3>
                        <span class="font-mono text-[11px] text-zinc-500">{{ $exp['duration'] ?? ($exp['period'] ?? ($exp['year'] ?? '')) }}</span>
                    </div>
                    <div class="text-xs font-semibold text-emerald-700 mb-1">{{ $exp['company'] ?? ($exp['organization'] ?? '') }}</div>
                    <p class="text-xs text-zinc-700 leading-relaxed">
                        <span class="lang-id">{{ $exp['description_id'] ?? ($exp['description_en'] ?? '') }}</span>
                        <span class="lang-en">{{ $exp['description_en'] ?? '' }}</span>
                    </p>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Proyek Pilihan -->
        @if(!empty($data['projects']))
        <section class="mb-5">
            <h2 class="font-mono text-[11px] font-bold tracking-widest uppercase text-zinc-800 border-b border-zinc-200 pb-1 mb-2.5">
                <span class="lang-id">PROYEK UNGGULAN</span>
                <span class="lang-en">FEATURED PROJECTS</span>
            </h2>
            <div class="space-y-2.5">
                @foreach(array_slice($data['projects'], 0, 6) as $proj)
                <div class="border border-zinc-200 rounded-lg p-3">
                    <div class="flex flex-wrap justify-between items-baseline gap-2 mb-0.5">
                        <h3 class="text-[13px] font-bold text-black">
                            <span class="lang-id">{{ $proj['title_id'] ?? ($proj['title_en'] ?? '') }}</span>
                            <span class="lang-en">{{ $proj['title_en'] ?? '' }}</span>
                        </h3>
                        <span class="font-mono text-[10px] text-zinc-500">{{ $proj['year'] ?? '' }}</span>
                    </div>
                    <p class="text-[11.5px] text-zinc-700 leading-relaxed mb-1">
                        <span class="lang-id">{{ \Illuminate\Support\Str::limit($proj['description_id'] ?? ($proj['description_en'] ?? ''), 190) }}</span>
                        <span class="lang-en">{{ \Illuminate\Support\Str::limit($proj['description_en'] ?? '', 190) }}</span>
                    </p>
                    <div class="font-mono text-[10px] text-emerald-700 flex flex-wrap justify-between gap-2">
                        <span>{{ $proj['tags'] ?? '' }}</span>
                        @if(!empty($proj['link']) && str_starts_with($proj['link'], 'http'))
                        <span class="text-zinc-500">{{ $proj['link'] }}</span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Keahlian & Sertifikasi -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-2">
            <section>
                <h2 class="font-mono text-[11px] font-bold tracking-widest uppercase text-zinc-800 border-b border-zinc-200 pb-1 mb-2">
                    <span class="lang-id">KEAHLIAN TEKNIS</span>
                    <span class="lang-en">TECHNICAL SKILLS</span>
                </h2>
                <ul class="space-y-1.5 text-xs text-zinc-700">
                    @foreach($data['skills'] ?? [] as $sk)
                    <li><strong>{{ $sk['title_en'] ?? '' }}:</strong> {{ $sk['items_en'] ?? '' }}</li>
                    @endforeach
                    <li><strong>Desktop &amp; Audio:</strong> Rust, Tauri v2, Win32 API, Web Audio DSP, PWA</li>
                </ul>
            </section>
            <section>
                <h2 class="font-mono text-[11px] font-bold tracking-widest uppercase text-zinc-800 border-b border-zinc-200 pb-1 mb-2">
                    <span class="lang-id">SERTIFIKASI &amp; PENGHARGAAN</span>
                    <span class="lang-en">CERTIFICATIONS &amp; AWARDS</span>
                </h2>
                <ul class="space-y-1 text-xs text-zinc-700">
                    @foreach($data['credentials'] ?? [] as $cred)
                    <li>
                        &bull; <span class="lang-id">{{ $cred['title_id'] ?? ($cred['title_en'] ?? '') }}</span><span class="lang-en">{{ $cred['title_en'] ?? '' }}</span>
                        <span class="text-zinc-500">({{ $cred['year'] ?? '' }})</span>
                    </li>
                    @endforeach
                </ul>
            </section>
        </div>
    </main>

    <script>
        function setCvLang(lang) {
            document.documentElement.setAttribute('data-cv-lang', lang);
            const idBtn = document.getElementById('cv-btn-id');
            const enBtn = document.getElementById('cv-btn-en');
            if (lang === 'en') {
                enBtn.className = 'px-2.5 py-1 rounded-lg bg-zinc-900 text-white font-bold cursor-pointer';
                idBtn.className = 'px-2.5 py-1 rounded-lg text-zinc-600 cursor-pointer';
            } else {
                idBtn.className = 'px-2.5 py-1 rounded-lg bg-zinc-900 text-white font-bold cursor-pointer';
                enBtn.className = 'px-2.5 py-1 rounded-lg text-zinc-600 cursor-pointer';
            }
        }
    </script>
</body>
</html>
