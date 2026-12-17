@extends('layouts.app')

@section('title', 'Pemantauan CCTV')

@section('content')
    <h1>Pemantauan CCTV</h1>
    <div class="grid">
        @forelse ($cameras as $camera)
            <article class="card">
                <h3>{{ $camera['nama'] }}</h3>
                <p>{{ $camera['lokasi'] }}</p>
                @if ($camera['status'] === 'Aktif')
                    <span class="status waspada">{{ $camera['status'] }}</span>
                @else
                    <span class="status awas">Tidak Aktif</span>
                @endif
            </article>
        @empty
            <p>Belum ada kamera.</p>
        @endforelse
    </div>
@endsection
