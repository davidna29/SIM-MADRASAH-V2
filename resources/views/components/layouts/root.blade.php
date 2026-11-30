@props(['title' => null, 'description' => null, 'image' => null, 'canonical' => null, 'siteName' => null, 'robots' => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1'])

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="{{ $robots }}">
    <title>{{ $title ? $title.' · ' : '' }}{{ $siteName ?: config('app.name', 'SIM Madrasah') }}</title>
    @if ($description)
        <meta name="description" content="{{ $description }}">
        <meta property="og:description" content="{{ $description }}">
    @endif
    <meta property="og:title" content="{{ $title ?? $siteName ?? config('app.name', 'SIM Madrasah') }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName ?? config('app.name', 'SIM Madrasah') }}">
    <meta property="og:locale" content="id_ID">
    @if ($canonical)
        <link rel="canonical" href="{{ $canonical }}">
        <meta property="og:url" content="{{ $canonical }}">
    @endif
    @if ($image)
        <meta property="og:image" content="{{ $image }}">
        <meta property="og:image:alt" content="{{ $siteName ?? config('app.name') }}">
        <meta name="twitter:image" content="{{ $image }}">
        <meta name="twitter:card" content="summary_large_image">
    @else
        <meta name="twitter:card" content="summary">
    @endif
    {{ $head ?? '' }}
    @if (file_exists(public_path('storage/settings/favicon.png')))
        <link rel="icon" type="image/png" href="{{ asset('storage/settings/favicon.png') }}">
    @endif
    @fonts
    <script>
        (function(){var t=localStorage.getItem('sim-theme');if(t==='dark'||(!t&&matchMedia('(prefers-color-scheme:dark)').matches)){document.documentElement.classList.add('dark');}})();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
<!--
DIRECTION CONTRACT — SIM Madrasah, Tahap 11 Design System & Navigasi
THESIS: Seluruh sistem operasional madrasah disajikan sebagai papan pengumuman (mading) — papan indeks berjilid hijau di kiri, lembar kertas bersemat di atas kertas hangat. Menolak dashboard admin sidebar-abu generik.
OWN-WORLD: Kertas hangat (paper #f6f1e7) sebagai tanah; lembar putih bergaris halus sebagai kartu; hijau madrasah dalam sebagai papan dan aksen; status = pin berwarna (hijau lunas, kuning peringatan, merah error, biru info); Plus Jakarta Sans + JetBrains Mono untuk angka tabular; pin-dot sebagai penanda status; bayangan lembar bersemat sebagai kedalaman.
STORY: Pengunjung memahami madrasah sebagai dinding papan yang tertata — setiap modul adalah papan, setiap catatan adalah lembar; persetujuan berarti "menyematkan" sebuah lembar, dan riwayat tak pernah hilang dari papan.
FIRST VIEWPORT: Papan hijau (sidebar) dengan indeks kelompok navigasi di kiri; lembar KPI digit-bank di baris pertama; papan "Perlu Tindakan" berisi lembar persetujuan dengan pin; lembar agenda dan pengumuman; tabel terakhir sebagai lembar kas. Tindakan utama: tombol hijau "Sematkan & Setujui".
FORM: Arah Mading, kandidat 4 dari daftar grounded (mode operate), seed key 75d536ba.
FINISH: unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance
-->
    <div class="min-h-screen">
        {{ $slot }}
    </div>
    <x-ui.toast />
</body>
</html>
