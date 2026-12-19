<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pengawasan - {{ $sppd->user->name }}</title>
    <style>
        @page { margin: 2cm; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 25px; }
        .header h3 { margin: 0; font-size: 13pt; font-weight: bold; }
        .header p { margin: 2px 0; font-size: 11pt; font-style: italic; }
        table.blok-a { width: 100%; border-collapse: collapse; margin-bottom: 5px; }
        table.blok-a td { border: 1px solid black; padding: 6px 10px; vertical-align: top; }
        table.blok-a td.header-blok { text-align: center; font-weight: bold; background-color: #f0f0f0; }
        table.blok-a td.label { width: 25%; }
        table.blok-a td.value { width: 25%; }
        table.blok-b { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        table.blok-b td { border: 1px solid black; padding: 10px; vertical-align: top; }
        table.blok-b td.header-blok { text-align: center; font-weight: bold; background-color: #f0f0f0; }
        .uraian-content { min-height: 200px; white-space: pre-line; }
        .dokumentasi-header { text-align: center; font-weight: bold; margin-top: 30px; font-size: 13pt; page-break-before: always; }
        .foto-grid { margin-top: 20px; }
        .foto-item { margin-bottom: 15px; text-align: center; }
        .foto-item img { max-width: 90%; max-height: 300px; border: 1px solid #ccc; }
    </style>
</head>
<body>
    <div class="header">
        <h3>Laporan Pengawasan Pendataan</h3>
        <h3>{{ $sppd->maksud_dinas }}</h3>
        <p>(yang diblok kuning harus diisi oleh pegawai yg melakukan perjalanan dinas)</p>
    </div>

    {{-- BLOK A: UMUM --}}
    <table class="blok-a">
        <tr>
            <td colspan="4" class="header-blok">A. UMUM</td>
        </tr>
        <tr>
            <td class="label">1. Nama Petugas</td>
            <td class="value"><strong>{{ $sppd->user->name }}</strong></td>
            <td class="label">4. Program yang Membiayai</td>
            <td class="value">{{ $sppd->program_pembiayai ?? 'Penyediaan dan Pelayanan Informasi Statistik' }}</td>
        </tr>
        <tr>
            <td class="label">2. Tujuan</td>
            <td class="value"><strong>{{ $sppd->tempat_tujuan }}</strong></td>
            <td class="label">5. Komponen yang Diperiksa</td>
            <td class="value">{{ $sppd->komponen_diperiksa ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">3. Jadwal</td>
            <td class="value"><strong>{{ \Carbon\Carbon::parse($sppd->tanggal_berangkat)->translatedFormat('d F Y') }} s.d. {{ \Carbon\Carbon::parse($sppd->tanggal_kembali)->translatedFormat('d F Y') }}</strong></td>
            <td class="label">6. Tanda Tangan Petugas</td>
            <td class="value" style="height: 60px;">&nbsp;</td>
        </tr>
    </table>

    {{-- BLOK B: URAIAN KEGIATAN --}}
    <table class="blok-b">
        <tr>
            <td class="header-blok">B. Uraian Kegiatan (Ringkasan Hasil)</td>
        </tr>
        <tr>
            <td>
                <div class="uraian-content">{{ $sppd->uraian_kegiatan ?? '' }}</div>
            </td>
        </tr>
    </table>

    {{-- HALAMAN DOKUMENTASI --}}
    @if($sppd->foto_kegiatan && count($sppd->foto_kegiatan) > 0)
    <div class="dokumentasi-header">
        Dokumentasi Pengawasan {{ $sppd->maksud_dinas }}
    </div>
    <div class="foto-grid">
        @foreach($sppd->foto_kegiatan as $foto)
        <div class="foto-item">
            <img src="{{ storage_path('app/public/' . $foto) }}" alt="Dokumentasi Kegiatan">
        </div>
        @endforeach
    </div>
    @endif
</body>
</html>
