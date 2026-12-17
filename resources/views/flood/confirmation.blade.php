@extends('layouts.app')

@section('title', 'Konfirmasi Laporan')

@section('content')
    <h1>Konfirmasi Pelaporan</h1>
    <x-alert type="success" :message="session('success')" />

    <div class="card">
        <p><strong>Nama Pelapor:</strong> {{ $report['nama'] }}</p>
        <p><strong>Lokasi:</strong> {{ $report['lokasi'] }}</p>
        <p><strong>Tinggi Genangan:</strong> {{ $report['tinggi'] }} cm</p>
    </div>
    <p><a class="btn" href="{{ route('flood.index') }}">Lihat Daftar Laporan</a></p>
@endsection
