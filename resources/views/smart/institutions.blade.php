@extends('layouts.app')

@section('title', 'Instansi Terkait')

@section('content')
    <h1>Instansi Terkait</h1>
    <div class="grid">
        @foreach ($institutions as $institution)
            <article class="card">
                <h3>{{ $institution['nama'] }}</h3>
                <p><strong>Bidang:</strong> {{ $institution['bidang'] }}</p>
                <p><strong>Kontak:</strong> {{ $institution['kontak'] }}</p>
            </article>
        @endforeach
    </div>
@endsection
