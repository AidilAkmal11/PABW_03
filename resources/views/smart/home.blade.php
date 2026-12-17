@extends('layouts.app')

@section('title', 'Smart Reporting')

@section('content')
    <h1>Smart Reporting Kabupaten Bandung</h1>
    <p>Sistem pelaporan cerdas untuk mengintegrasikan laporan jalan rusak, lampu rusak, banjir, dan pemantauan CCTV kepada instansi terkait.</p>

    <div class="grid">
        <article class="card"><h2>Laporan Warga</h2><p>Laporkan berbagai masalah lingkungan melalui satu kanal.</p><a class="btn" href="{{ route('smart.reports') }}">Lihat Laporan</a></article>
        <article class="card"><h2>Pemantauan CCTV</h2><p>Pantau lokasi rawan dan kejadian secara realtime.</p><a class="btn" href="{{ route('smart.cctv') }}">Buka CCTV</a></article>
        <article class="card"><h2>Instansi Terkait</h2><p>Laporan diteruskan ke BPBD, Dinas PUPR, dan PLN.</p><a class="btn" href="{{ route('smart.institutions') }}">Lihat Instansi</a></article>
    </div>

    <h2>Laporan Banjir Terbaru</h2>
    <div class="grid">
        @foreach ($reports as $laporan)
            @include('partials.laporan-card', ['laporan' => $laporan])
        @endforeach
    </div>
@endsection
