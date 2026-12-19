@php
    $seoTitle = $seoTitle ?? (($data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR, S.TR.KOM.') . ' — ' . ($data['hero_subtitle_en'] ?? 'Full-Stack Web Developer & Software Engineer'));
    $seoDescription = $seoDescription ?? ($data['hero_desc_en'] ?? 'Smart City Information Systems graduate specializing in Laravel, React, Flutter, Python, and IoT systems.');
    $seoUrl = $seoUrl ?? url()->current();
    $seoImage = $seoImage ?? asset('portfolio/fix.jpg');
    if (str_starts_with($seoImage, 'data:')) {
        $seoImage = asset('portfolio/fix.jpg');
    }
    $githubUrl = $data['contact_github'] ?? 'https://github.com/Irpanai';
    $emailAddr = $data['contact_email'] ?? 'muhammad.irfnak@gmail.com';
@endphp

<meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($seoDescription), 160) }}">
<meta name="author" content="{{ $data['hero_name'] ?? 'Muhammad Irfan Akbar, S.Tr.Kom.' }}">
<meta name="theme-color" content="#080808">
<link rel="canonical" href="{{ $seoUrl }}">
<link rel="alternate" type="application/rss+xml" title="Engineering Notes RSS" href="{{ route('notes.feed') }}">
<link rel="manifest" href="/manifest.webmanifest">
<link rel="apple-touch-icon" href="/portfolio/bot-mascot.png">

<!-- Open Graph / Facebook / WhatsApp -->
<meta property="og:type" content="{{ $seoType ?? 'website' }}">
<meta property="og:url" content="{{ $seoUrl }}">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($seoDescription), 160) }}">
<meta property="og:image" content="{{ $seoImage }}">
<meta property="og:locale" content="id_ID">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($seoDescription), 160) }}">
<meta name="twitter:image" content="{{ $seoImage }}">

@php
    $schemaData = [
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => $data['hero_name'] ?? 'Muhammad Irfan Akbar, S.Tr.Kom.',
        'jobTitle' => $data['hero_subtitle_en'] ?? 'Full-Stack Web Developer & Software Engineer',
        'url' => url('/'),
        'email' => 'mailto:' . $emailAddr,
        'sameAs' => array_values(array_filter([$githubUrl])),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
