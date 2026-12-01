<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Bukti Pendaftaran {{ $p->no_daftar }}</title>
    <style>
        @page { size: A4; margin: 18mm; }
        * { box-sizing: border-box; }
        body { font-family: "Times New Roman", serif; color: #000; margin: 0; background: #eee; }
        .sheet { background: #fff; width: 210mm; min-height: 297mm; margin: 10px auto; padding: 18mm; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 16px; }
        .kop h2 { margin: 0; font-size: 18pt; }
        .kop p { margin: 2px 0 0; font-size: 10pt; }
        h3 { text-align: center; text-decoration: underline; margin: 18px 0 4px; }
        .no { text-align: center; margin-bottom: 18px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; font-size: 11.5pt; }
        td { padding: 5px 4px; vertical-align: top; }
        td:first-child { width: 190px; }
        td:nth-child(2) { width: 14px; }
        .ttd { margin-top: 40px; float: right; text-align: center; width: 220px; }
        .note { clear: both; margin-top: 30px; font-size: 10pt; border: 1px dashed #000; padding: 8px; }
        .no-print { text-align: center; margin: 10px; }
        .no-print button, .no-print a { padding: 8px 16px; margin: 0 4px; font-size: 14px; cursor: pointer; }
        @media print {
            body { background: #fff; }
            .sheet { margin: 0; padding: 0; width: auto; min-height: auto; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
        <a href="{{ route('dashboard') }}">Kembali</a>
    </div>

    <div class="sheet">
        <div class="kop">
            <h2>PANITIA PPDB SMK LETRIS PAMULANG</h2>
            <p>Penerimaan Peserta Didik Baru Tahun Ajaran {{ date('Y') }}/{{ date('Y') + 1 }}</p>
        </div>

        <h3>BUKTI PENDAFTARAN</h3>
        <div class="no">No. Pendaftaran: {{ $p->no_daftar }}</div>

        <table>
            <tr><td>Nama Lengkap</td><td>:</td><td>{{ $p->nama_lengkap }}</td></tr>
            <tr><td>NISN</td><td>:</td><td>{{ $p->nisn }}</td></tr>
            <tr><td>Jenis Kelamin</td><td>:</td><td>{{ $p->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
            <tr><td>Tempat, Tanggal Lahir</td><td>:</td><td>{{ $p->tempat_lahir }}, {{ $p->tanggal_lahir->translatedFormat('d F Y') }}</td></tr>
            <tr><td>Alamat</td><td>:</td><td>{{ $p->alamat }}</td></tr>
            <tr><td>Asal Sekolah</td><td>:</td><td>{{ $p->asal_sekolah }}</td></tr>
            <tr><td>Nama Orang Tua/Wali</td><td>:</td><td>{{ $p->nama_ortu }}</td></tr>
            <tr><td>No. HP</td><td>:</td><td>{{ $p->no_hp }}</td></tr>
            <tr><td>Jurusan Pilihan</td><td>:</td><td>{{ $p->jurusan->nama }}</td></tr>
            <tr><td>Status</td><td>:</td><td>{{ $p->status }}</td></tr>
        </table>

        <div class="ttd">
            Pamulang, {{ now()->translatedFormat('d F Y') }}<br>
            Panitia PPDB<br><br><br><br>
            (........................................)
        </div>

        <div class="note">
            Simpan dan bawa bukti pendaftaran ini saat daftar ulang dan verifikasi berkas.
        </div>
    </div>
</body>
</html>
