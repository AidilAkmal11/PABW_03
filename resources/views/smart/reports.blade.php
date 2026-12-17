@extends('layouts.app')

@section('title', 'Laporan Warga')

@section('content')
    <h1>Laporan Warga</h1>
    <table>
        <thead><tr><th>Jenis</th><th>Lokasi</th><th>Status</th><th>Waktu</th></tr></thead>
        <tbody>
        @foreach ($reports as $report)
            <tr>
                <td>{{ $report['jenis'] }}</td>
                <td>{{ $report['lokasi'] }}</td>
                <td>{{ $report['status'] }}</td>
                <td>{{ $report['waktu'] }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
