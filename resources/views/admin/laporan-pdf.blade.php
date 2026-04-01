<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pendaftaran Sidang - SIPESMA</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            padding: 20px; 
            background: white;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            color: #333;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .stats {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }
        .stat-item {
            text-align: center;
        }
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }
        .stat-label {
            font-size: 11px;
            color: #666;
            margin-top: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            font-size: 11px;
        }
        td {
            font-size: 10px;
        }
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-warning { background: #fff3cd; color: #856404; }
        .badge-success { background: #d1edff; color: #0c5460; }
        .badge-danger { background: #f8d7da; color: #721c24; }
        .badge-info { background: #d1ecf1; color: #0c5460; }
        .badge-primary { background: #cce5ff; color: #004085; }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11px;
            color: #666;
        }
        .summary {
            margin-top: 20px;
            display: flex;
            justify-content: space-around;
        }
        .summary-item {
            text-align: center;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
            width: 30%;
        }
        @media print {
            body { margin: 0; }
            .stats, .summary { page-break-inside: avoid; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PENDAFTARAN SIDANG</h1>
        <p>SIPESMA - Sistem Pendaftaran Sidang Mahasiswa</p>
        <p>STMIK Jabar</p>
        <p>Periode: {{ now()->format('d F Y') }}</p>
    </div>

    <div class="stats">
        <div class="stat-item">
            <div class="stat-number">{{ $stats['total'] }}</div>
            <div class="stat-label">Total Pendaftaran</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $stats['menunggu'] }}</div>
            <div class="stat-label">Menunggu</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $stats['diterima'] }}</div>
            <div class="stat-label">Diterima</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $stats['ditolak'] }}</div>
            <div class="stat-label">Ditolak</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Mahasiswa</th>
                <th width="10%">NIM</th>
                <th width="10%">Jenis</th>
                <th width="25%">Judul</th>
                <th width="10%">Status</th>
                <th width="10%">Tgl Daftar</th>
                <th width="15%">Jadwal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($registrations as $index => $registration)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $registration->user->name }}</td>
                <td>{{ $registration->user->nim }}</td>
                <td>
                    @if($registration->jenis_sidang == 'kp')
                        <span class="badge badge-info">KP</span>
                    @elseif($registration->jenis_sidang == 'proposal')
                        <span class="badge badge-warning">Proposal</span>
                    @else
                        <span class="badge badge-primary">Skripsi</span>
                    @endif
                </td>
                <td>{{ Str::limit($registration->judul, 50) }}</td>
                <td>
                    @if($registration->status == 'menunggu')
                        <span class="badge badge-warning">Menunggu</span>
                    @elseif($registration->status == 'diterima')
                        <span class="badge badge-success">Diterima</span>
                    @else
                        <span class="badge badge-danger">Ditolak</span>
                    @endif
                </td>
                <td>{{ $registration->created_at->format('d/m/Y') }}</td>
                <td>
                    @if($registration->jadwal)
                        {{ $registration->jadwal->tanggal ? \Carbon\Carbon::parse($registration->jadwal->tanggal)->format('d/m/Y') : '-' }}
                        <br>{{ $registration->jadwal->jam ?? '' }}
                    @else
                        <span style="color: #666;">Belum dijadwalkan</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center; padding: 20px; color: #666;">
                    Tidak ada data yang sesuai dengan filter
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        <div class="summary-item">
            <div class="stat-number" style="color: #17a2b8;">{{ $stats['kp'] }}</div>
            <div class="stat-label">Kerja Praktik</div>
        </div>
        <div class="summary-item">
            <div class="stat-number" style="color: #ffc107;">{{ $stats['proposal'] }}</div>
            <div class="stat-label">Proposal</div>
        </div>
        <div class="summary-item">
            <div class="stat-number" style="color: #007bff;">{{ $stats['skripsi'] }}</div>
            <div class="stat-label">Skripsi</div>
        </div>
    </div>

    <div class="footer">
        <p>Dicetak pada: {{ now()->format('d F Y H:i:s') }}</p>
        <p>SIPESMA - STMIK Jabar</p>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>