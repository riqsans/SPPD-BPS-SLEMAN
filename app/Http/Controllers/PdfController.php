<?php

namespace App\Http\Controllers;

use App\Models\SppdRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PdfController extends Controller
{
    /**
     * Generate PDF Surat Tugas
     */
    public function suratTugas(SppdRequest $sppd)
    {
        if (!in_array($sppd->status, [SppdRequest::STATUS_APPROVED, SppdRequest::STATUS_COMPLETED, SppdRequest::STATUS_EXPIRED])) {
            abort(403, 'Surat Tugas belum tersedia atau belum disetujui.');
        }

        $pdf = Pdf::loadView('pdf.surat-tugas', compact('sppd'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->stream('Surat_Tugas_'.str_replace('/', '_', $sppd->nomor_surat ?? 'DRAFT').'.pdf');
    }

    /**
     * Generate PDF Lampiran SPPD
     */
    public function sppdDocument(SppdRequest $sppd)
    {
        if (!in_array($sppd->status, [SppdRequest::STATUS_APPROVED, SppdRequest::STATUS_COMPLETED, SppdRequest::STATUS_EXPIRED])) {
            abort(403, 'SPPD belum tersedia atau belum disetujui.');
        }

        $pdf = Pdf::loadView('pdf.sppd-document', compact('sppd'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->stream('SPPD_'.str_replace('/', '_', $sppd->nomor_surat ?? 'DRAFT').'.pdf');
    }

    /**
     * Generate PDF Bukti Kehadiran
     * Komentar untuk skripsi: Sesuai SOP BPS butir 3, tanggal pada dokumen bukti
     * kehadiran adalah tanggal saat dokumen dicetak (now()), BUKAN tanggal tersimpan
     * di database. Ini memastikan pegawai mencetak pada hari pelaksanaan dinas.
     */
    public function buktiKehadiran(SppdRequest $sppd)
    {
        if (!in_array($sppd->status, [SppdRequest::STATUS_APPROVED, SppdRequest::STATUS_COMPLETED, SppdRequest::STATUS_EXPIRED])) {
            abort(403, 'Bukti Kehadiran belum tersedia atau SPPD belum disetujui.');
        }

        // Tanggal cetak = hari ini (sesuai SOP: tanggal print = tanggal pelaksanaan dinas)
        $tanggalCetak = Carbon::now()->locale('id');

        $pdf = Pdf::loadView('pdf.bukti-kehadiran', compact('sppd', 'tanggalCetak'));
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->stream('Bukti_Kehadiran_'.$sppd->user->name.'_'.$tanggalCetak->format('Y-m-d').'.pdf');
    }

    /**
     * Generate PDF Laporan Pengawasan
     * Komentar untuk skripsi: Blok A (data umum) dan Blok B (uraian kegiatan) diisi
     * pegawai lewat aplikasi, kemudian di-generate menjadi PDF untuk dicetak.
     */
    public function laporanPengawasan(SppdRequest $sppd)
    {
        if (!in_array($sppd->status, [SppdRequest::STATUS_COMPLETED])) {
            abort(403, 'Laporan Pengawasan belum tersedia. Silakan isi laporan kegiatan terlebih dahulu.');
        }

        $pdf = Pdf::loadView('pdf.laporan-pengawasan', compact('sppd'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->stream('Laporan_Pengawasan_'.$sppd->user->name.'.pdf');
    }
}
