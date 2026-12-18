<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Offline — Portfolio</title>
    <meta name="theme-color" content="#080808">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-[#080808] text-white flex items-center justify-center p-6 font-sans">
    <div class="max-w-md w-full bg-[#121212] border border-white/15 rounded-2xl p-8 text-center">
        <div class="font-mono text-[10px] text-emerald-400 tracking-widest uppercase mb-3">SYSTEM // OFFLINE MODE</div>
        <h1 class="text-2xl font-bold mb-3">Koneksi Terputus</h1>
        <p class="text-sm text-zinc-400 leading-relaxed mb-6">
            Anda sedang offline. Periksa koneksi internet Anda lalu muat ulang halaman untuk melihat konten terbaru.
        </p>
        <button onclick="window.location.reload()" class="bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 font-semibold text-sm px-6 py-3 rounded-xl hover:bg-emerald-500/30 transition-all cursor-pointer">
            Muat Ulang Halaman
        </button>
    </div>
</body>
</html>
