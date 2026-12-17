<?php

use App\Http\Controllers\FloodReportController;
use Illuminate\Support\Facades\Route;
Route::get('/', [FloodReportController::class, 'smartHome'])->name('home');
Route::get('/lapor-banjir', [FloodReportController::class, 'create'])->name('flood.create');
Route::post('/lapor-banjir', [FloodReportController::class, 'store'])->name('flood.store');
Route::get('/laporan-banjir', [FloodReportController::class, 'index'])->name('flood.index');
Route::get('/laporan-banjir/konfirmasi', [FloodReportController::class, 'confirmation'])->name('flood.confirmation');

Route::get('/smart-reporting', [FloodReportController::class, 'smartHome'])->name('smart.home');
Route::get('/smart-reporting/laporan-warga', [FloodReportController::class, 'communityReports'])->name('smart.reports');
Route::get('/smart-reporting/pemantauan-cctv', [FloodReportController::class, 'cctv'])->name('smart.cctv');
Route::get('/smart-reporting/instansi', [FloodReportController::class, 'institutions'])->name('smart.institutions');
