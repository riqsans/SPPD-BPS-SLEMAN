<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Perintah Perjalanan Dinas - {{ $sppd->nomor_surat ?? 'DRAFT' }}</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 11pt; line-height: 1.4; margin: 1.5cm; }
        .kop-surat { text-align: center; border-bottom: 3px solid black; padding-bottom: 10px; margin-bottom: 20px; position: relative; }
        .kop-surat img { width: 80px; position: absolute; left: 0; top: 0; }
        .kop-surat h2 { margin: 0; font-size: 16pt; letter-spacing: 1px; }
        .kop-surat h3 { margin: 0; font-size: 14pt; }
        .kop-surat p { margin: 0; font-size: 10pt; }
        .header-sppd { text-align: right; font-size: 10pt; margin-bottom: 10px; }
        .judul-surat { text-align: center; font-weight: bold; font-size: 14pt; margin-bottom: 20px; text-decoration: underline; }
        table.sppd-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.sppd-table, .sppd-table th, .sppd-table td { border: 1px solid black; padding: 5px 8px; vertical-align: top; }
        .sppd-table td.col-number { width: 5%; text-align: center; }
        .sppd-table td.col-desc { width: 45%; }
        .sppd-table td.col-value { width: 50%; }
        .signature-wrapper { width: 100%; display: table; margin-top: 20px; }
        .signature-left { display: table-cell; width: 50%; text-align: left; vertical-align: top; }
        .signature-right { display: table-cell; width: 50%; text-align: center; vertical-align: top; }
    </style>
</head>
<body>
    <div class="header-sppd">
        Lembar Ke : ......<br>
        Kode No : ......<br>
        Nomor : {{ $sppd->nomor_surat ?? 'ST-___/BPS/3404/'.date('m/Y') }}
    </div>

    <div class="judul-surat">SURAT PERINTAH PERJALANAN DINAS (SPPD)</div>

    <table class="sppd-table">
        <tr>
            <td class="col-number">1.</td>
            <td class="col-desc">Pejabat Pembuat Komitmen</td>
            <td class="col-value">Pejabat Pembuat Komitmen BPS Kabupaten Sleman</td>
        </tr>
        <tr>
            <td class="col-number">2.</td>
            <td class="col-desc">Nama/NIP Pegawai yang melaksanakan perjalanan dinas</td>
            <td class="col-value"><strong>{{ $sppd->user->name }}</strong><br>NIP. {{ $sppd->user->nip }}</td>
        </tr>
        <tr>
            <td class="col-number">3.</td>
            <td class="col-desc">
                a. Pangkat dan Golongan<br>
                b. Jabatan / Instansi<br>
                c. Tingkat Biaya Perjalanan Dinas
            </td>
            <td class="col-value">
                a. {{ $sppd->user->pangkat_golongan }}<br>
                b. {{ $sppd->user->jabatan }} / BPS Kabupaten Sleman<br>
                c. Tingkat C
            </td>
        </tr>
        <tr>
            <td class="col-number">4.</td>
            <td class="col-desc">Maksud Perjalanan Dinas</td>
            <td class="col-value">{{ $sppd->maksud_dinas }}</td>
        </tr>
        <tr>
            <td class="col-number">5.</td>
            <td class="col-desc">Alat angkutan yang dipergunakan</td>
            <td class="col-value">{{ $sppd->kendaraan }}</td>
        </tr>
        <tr>
            <td class="col-number">6.</td>
            <td class="col-desc">
                a. Tempat Berangkat<br>
                b. Tempat Tujuan
            </td>
            <td class="col-value">
                a. BPS Kabupaten Sleman<br>
                b. {{ $sppd->tempat_tujuan }}
            </td>
        </tr>
        <tr>
            <td class="col-number">7.</td>
            <td class="col-desc">
                a. Lamanya Perjalanan Dinas<br>
                b. Tanggal Berangkat<br>
                c. Tanggal Harus Kembali
            </td>
            <td class="col-value">
                a. {{ $sppd->lama_hari }} ({{ ucwords((new \NumberFormatter("id", \NumberFormatter::SPELLOUT))->format($sppd->lama_hari)) }}) hari<br>
                b. {{ \Carbon\Carbon::parse($sppd->tanggal_berangkat)->translatedFormat('d F Y') }}<br>
                c. {{ \Carbon\Carbon::parse($sppd->tanggal_kembali)->translatedFormat('d F Y') }}
            </td>
        </tr>
        <tr>
            <td class="col-number">8.</td>
            <td class="col-desc">Pembebanan Anggaran<br>
                a. Instansi<br>
                b. Akun / Mata Anggaran
            </td>
            <td class="col-value">
                <br>
                a. {{ $sppd->sumber_dana ?? 'DIPA BPS Kabupaten Sleman' }}<br>
                b. {{ $sppd->mata_anggaran ?? '-' }}
            </td>
        </tr>
        <tr>
            <td class="col-number">9.</td>
            <td class="col-desc">Keterangan Lain-lain</td>
            <td class="col-value">-</td>
        </tr>
    </table>

    <div class="signature-wrapper">
        <div class="signature-left"></div>
        <div class="signature-right">
            Dikeluarkan di : Sleman<br>
            Tanggal : {{ $sppd->approved_at ? \Carbon\Carbon::parse($sppd->approved_at)->translatedFormat('d F Y') : \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
            <br>
            Pejabat Pembuat Komitmen<br>
            <br><br><br><br>
            <strong>Nama PPK</strong><br>
            NIP. 198501012019011001 <!-- Ganti dengan data PPK dinamis jika ada relation ke approver -->
        </div>
    </div>
</body>
</html>
