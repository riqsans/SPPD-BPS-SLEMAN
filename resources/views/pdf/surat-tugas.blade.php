<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Tugas - {{ $sppd->nomor_surat ?? 'DRAFT' }}</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; line-height: 1.5; margin: 1.5cm; }
        .kop-surat { text-align: center; border-bottom: 3px solid black; padding-bottom: 10px; margin-bottom: 20px; position: relative; }
        .kop-surat img { width: 80px; position: absolute; left: 0; top: 0; }
        .kop-surat h2 { margin: 0; font-size: 16pt; letter-spacing: 1px; }
        .kop-surat h3 { margin: 0; font-size: 14pt; }
        .kop-surat p { margin: 0; font-size: 10pt; }
        .judul-surat { text-align: center; font-weight: bold; text-decoration: underline; margin-top: 20px; font-size: 14pt; }
        .nomor-surat { text-align: center; margin-bottom: 30px; font-size: 12pt; }
        .content { text-align: justify; }
        table.tabel-pegawai { width: 100%; border-collapse: collapse; margin-top: 15px; margin-bottom: 15px; }
        table.tabel-pegawai, th, td.border-td { border: 1px solid black; padding: 6px; }
        table.no-border { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        table.no-border td { border: none; padding: 4px; vertical-align: top; }
        .signature { width: 300px; float: right; margin-top: 40px; text-align: center; }
    </style>
</head>
<body>
    <div class="kop-surat">
        <img src="{{ public_path('images/logo_bps.png') }}" alt="Logo BPS">
        <h2>BADAN PUSAT STATISTIK</h2>
        <h3>KABUPATEN SLEMAN</h3>
        <p>Jl. Dr. Radjimin No. 16, Sleman, Daerah Istimewa Yogyakarta 55511</p>
        <p>Telepon: (0274) 868405, Email: bps3404@bps.go.id, Website: slemankab.bps.go.id</p>
    </div>

    <div class="judul-surat">SURAT TUGAS</div>
    <div class="nomor-surat">Nomor: {{ $sppd->nomor_surat ?? 'ST-___/BPS/3404/'.date('m/Y') }}</div>

    <div class="content">
        <p>Kepala Badan Pusat Statistik Kabupaten Sleman, dengan ini menugaskan kepada:</p>
        
        <table class="tabel-pegawai">
            <tr>
                <td class="border-td" width="30%">Nama</td>
                <td class="border-td">: <strong>{{ $sppd->user->name }}</strong></td>
            </tr>
            <tr>
                <td class="border-td">NIP</td>
                <td class="border-td">: {{ $sppd->user->nip }}</td>
            </tr>
            <tr>
                <td class="border-td">Pangkat/Golongan</td>
                <td class="border-td">: {{ $sppd->user->pangkat_golongan }}</td>
            </tr>
            <tr>
                <td class="border-td">Jabatan</td>
                <td class="border-td">: {{ $sppd->user->jabatan }}</td>
            </tr>
        </table>

        <p>Untuk melaksanakan tugas kedinasan dengan rincian sebagai berikut:</p>
        
        <table class="no-border">
            <tr>
                <td width="30%"><strong>Maksud Perjalanan</strong></td>
                <td>: {{ $sppd->maksud_dinas }}</td>
            </tr>
            <tr>
                <td><strong>Tempat Tujuan</strong></td>
                <td>: {{ $sppd->tempat_tujuan }}</td>
            </tr>
            <tr>
                <td><strong>Waktu Pelaksanaan</strong></td>
                <td>: {{ $sppd->lama_hari }} hari ({{ \Carbon\Carbon::parse($sppd->tanggal_berangkat)->translatedFormat('d F Y') }} s.d. {{ \Carbon\Carbon::parse($sppd->tanggal_kembali)->translatedFormat('d F Y') }})</td>
            </tr>
            <tr>
                <td><strong>Kendaraan</strong></td>
                <td>: {{ $sppd->kendaraan }}</td>
            </tr>
            <tr>
                <td><strong>Beban Anggaran</strong></td>
                <td>: {{ $sppd->sumber_dana ?? 'DIPA BPS Kabupaten Sleman' }} ({{ $sppd->mata_anggaran ?? '-' }})</td>
            </tr>
        </table>

        <p>Demikian Surat Tugas ini dibuat untuk dapat dilaksanakan dengan penuh tanggung jawab, dan wajib menyampaikan laporan hasil kegiatan paling lambat 5 (lima) hari kerja setelah perjalanan dinas selesai.</p>
    </div>

    <div class="signature">
        <p>Sleman, {{ $sppd->approved_at ? \Carbon\Carbon::parse($sppd->approved_at)->translatedFormat('d F Y') : \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
        <p>Kepala BPS Kabupaten Sleman</p>
        <br><br><br><br>
        <p style="font-weight: bold; text-decoration: underline;">Ir. Aris Budiyanto, M.Si.</p>
        <p>NIP. 19680324 199303 1 004</p>
    </div>
</body>
</html>
