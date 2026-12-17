@extends('layouts.app')

@section('title', 'Daftar Laporan Banjir')

@section('content')
    <h1>Daftar Laporan Banjir</h1>
    <p>Laporan diperingkat berdasarkan tinggi genangan air.</p>

    <div class="grid">
        @forelse ($reports as $laporan)
            @include('partials.laporan-card', ['laporan' => $laporan])
        @empty
            <p>Belum ada laporan banjir.</p>
        @endforelse
    </div>
@endsection
