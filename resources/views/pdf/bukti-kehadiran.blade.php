<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bukti Kehadiran - {{ $sppd->user->name }}</title>
    <style>
        @page { margin: 2cm; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h3 { margin: 0; font-size: 14pt; font-weight: bold; text-decoration: underline; }
        .header p { margin: 2px 0; font-size: 12pt; }
        .info-table { margin-bottom: 20px; }
        .info-table td { padding: 2px 5px; vertical-align: top; }
        table.main-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.main-table th, table.main-table td { border: 1px solid black; padding: 6px 8px; text-align: center; vertical-align: middle; }
        table.main-table th { background-color: #f0f0f0; font-size: 11pt; }
        table.main-table td { height: 35px; font-size: 11pt; }
        .catatan { font-size: 10pt; font-style: italic; margin-top: 20px; border-top: 1px dashed #999; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h3>Form Bukti Kehadiran Pelaksanaan Perjalanan Dinas Jabatan</h3>
        <p>Dalam Kota sampai dengan 8 (delapan) jam</p>
    </div>

    <table class="info-table">
        <tr>
            <td width="180"><strong>Pelaksana SPD</strong></td>
            <td width="10">:</td>
            <td><strong>{{ $sppd->user->name }}</strong></td>
        </tr>
        <tr>
            <td><strong>Nomor Surat Tugas</strong></td>
            <td>:</td>
            <td>{{ $sppd->nomor_surat ?? '-' }}</td>
        </tr>
    </table>

    <table class="main-table">
        <thead>
            <tr>
                <th rowspan="2" width="5%">No</th>
                <th rowspan="2" width="20%">Tempat Tujuan</th>
                <th rowspan="2" width="10%">Hari</th>
                <th rowspan="2" width="12%">Tanggal</th>
                <th colspan="3">Pejabat/Petugas yang mengesahkan</th>
            </tr>
            <tr>
                <th width="18%">Nama</th>
                <th width="15%">Jabatan</th>
                <th width="20%">Tanda Tangan dan Stempel</th>
            </tr>
        </thead>
        <tbody>
            {{-- Baris pertama diisi otomatis, sisanya kosong untuk diisi manual --}}
            <tr>
                <td>1</td>
                <td style="text-align: left;">{{ $sppd->tempat_tujuan }}</td>
                <td>{{ $tanggalCetak->translatedFormat('l') }}</td>
                <td>{{ $tanggalCetak->translatedFormat('d/m/Y') }}</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
            @for ($i = 2; $i <= 5; $i++)
            <tr>
                <td>{{ $i }}</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
            @endfor
        </tbody>
    </table>

    <div class="catatan">
        <strong>Catatan:</strong> Dokumen di atas harus di-print oleh pelaksana perjalanan dinas 
        <strong>pada hari perjalanan dinas</strong>. Jika berganti hari/tanggal maka akan berubah 
        sesuai dengan tanggal petugas melakukan print.
    </div>
</body>
</html>
