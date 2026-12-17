<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class FloodReportController extends Controller
{
    private function floodReports(): array
    {
        return [
            ['nama' => 'Andi Pratama', 'lokasi' => 'Jl. Sukasari, Baleendah', 'tinggi' => 85, 'waktu' => '17 Des 2026, 08:30'],
            ['nama' => 'Siti Nurhaliza', 'lokasi' => 'Dayeuhkolot, Cangkuang', 'tinggi' => 55, 'waktu' => '17 Des 2026, 09:15'],
            ['nama' => 'Budi Santoso', 'lokasi' => 'Komp. Permata, Bojongsoang', 'tinggi' => 25, 'waktu' => '17 Des 2026, 10:05'],
        ];
    }

    public function create(): View
    {
        return view('flood.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'lokasi' => ['required', 'string', 'max:150'],
            'tinggi' => ['required', 'integer', 'min:0'],
        ]);

        return redirect()->route('flood.confirmation')->with([
            'report' => $validated,
            'success' => 'Laporan berhasil dikirim dan akan diteruskan ke instansi terkait.',
        ]);
    }

    public function confirmation(Request $request): View
    {
        $report = $request->session()->get('report');
        abort_if(!$report, 404);

        return view('flood.confirmation', compact('report'));
    }

    public function index(): View
    {
        $reports = $this->floodReports();
        return view('flood.index', compact('reports'));
    }

    public function smartHome(): View
    {
        $reports = $this->floodReports();
        return view('smart.home', compact('reports'));
    }

    public function communityReports(): View
    {
        $reports = [
            ['jenis' => 'Banjir', 'lokasi' => 'Dayeuhkolot', 'status' => 'Diproses', 'waktu' => '10 menit lalu'],
            ['jenis' => 'Jalan Rusak', 'lokasi' => 'Bojongsoang', 'status' => 'Sedang Ditinjau', 'waktu' => '35 menit lalu'],
            ['jenis' => 'Lampu Jalan Rusak', 'lokasi' => 'Baleendah', 'status' => 'Selesai', 'waktu' => '2 jam lalu'],
        ];
        return view('smart.reports', compact('reports'));
    }

    public function cctv(): View
    {
        $cameras = [
            ['nama' => 'CCTV Banjir 01', 'lokasi' => 'Pertigaan Dayeuhkolot', 'status' => 'Aktif'],
            ['nama' => 'CCTV Jalan 02', 'lokasi' => 'Jl. Bojongsoang Raya', 'status' => 'Aktif'],
            ['nama' => 'CCTV Lampu 03', 'lokasi' => 'Bundaran Baleendah', 'status' => 'Aktif'],
        ];
        return view('smart.cctv', compact('cameras'));
    }

    public function institutions(): View
    {
        $institutions = [
            ['nama' => 'BPBD Kabupaten Bandung', 'bidang' => 'Penanganan bencana', 'kontak' => '112'],
            ['nama' => 'Dinas PUPR', 'bidang' => 'Jalan dan infrastruktur', 'kontak' => '022-123456'],
            ['nama' => 'PLN', 'bidang' => 'Lampu dan kelistrikan', 'kontak' => '123'],
        ];
        return view('smart.institutions', compact('institutions'));
    }
}
