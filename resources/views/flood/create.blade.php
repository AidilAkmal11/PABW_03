@extends('layouts.app')

@section('title', 'Form Lapor Banjir')

@section('content')
    <h1>Form Pelaporan Banjir</h1>
    <p>Laporkan kejadian banjir di wilayah Anda kepada BPBD Kabupaten Bandung.</p>

    @if ($errors->any())
        <x-alert type="error" :message="$errors->first()" />
    @endif

    <form method="POST" action="{{ route('flood.store') }}" class="form-grid">
        @csrf
        <label>Nama Pelapor
            <input type="text" name="nama" value="{{ old('nama') }}" required>
        </label>
        <label>Lokasi Kejadian
            <input type="text" name="lokasi" value="{{ old('lokasi') }}" required>
        </label>
        <label>Tinggi Genangan (cm)
            <input type="number" name="tinggi" value="{{ old('tinggi') }}" min="0" required>
        </label>
        <button type="submit" class="btn">Kirim Laporan</button>
    </form>
@endsection
