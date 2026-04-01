<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - SIPESMA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; font-family: 'Inter', sans-serif; }
        .navbar { background: linear-gradient(135deg, #A0522D 0%, #D2B48C 50%, #F5DEB3 100%); }
        .card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1); border-radius: 12px; }
        .table th { background: #F5DEB3; color: #8B4513; }
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            .card { box-shadow: none !important; border: 1px solid #ddd !important; }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark no-print">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-mortarboard-fill me-2"></i>SIPESMA - Laporan
            </a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-light">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Filter Section -->
        <div class="card mb-4 no-print">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Filter Laporan</h5>
            </div>
            <div class="card-body">
                <form id="filterForm" method="GET">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">Jenis Sidang</label>
                            <select name="jenis_sidang" class="form-select">
                                <option value="">Semua</option>
                                <option value="kp" {{ request('jenis_sidang') == 'kp' ? 'selected' : '' }}>Kerja Praktik</option>
                                <option value="proposal" {{ request('jenis_sidang') == 'proposal' ? 'selected' : '' }}>Proposal</option>
                                <option value="skripsi" {{ request('jenis_sidang') == 'skripsi' ? 'selected' : '' }}>Skripsi</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="">Semua</option>
                                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="diterima" {{ request('status') == 'diterima' ? 'selected' : '' }}>Diterima</option>
                                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="bi bi-search me-1"></i>Filter
                            </button>
                            <button type="button" class="btn btn-success me-2" onclick="downloadPDF()">
                                <i class="bi bi-file-pdf me-1"></i>PDF
                            </button>
                            <button type="button" class="btn btn-info" onclick="window.print()">
                                <i class="bi bi-printer me-1"></i>Print
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="text-primary">{{ $stats['total'] }}</h3>
                        <p class="mb-0">Total Pendaftaran</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="text-warning">{{ $stats['menunggu'] }}</h3>
                        <p class="mb-0">Menunggu</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="text-success">{{ $stats['diterima'] }}</h3>
                        <p class="mb-0">Diterima</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="text-danger">{{ $stats['ditolak'] }}</h3>
                        <p class="mb-0">Ditolak</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Report Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-table me-2"></i>Data Pendaftaran Sidang</h5>
                <small class="text-muted">Total: {{ $registrations->count() }} data</small>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Mahasiswa</th>
                                <th>NIM</th>
                                <th>Jenis Sidang</th>
                                <th>Judul</th>
                                <th>Status</th>
                                <th>Tanggal Daftar</th>
                                <th>Jadwal</th>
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
                                        <span class="badge bg-info">Kerja Praktik</span>
                                    @elseif($registration->jenis_sidang == 'proposal')
                                        <span class="badge bg-warning">Proposal</span>
                                    @else
                                        <span class="badge bg-primary">Skripsi</span>
                                    @endif
                                </td>
                                <td>{{ Str::limit($registration->judul, 40) }}</td>
                                <td>
                                    @if($registration->status == 'menunggu')
                                        <span class="badge bg-warning">Menunggu</span>
                                    @elseif($registration->status == 'diterima')
                                        <span class="badge bg-success">Diterima</span>
                                    @else
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td>{{ $registration->created_at->format('d/m/Y') }}</td>
                                <td>
                                    @if($registration->jadwal)
                                        {{ $registration->jadwal->tanggal ? \Carbon\Carbon::parse($registration->jadwal->tanggal)->format('d/m/Y') : '-' }}
                                        {{ $registration->jadwal->jam ?? '' }}
                                    @else
                                        <span class="text-muted">Belum dijadwalkan</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="bi bi-inbox text-muted" style="font-size: 2rem;"></i>
                                    <p class="text-muted mt-2">Tidak ada data</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Summary by Type -->
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-briefcase text-info" style="font-size: 2rem;"></i>
                        <h4 class="mt-2">{{ $stats['kp'] }}</h4>
                        <p class="mb-0">Kerja Praktik</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-file-text text-warning" style="font-size: 2rem;"></i>
                        <h4 class="mt-2">{{ $stats['proposal'] }}</h4>
                        <p class="mb-0">Proposal</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-book text-primary" style="font-size: 2rem;"></i>
                        <h4 class="mt-2">{{ $stats['skripsi'] }}</h4>
                        <p class="mb-0">Skripsi</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function downloadPDF() {
            const form = document.getElementById('filterForm');
            const formData = new FormData(form);
            const params = new URLSearchParams(formData);
            window.open('{{ route("admin.laporan.pdf") }}?' + params.toString(), '_blank');
        }
    </script>
</body>
</html>