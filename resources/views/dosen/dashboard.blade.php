<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dosen - SIPESMA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; font-family: 'Inter', sans-serif; }
        .navbar { background: linear-gradient(135deg, #A0522D 0%, #D2B48C 50%, #F5DEB3 100%); }
        .card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1); border-radius: 12px; }
        .table th { background: #F5DEB3; color: #8B4513; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-mortarboard-fill me-2"></i>SIPESMA - Dosen {{ $user->fakultas }}
            </a>
            <div class="d-flex align-items-center">
                <div class="dropdown me-3">
                    <a class="nav-link dropdown-toggle d-flex align-items-center position-relative text-white" href="#" role="button" data-bs-toggle="dropdown" onclick="markNotificationsAsRead()">
                        <i class="bi bi-bell me-2"></i>
                        @if($notifications->where('is_read', false)->count() > 0)
                            <span class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;" id="notification-badge">
                                {{ $notifications->where('is_read', false)->count() }}
                            </span>
                        @endif
                        Notifikasi
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" style="width: 300px;">
                        @if($notifications->count() > 0)
                            @foreach($notifications as $notif)
                            <li>
                                <div class="dropdown-item-text {{ $notif->is_read ? '' : 'bg-light' }}">
                                    <div class="d-flex align-items-start">
                                        <i class="bi bi-info-circle text-info me-2 mt-1"></i>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1 fw-semibold">{{ $notif->title }}</h6>
                                            <p class="mb-1 small">{{ $notif->message }}</p>
                                            <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            @if(!$loop->last)<li><hr class="dropdown-divider"></li>@endif
                            @endforeach
                        @else
                            <li><div class="dropdown-item-text text-center py-3">Tidak ada notifikasi</div></li>
                        @endif
                    </ul>
                </div>
                <div class="dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center text-white" href="#" role="button" data-bs-toggle="dropdown">
                    <img src="{{ Auth::user()->photo ? asset('storage/'.Auth::user()->photo) : 'https://via.placeholder.com/32x32/ffffff/ff7e5f?text='.substr(Auth::user()->name, 0, 1) }}" 
                         class="rounded-circle me-2" width="32" height="32" style="object-fit: cover;">
                    <span>{{ $user->name }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('dosen.profile.edit') }}"><i class="bi bi-person-gear me-2"></i>Edit Profil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{ route('logout') }}"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Welcome Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card" style="background: linear-gradient(135deg, #A0522D 0%, #D2B48C 100%); color: white;">
                    <div class="card-body">
                        <h3>Selamat Datang, {{ $user->name }}</h3>
                        <p class="mb-0">NIP: {{ $user->nip }} | Fakultas: {{ $user->fakultas == 'IF' ? 'Teknik Informatika' : 'Sistem Informasi' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <ul class="nav nav-tabs mb-4">
            <li class="nav-item">
                <a class="nav-link active" href="#penilaian" data-bs-toggle="tab">
                    <i class="bi bi-clipboard-check me-2"></i>Penilaian Sidang
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#mahasiswa" data-bs-toggle="tab">
                    <i class="bi bi-people me-2"></i>Daftar Mahasiswa
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#jadwal" data-bs-toggle="tab">
                    <i class="bi bi-calendar me-2"></i>Jadwal Sidang
                </a>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content">
            <!-- Penilaian Sidang Tab -->
            <div class="tab-pane fade show active" id="penilaian">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-clipboard-check me-2"></i>Sidang yang Perlu Dinilai</h5>
                    </div>
                    <div class="card-body">
                        @if($sidangPerluDinilai->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Mahasiswa</th>
                                            <th>Jenis Sidang</th>
                                            <th>Judul</th>
                                            <th>Status Nilai</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($sidangPerluDinilai as $jadwal)
                                            @php
                                                $sidang = $jadwal->sidangRegistration;
                                                $sudahDinilai = $sidang->penilaianSidang->where('penguji_id', $user->id)->first();
                                            @endphp
                                            <tr>
                                                <td>{{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d M Y') }}<br>
                                                    <small class="text-muted">{{ $jadwal->waktu }}</small>
                                                </td>
                                                <td>
                                                    <strong>{{ $sidang->user->name }}</strong><br>
                                                    <small class="text-muted">{{ $sidang->user->nim }}</small>
                                                </td>
                                                <td>
                                                    @if($sidang->jenis_sidang == 'kerja_praktik')
                                                        <span class="badge bg-primary">Kerja Praktik</span>
                                                    @elseif($sidang->jenis_sidang == 'proposal')
                                                        <span class="badge bg-info">Proposal</span>
                                                    @else
                                                        <span class="badge bg-warning">Skripsi</span>
                                                    @endif
                                                </td>
                                                <td>{{ Str::limit($sidang->judul, 50) }}</td>
                                                <td>
                                                    @if($sudahDinilai && $sudahDinilai->nilai_akhir)
                                                        <span class="badge bg-success">Sudah Dinilai</span><br>
                                                        <small>Nilai: {{ number_format($sudahDinilai->nilai_akhir, 2) }}</small>
                                                    @else
                                                        <span class="badge bg-warning">Belum Dinilai</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ route('penilaian.form', $sidang->id) }}" class="btn btn-sm btn-primary">
                                                        <i class="bi bi-pencil-square me-1"></i>
                                                        {{ $sudahDinilai ? 'Edit Nilai' : 'Beri Nilai' }}
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="bi bi-clipboard-x text-muted" style="font-size: 4rem;"></i>
                                <p class="text-muted mt-3">Tidak ada sidang yang perlu dinilai saat ini</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Mahasiswa Tab -->
            <div class="tab-pane fade" id="mahasiswa">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-people me-2"></i>Daftar Mahasiswa</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>NIM</th>
                                        <th>Nama Mahasiswa</th>
                                        <th>Program Studi</th>
                                        <th>Status Sidang</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($mahasiswa as $mhs)
                                    <tr>
                                        <td>{{ $mhs->nim }}</td>
                                        <td>{{ $mhs->name }}</td>
                                        <td>{{ $mhs->prodi ?? 'Belum diisi' }}</td>
                                        <td>
                                            @php
                                                $kp = $mhs->sidangRegistrations->where('jenis_sidang', 'kerja_praktik')->first();
                                                $proposal = $mhs->sidangRegistrations->where('jenis_sidang', 'proposal')->first();
                                                $skripsi = $mhs->sidangRegistrations->where('jenis_sidang', 'skripsi')->first();
                                                $isComplete = $kp && $proposal && $skripsi;
                                            @endphp
                                            @if($isComplete)
                                                <span class="badge bg-success">Lengkap</span>
                                                <div class="d-flex gap-1 mt-1">
                                                    <span class="badge bg-primary">KP</span>
                                                    <span class="badge bg-info">Proposal</span>
                                                    <span class="badge bg-warning">Skripsi</span>
                                                </div>
                                            @else
                                                <span class="badge bg-secondary">Belum Lengkap</span>
                                                <div class="d-flex gap-1 mt-1">
                                                    @if($kp)
                                                        <span class="badge bg-primary">KP</span>
                                                    @else
                                                        <span class="badge bg-light text-dark">KP</span>
                                                    @endif
                                                    @if($proposal)
                                                        <span class="badge bg-info">Proposal</span>
                                                    @else
                                                        <span class="badge bg-light text-dark">Proposal</span>
                                                    @endif
                                                    @if($skripsi)
                                                        <span class="badge bg-warning">Skripsi</span>
                                                    @else
                                                        <span class="badge bg-light text-dark">Skripsi</span>
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('dosen.detail', $mhs->id) }}" class="btn btn-sm btn-outline-info">
                                                <i class="bi bi-eye me-1"></i>Lihat Detail
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jadwal Tab -->
            <div class="tab-pane fade" id="jadwal">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Jadwal Sidang</h5>
                    </div>
                    <div class="card-body">
                        @if($announcements->count() > 0 || $jadwalFiles->count() > 0)
                            @foreach($announcements as $jadwal)
                            <div class="border rounded p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">{{ $jadwal->title }}</h6>
                                        <p class="mb-2 text-muted small">{{ $jadwal->content }}</p>
                                        <small class="text-muted">{{ $jadwal->created_at->format('d M Y H:i') }}</small>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <button class="btn btn-sm btn-outline-primary" onclick="previewFile('{{ asset('storage/'.$jadwal->file_path) }}', '{{ $jadwal->title }}', '{{ pathinfo($jadwal->file_path, PATHINFO_EXTENSION) }}')">
                                            <i class="bi bi-eye"></i> Lihat
                                        </button>
                                        <a href="{{ asset('storage/'.$jadwal->file_path) }}" download class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-download"></i> Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                            
                            @foreach($jadwalFiles as $jadwal)
                            <div class="border rounded p-3 mb-3" style="border-color: #D2B48C !important;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">📅 {{ $jadwal->title }}</h6>
                                        <p class="mb-2 text-muted small">{{ $jadwal->description ?? 'Jadwal sidang terbaru' }}</p>
                                        <small class="text-muted">{{ $jadwal->created_at->format('d M Y H:i') }}</small>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <button class="btn btn-sm btn-outline-primary" onclick="previewFile('{{ asset('storage/'.$jadwal->file_path) }}', '{{ $jadwal->title }}', '{{ pathinfo($jadwal->file_path, PATHINFO_EXTENSION) }}')">
                                            <i class="bi bi-eye"></i> Lihat
                                        </button>
                                        <a href="{{ asset('storage/'.$jadwal->file_path) }}" download class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-download"></i> Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="text-center py-4">
                                <i class="bi bi-calendar-x text-muted fs-1"></i>
                                <p class="text-muted mt-2">Belum ada jadwal yang diupload</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for File Preview -->
    <div class="modal fade" id="filePreviewModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewTitle">Preview Dokumen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center" id="previewContent">
                    <!-- Content will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button id="downloadBtn" class="btn btn-primary" onclick="downloadCurrentFile()" style="display: none;">
                        <i class="bi bi-download me-1"></i>Download
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        let currentFileUrl = '';
        
        function previewFile(fileUrl, fileName, fileExtension) {
            const modal = new bootstrap.Modal(document.getElementById('filePreviewModal'));
            const previewContent = document.getElementById('previewContent');
            const previewTitle = document.getElementById('previewTitle');
            const downloadBtn = document.getElementById('downloadBtn');
            
            currentFileUrl = fileUrl;
            previewTitle.textContent = fileName;
            downloadBtn.style.display = 'none';
            previewContent.innerHTML = '<div class="text-center py-4"><i class="bi bi-hourglass-split fs-1 text-muted"></i><p class="text-muted mt-2">Memuat file...</p></div>';
            
            modal.show();
            
            const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'tiff'];
            const pdfExtensions = ['pdf'];
            
            if (imageExtensions.includes(fileExtension.toLowerCase())) {
                const img = document.createElement('img');
                img.src = fileUrl;
                img.className = 'img-fluid';
                img.style.maxHeight = '70vh';
                img.style.borderRadius = '8px';
                img.alt = fileName;
                
                img.onload = function() {
                    previewContent.innerHTML = '';
                    previewContent.appendChild(img);
                    downloadBtn.style.display = 'inline-block';
                };
                
                img.onerror = function() {
                    previewContent.innerHTML = '<div class="text-center py-4"><i class="bi bi-exclamation-triangle text-danger fs-1"></i><p class="text-danger mt-2">Gagal memuat gambar</p></div>';
                };
            } else if (pdfExtensions.includes(fileExtension.toLowerCase())) {
                previewContent.innerHTML = `<iframe src="${fileUrl}" style="width: 100%; height: 70vh; border: none; border-radius: 8px;"></iframe>`;
                downloadBtn.style.display = 'inline-block';
            } else {
                previewContent.innerHTML = `
                    <div class="text-center py-5">
                        <i class="bi bi-file-earmark text-secondary" style="font-size: 4rem;"></i>
                        <h5 class="mt-3">File ${fileExtension.toUpperCase()}</h5>
                        <p class="text-muted">File ini tidak dapat ditampilkan di browser.<br>Klik tombol download untuk mengunduh.</p>
                    </div>
                `;
                downloadBtn.style.display = 'inline-block';
            }
        }
        
        function downloadCurrentFile() {
            if (currentFileUrl) {
                const link = document.createElement('a');
                link.href = currentFileUrl;
                link.download = '';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        }
        
        function viewDetail(regId) {
            alert('Detail untuk registrasi ID: ' + regId + ' (Fitur dalam pengembangan)');
        }
        
        function markNotificationsAsRead() {
            fetch('/dosen/notifications/mark-read', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const badge = document.getElementById('notification-badge');
                    if (badge) badge.style.display = 'none';
                }
            })
            .catch(error => console.error('Error:', error));
        }
    </script>
</body>
</html>