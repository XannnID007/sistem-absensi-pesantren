<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Absensi</title>
    <style>
        @page {
            margin: 1.5cm 2cm;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #000;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header-row {
            display: table;
            width: 100%;
            margin-bottom: 5px;
        }

        .logo {
            display: table-cell;
            width: 80px;
            vertical-align: middle;
        }

        .logo img {
            width: 70px;
            height: 70px;
            object-fit: contain;
        }

        .header-text {
            display: table-cell;
            vertical-align: middle;
            text-align: center;
        }

        .header h2 {
            margin: 0;
            font-size: 18pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .header p {
            margin: 3px 0;
            font-size: 10pt;
        }

        .title {
            text-align: center;
            margin: 25px 0 20px 0;
        }

        .title h3 {
            margin: 0;
            font-size: 14pt;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
        }

        .info-section {
            margin-bottom: 20px;
            font-size: 10pt;
        }

        .info-section table {
            width: 100%;
            max-width: 500px;
        }

        .info-section td {
            padding: 3px 0;
        }

        .info-section td:first-child {
            width: 150px;
            font-weight: bold;
        }

        .info-section td:nth-child(2) {
            width: 20px;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 10pt;
        }

        table.data-table th {
            background-color: #2c3e50;
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #000;
        }

        table.data-table td {
            padding: 8px;
            border: 1px solid #000;
        }

        table.data-table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .text-center {
            text-align: center;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 9pt;
            font-weight: bold;
        }

        .badge-hadir {
            background-color: #d4edda;
            color: #155724;
        }

        .badge-izin {
            background-color: #fff3cd;
            color: #856404;
        }

        .badge-sakit {
            background-color: #cce5ff;
            color: #004085;
        }

        .badge-alpha {
            background-color: #f8d7da;
            color: #721c24;
        }

        .summary-box {
            margin-top: 25px;
            padding: 15px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
        }

        .summary-box h4 {
            margin: 0 0 10px 0;
            font-size: 12pt;
            font-weight: bold;
        }

        .summary-grid {
            display: table;
            width: 100%;
        }

        .summary-item {
            display: table-cell;
            width: 25%;
            padding: 8px;
            text-align: center;
        }

        .summary-value {
            font-size: 20pt;
            font-weight: bold;
            color: #2c3e50;
        }

        .summary-label {
            font-size: 9pt;
            color: #666;
            margin-top: 3px;
        }

        .footer {
            margin-top: 40px;
        }

        .signature-section {
            display: table;
            width: 100%;
            margin-top: 40px;
        }

        .signature-box {
            display: table-cell;
            width: 50%;
            text-align: center;
            padding: 0 20px;
        }

        .signature-box p {
            margin: 5px 0;
        }

        .signature-line {
            margin-top: 60px;
            border-top: 1px solid #000;
            display: inline-block;
            width: 200px;
        }

        .page-break {
            page-break-after: always;
        }

        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 80pt;
            color: rgba(0, 0, 0, 0.05);
            z-index: -1;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <div class="header">
        <div class="header-row">
            @if (isset($pengaturan) && $pengaturan->logo)
                <div class="logo">
                    <img src="{{ public_path('storage/logo/' . $pengaturan->logo) }}" alt="Logo">
                </div>
            @endif
            <div class="header-text">
                <h2>{{ $pengaturan->nama_pesantren ?? 'Pesantren Ruuhul Qur\'an Mumtaz' }}</h2>
                <p>{{ $pengaturan->alamat ?? 'Kp. Cilengkrang 1 No.des, RT.01/03, Cilengkrang, Kec. Cilengkrang, Kab. Bandung, Jawa Barat' }}
                </p>
                <p>
                    Telp: {{ $pengaturan->telepon ?? '022-1234567' }} |
                    Email: {{ $pengaturan->email ?? 'info@rqm.ac.id' }}
                </p>
            </div>
        </div>
    </div>

    <!-- Title -->
    <div class="title">
        <h3>Laporan Absensi Santri</h3>
    </div>

    <!-- Info Section -->
    <div class="info-section">
        <table>
            <tr>
                <td>Jenis Laporan</td>
                <td>:</td>
                <td>{{ ucwords(str_replace('_', ' ', $request->jenis_laporan)) }}</td>
            </tr>
            <tr>
                <td>Periode</td>
                <td>:</td>
                <td>{{ \Carbon\Carbon::parse($request->tanggal_mulai)->isoFormat('D MMMM Y') }} s/d
                    {{ \Carbon\Carbon::parse($request->tanggal_akhir)->isoFormat('D MMMM Y') }}</td>
            </tr>
            <tr>
                <td>Tahun Ajaran</td>
                <td>:</td>
                <td>{{ $pengaturan->tahun_ajaran ?? '2024/2025' }} - Semester {{ $pengaturan->semester ?? 'Genap' }}
                </td>
            </tr>
            <tr>
                <td>Tanggal Cetak</td>
                <td>:</td>
                <td>{{ \Carbon\Carbon::now()->isoFormat('D MMMM Y, HH:mm') }} WIB</td>
            </tr>
        </table>
    </div>

    <!-- Data Table -->
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="12%">NIS</th>
                <th width="20%">Nama Santri</th>
                <th width="12%">Kelas</th>
                <th width="15%">Mata Pelajaran</th>
                <th width="10%" class="text-center">Tanggal</th>
                <th width="12%" class="text-center">Status</th>
                <th width="14%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($absensi as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->santri->nis ?? '-' }}</td>
                    <td>{{ $item->santri->nama_lengkap ?? '-' }}</td>
                    <td>{{ $item->jadwal->kelas->nama_kelas ?? '-' }}</td>
                    <td>{{ $item->jadwal->mataPelajaran->nama_mapel ?? '-' }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal)->isoFormat('D/M/Y') }}</td>
                    <td class="text-center">
                        @if ($item->status_kehadiran == 'Hadir')
                            <span class="badge badge-hadir">HADIR</span>
                        @elseif($item->status_kehadiran == 'Izin')
                            <span class="badge badge-izin">IZIN</span>
                        @elseif($item->status_kehadiran == 'Sakit')
                            <span class="badge badge-sakit">SAKIT</span>
                        @else
                            <span class="badge badge-alpha">ALPHA</span>
                        @endif
                    </td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 20px; color: #999;">
                        Tidak ada data absensi untuk periode yang dipilih
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Summary Statistics -->
    @if ($absensi->count() > 0)
        <div class="summary-box">
            <h4>Ringkasan Kehadiran</h4>
            <div class="summary-grid">
                <div class="summary-item">
                    <div class="summary-value" style="color: #28a745;">
                        {{ $absensi->where('status_kehadiran', 'Hadir')->count() }}</div>
                    <div class="summary-label">Hadir</div>
                </div>
                <div class="summary-item">
                    <div class="summary-value" style="color: #ffc107;">
                        {{ $absensi->where('status_kehadiran', 'Izin')->count() }}</div>
                    <div class="summary-label">Izin</div>
                </div>
                <div class="summary-item">
                    <div class="summary-value" style="color: #17a2b8;">
                        {{ $absensi->where('status_kehadiran', 'Sakit')->count() }}</div>
                    <div class="summary-label">Sakit</div>
                </div>
                <div class="summary-item">
                    <div class="summary-value" style="color: #dc3545;">
                        {{ $absensi->where('status_kehadiran', 'Alpha')->count() }}</div>
                    <div class="summary-label">Alpha</div>
                </div>
            </div>
        </div>
    @endif

    <!-- Signature -->
    <div class="footer">
        <div class="signature-section">
            <div class="signature-box">
                <p>Mengetahui,</p>
                <p><strong>Kepala Pesantren</strong></p>
                <div class="signature-line"></div>
                <p><strong>(...........................)</strong></p>
            </div>
            <div class="signature-box">
                <p>{{ isset($pengaturan) ? $pengaturan->alamat : 'Bandung' }},
                    {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}</p>
                <p><strong>Pengurus/Pengajar</strong></p>
                <div class="signature-line"></div>
                <p><strong>(...........................)</strong></p>
            </div>
        </div>
    </div>

</body>

</html>
