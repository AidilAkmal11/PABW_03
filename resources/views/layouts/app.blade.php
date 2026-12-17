<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Smart Reporting')</title>
    <style>
        :root { --primary:#0f766e; --navy:#12372a; --light:#edf7f4; --warning:#f59e0b; --danger:#dc2626; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:Arial,sans-serif; background:#f6f8f7; color:#1f2937; }
        header { background:var(--navy); color:white; padding:18px 24px; }
        header .brand { font-size:22px; font-weight:700; }
        nav { display:flex; gap:10px; flex-wrap:wrap; margin-top:12px; }
        nav a { color:white; text-decoration:none; background:#ffffff20; padding:8px 12px; border-radius:6px; }
        nav a:hover { background:#ffffff35; }
        main { max-width:1050px; margin:24px auto; background:white; border-radius:10px; padding:24px; min-height:420px; box-shadow:0 3px 14px #00000010; }
        footer { text-align:center; color:#64748b; padding:20px; }
        .grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:16px; }
        .card { border:1px solid #dbe7e2; border-radius:8px; padding:16px; background:white; }
        .btn { display:inline-block; border:none; border-radius:6px; background:var(--primary); color:white; padding:10px 16px; text-decoration:none; cursor:pointer; }
        .btn-secondary { background:#475569; }
        .form-grid { display:grid; gap:14px; max-width:600px; }
        label { font-weight:bold; }
        input { width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px; margin-top:5px; }
        .status { display:inline-block; padding:5px 9px; border-radius:999px; color:white; font-size:13px; }
        .waspada { background:#2563eb; }
        .siaga { background:var(--warning); color:#422006; }
        .awas { background:var(--danger); }
        .alert { padding:12px 16px; border-left:5px solid green; background:#ecfdf5; margin-bottom:16px; }
        .alert-error { border-left-color:#dc2626; background:#fef2f2; }
        table { width:100%; border-collapse:collapse; }
        th, td { border-bottom:1px solid #e2e8f0; text-align:left; padding:10px; }
        @media(max-width:700px) { main { margin:12px; padding:16px; } nav { gap:6px; } }
    </style>
</head>
<body>
<header>
    <div class="brand">Smart Reporting &amp; LaporBanjir</div>
    <nav>
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('flood.create') }}">Lapor Banjir</a>
        <a href="{{ route('flood.index') }}">Daftar Laporan Banjir</a>
        <a href="{{ route('smart.reports') }}">Laporan Warga</a>
        <a href="{{ route('smart.cctv') }}">Pemantauan CCTV</a>
        <a href="{{ route('smart.institutions') }}">Instansi</a>
    </nav>
</header>
<main>
    @yield('content')
</main>
<footer>&copy; {{ date('Y') }} Sistem Pelaporan Cerdas Kabupaten Bandung</footer>
</body>
</html>
