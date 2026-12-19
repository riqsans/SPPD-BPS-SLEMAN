<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PdfController;

Route::get('/', function () {
    return redirect('/siperdin');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/sppd/{sppd}/surat-tugas', [PdfController::class, 'suratTugas'])->name('sppd.surat-tugas');
    Route::get('/sppd/{sppd}/sppd-document', [PdfController::class, 'sppdDocument'])->name('sppd.sppd-document');
    Route::get('/sppd/{sppd}/bukti-kehadiran', [PdfController::class, 'buktiKehadiran'])->name('sppd.bukti-kehadiran');
    Route::get('/sppd/{sppd}/laporan-pengawasan', [PdfController::class, 'laporanPengawasan'])->name('sppd.laporan-pengawasan');
});
