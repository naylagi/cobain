<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SIPESMA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; font-family: 'Inter', sans-serif; }
        .navbar { background: linear-gradient(135deg, #A0522D 0%, #D2B48C 50%, #F5DEB3 100%); }
        .card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1); border-radius: 12px; }
        .stats-card { background: white; padding: 24px; transition: transform 0.2s; }
        .stats-card:hover { transform: translateY(-2px); }
        .table th { background: #F5DEB3; color: #8B4513; }
        .btn-action { margin: 2px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-mortarboard-fill me-2"></i>SIPESMA - Admin
            </a>
            <div class="d-flex align-items-center">
                <div class="dropdown me-3">
                    <a class="nav-link dropdown-toggle d-flex align-items-center position-relative text-white" href="#" role="button" data-bs-toggle="dropdown" onclick="markNotificationsAsRead()">
                        <i class="bi bi-bell me-2"></i>
                        <span id="notificationBadge" class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem; {{ isset($notifications) && $notifications->where('is_read', false)->count() > 0 ? '' : 'display: none;' }}">
                            {{ isset($notifications) ? $notifications->where('is_read', false)->count() : 0 }}
                        </span>
                        Notifikasi
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" style="width: 300px;">
                        @if(isset($notifications) && $notifications->count() > 0)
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
                        <span>{{ Auth::user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('admin.profile.edit') }}"><i class="bi bi-person-gear me-2"></i>Edit Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('logout') }}"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stats-card text-center">
                    <i class="bi bi-file-earmark fs-1 text-primary mb-2"></i>
                    <h3 class="text-primary">{{ $totalRegistrations }}</h3>
                    <p class="text-muted">Total Pendaftaran</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card text-center">
                    <i class="bi bi-clock fs-1 text-warning mb-2"></i>
                    <h3 class="text-warning">{{ $pendingAdmin }}</h3>
                    <p class="text-muted">Menunggu Review</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card text-center">
                    <i class="bi bi-check-circle fs-1 text-success mb-2"></i>
                    <h3 class="text-success">{{ $approvedAdmin }}</h3>
                    <p class="text-muted">Disetujui</p>
                </div>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <ul class="nav nav-tabs mb-4">
            <li class="nav-item">
                <a class="nav-link active" href="#verifikasi" data-bs-toggle="tab">
                    <i class="bi bi-check-square me-2"></i>Verifikasi Pendaftaran
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#dokumen" data-bs-toggle="tab">
                    <i class="bi bi-file-check me-2"></i>Review Dokumen
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#users" data-bs-toggle="tab">
                    <i class="bi bi-people me-2"></i>Kelola Users
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#jadwal" data-bs-toggle="tab">
                    <i class="bi bi-calendar me-2"></i>Penjadwalan
                </a>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content">
            <!-- Verifikasi Tab -->
            <div class="tab-pane fade show active" id="verifikasi">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>Daftar Pendaftaran</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>NIM</th>
                                        <th>Nama</th>
                                        <th>Jenis Sidang</th>
                                        <th>Judul</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($registrations as $reg)
                                    <tr>
                                        <td>{{ $reg->user->nim }}</td>
                                        <td>{{ $reg->user->name }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ ucwords(str_replace('_', ' ', $reg->jenis_sidang)) }}</span>
                                        </td>
                                        <td>{{ Str::limit($reg->judul, 30) }}</td>
                                        <td>
                                            @if($reg->status == 'menunggu')
                                                <span class="badge bg-warning">Menunggu</span>
                                            @elseif($reg->status == 'diterima')
                                                <span class="badge bg-success">Diterima</span>
                                            @else
                                                <span class="badge bg-danger">Ditolak</span>
                                            @endif
                                        </td>
                                        <td>{{ $reg->created_at->format('d M Y') }}</td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <a href="{{ route('admin.detail.dokumen', $reg->id) }}" class="btn btn-sm btn-info btn-action">
                                                    <i class="bi bi-eye me-1"></i>Detail
                                                </a>
                                                <button class="btn btn-sm btn-outline-success btn-action" onclick="downloadAllDocuments({{ $reg->id }})">
                                                    <i class="bi bi-download me-1"></i>Unduh
                                                </button>
                                                @if($reg->status == 'menunggu')
                                                    <button class="btn btn-sm btn-success btn-action" onclick="updateStatus({{ $reg->id }}, 'approved')">Setujui</button>
                                                    <button class="btn btn-sm btn-danger btn-action" onclick="updateStatus({{ $reg->id }}, 'rejected')">Tolak</button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dokumen Tab -->
            <div class="tab-pane fade" id="dokumen">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-file-earmark-check me-2"></i>Review Dokumen Mahasiswa</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $documents = \App\Models\DocumentVerification::with(['sidangRegistration.user'])
                                ->orderBy('created_at', 'desc')
                                ->get();
                        @endphp
                        
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Mahasiswa</th>
                                        <th>Jenis Sidang</th>
                                        <th>Dokumen</th>
                                        <th>Status</th>
                                        <th>Tanggal Upload</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($documents->count() > 0)
                                        @foreach($documents as $doc)
                                        <tr>
                                            <td>
                                                <div>
                                                    <strong>{{ $doc->sidangRegistration->user->name }}</strong><br>
                                                    <small class="text-muted">{{ $doc->sidangRegistration->user->nim }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ ucwords(str_replace('_', ' ', $doc->sidangRegistration->jenis_sidang)) }}</span>
                                            </td>
                                            <td>{{ $doc->document_name }}</td>
                                            <td>
                                                @if($doc->status == 'pending')
                                                    <span class="badge bg-warning">⏳ Review</span>
                                                @elseif($doc->status == 'approved')
                                                    <span class="badge bg-success">✅ Diterima</span>
                                                @else
                                                    <span class="badge bg-danger">❌ Ditolak</span>
                                                @endif
                                            </td>
                                            <td>{{ $doc->created_at->format('d M Y H:i') }}</td>
                                            <td>
                                                <div class="d-flex gap-1">
                                                    <button class="btn btn-sm btn-outline-primary" onclick="previewFile('{{ asset('storage/'.$doc->file_path) }}', '{{ $doc->document_name }}', '{{ pathinfo($doc->file_path, PATHINFO_EXTENSION) }}')">
                                                        <i class="bi bi-eye me-1"></i>Lihat
                                                    </button>
                                                    <a href="/file/{{ str_replace('/', '_', $doc->file_path) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                                        <i class="bi bi-download me-1"></i>Unduh
                                                    </a>
                                                    @if($doc->status == 'pending')
                                                        <button class="btn btn-sm btn-success" onclick="updateDocumentStatus({{ $doc->id }}, 'approved', '{{ $doc->document_name }}', '{{ $doc->sidangRegistration->user->name }}')">Setujui</button>
                                                        <button class="btn btn-sm btn-danger" onclick="updateDocumentStatus({{ $doc->id }}, 'rejected', '{{ $doc->document_name }}', '{{ $doc->sidangRegistration->user->name }}')">Tolak</button>
                                                    @elseif($doc->status == 'approved')
                                                        <button class="btn btn-sm btn-warning" onclick="updateDocumentStatus({{ $doc->id }}, 'pending', '{{ $doc->document_name }}', '{{ $doc->sidangRegistration->user->name }}')">Reset</button>
                                                        <button class="btn btn-sm btn-danger" onclick="updateDocumentStatus({{ $doc->id }}, 'rejected', '{{ $doc->document_name }}', '{{ $doc->sidangRegistration->user->name }}')">Tolak</button>
                                                    @elseif($doc->status == 'rejected')
                                                        <button class="btn btn-sm btn-success" onclick="updateDocumentStatus({{ $doc->id }}, 'approved', '{{ $doc->document_name }}', '{{ $doc->sidangRegistration->user->name }}')">Setujui</button>
                                                        <button class="btn btn-sm btn-warning" onclick="updateDocumentStatus({{ $doc->id }}, 'pending', '{{ $doc->document_name }}', '{{ $doc->sidangRegistration->user->name }}')">Reset</button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                                Belum ada dokumen yang diupload
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Users Tab -->
            <div class="tab-pane fade" id="users">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-person-plus me-2"></i>Tambah Mahasiswa</h5>
                            </div>
                            <div class="card-body">
                                <form id="mahasiswaForm" method="POST" action="/admin/create-user">
                                    @csrf
                                    <input type="hidden" name="role" value="mahasiswa">
                                    <div class="mb-3">
                                        <label class="form-label">NIM</label>
                                        <input type="text" class="form-control" name="nim" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap</label>
                                        <input type="text" class="form-control" name="name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <input type="password" class="form-control" name="password" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Tambah Mahasiswa</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-person-badge me-2"></i>Tambah Dosen</h5>
                            </div>
                            <div class="card-body">
                                <form id="dosenForm" method="POST" action="/admin/create-user">
                                    @csrf
                                    <input type="hidden" name="role" value="dosen">
                                    <div class="mb-3">
                                        <label class="form-label">NIP</label>
                                        <input type="text" class="form-control" name="nip" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap</label>
                                        <input type="text" class="form-control" name="name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Fakultas</label>
                                        <select class="form-control" name="fakultas" required>
                                            <option value="">Pilih Fakultas</option>
                                            <option value="IF">Teknik Informatika</option>
                                            <option value="SI">Sistem Informasi</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <input type="password" class="form-control" name="password" required>
                                    </div>
                                    <button type="submit" class="btn btn-success">Tambah Dosen</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-person-gear me-2"></i>Tambah Admin</h5>
                            </div>
                            <div class="card-body">
                                <form id="adminForm" method="POST" action="/admin/create-user">
                                    @csrf
                                    <input type="hidden" name="role" value="admin">
                                    <div class="mb-3">
                                        <label class="form-label">NIP</label>
                                        <input type="text" class="form-control" name="nip" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap</label>
                                        <input type="text" class="form-control" name="name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <input type="password" class="form-control" name="password" required>
                                    </div>
                                    <button type="submit" class="btn btn-warning">Tambah Admin</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-people me-2"></i>Daftar Users</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Role</th>
                                        <th>NIM/NIP</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Tanggal Dibuat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $users = \App\Models\User::orderBy('created_at', 'desc')->get();
                                    @endphp
                                    @foreach($users as $user)
                                    <tr>
                                        <td><span class="badge bg-{{ $user->role == 'admin' ? 'warning' : ($user->role == 'dosen' ? 'success' : 'primary') }}">{{ ucfirst($user->role) }}</span></td>
                                        <td>{{ $user->nim ?? $user->nip ?? '-' }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->created_at->format('d M Y') }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-danger" onclick="deleteUser({{ $user->id }})">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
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
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-upload me-2"></i>Upload Jadwal Sidang (Semua Mahasiswa)</h5>
                            </div>
                            <div class="card-body">
                                <form id="uploadJadwalForm" method="POST" action="{{ route('admin.upload.jadwal') }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label">Judul Jadwal</label>
                                        <input type="text" class="form-control" name="title" placeholder="Contoh: Jadwal Sidang Januari 2024" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">File Jadwal</label>
                                        <input type="file" class="form-control" name="jadwal_file" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.gif,.bmp,.tiff" required>
                                        <small class="text-muted">Format: PDF, Word, Excel, Gambar (Max: 10MB)</small>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Deskripsi (Opsional)</label>
                                        <textarea class="form-control" name="description" rows="3" placeholder="Deskripsi jadwal sidang..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-upload me-2"></i>Upload Jadwal
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <div class="card mt-4">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-person-plus me-2"></i>Buat Jadwal Per Mahasiswa</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="{{ route('admin.jadwal.individual') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label">Pilih Mahasiswa</label>
                                        <select class="form-control" name="mahasiswa_id" required>
                                            <option value="">Pilih Mahasiswa</option>
                                            @php
                                                $mahasiswaList = \App\Models\User::where('role', 'mahasiswa')->orderBy('name')->get();
                                            @endphp
                                            @foreach($mahasiswaList as $mhs)
                                                <option value="{{ $mhs->id }}">{{ $mhs->name }} ({{ $mhs->nim }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Tanggal Sidang</label>
                                        <input type="date" class="form-control" name="tanggal" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Jam Sidang</label>
                                        <input type="time" class="form-control" name="jam" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Ruangan</label>
                                        <select class="form-control" name="ruang" required>
                                            <option value="">Pilih Ruangan</option>
                                            <option value="Lab 1">Lab 1</option>
                                            <option value="Lab 2">Lab 2</option>
                                            <option value="Lab 3">Lab 3</option>
                                            <option value="Lab 4">Lab 4</option>
                                            <option value="Ruang Sidang A">Ruang Sidang A</option>
                                            <option value="Ruang Sidang B">Ruang Sidang B</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Dosen Pembimbing</label>
                                        <select class="form-control" name="dosen_pembimbing">
                                            <option value="">Pilih Dosen (Opsional)</option>
                                            @foreach($dosenList as $dosen)
                                                <option value="{{ $dosen->name }}">{{ $dosen->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-calendar-plus me-2"></i>Buat Jadwal
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Jadwal Terupload</h5>
                            </div>
                            <div class="card-body">
                                @php
                                    $jadwalFiles = \App\Models\JadwalFile::orderBy('created_at', 'desc')->get();
                                @endphp
                                @if($jadwalFiles->count() > 0)
                                    @foreach($jadwalFiles as $jadwal)
                                    <div class="border rounded p-3 mb-3">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1">{{ $jadwal->title }}</h6>
                                                <small class="text-muted">{{ $jadwal->created_at->format('d M Y H:i') }}</small>
                                                @if($jadwal->description)
                                                    <p class="mb-2 mt-1 small">{{ $jadwal->description }}</p>
                                                @endif
                                            </div>
                                            <div class="d-flex gap-1">
                                                <button class="btn btn-sm btn-outline-primary" onclick="previewFile('{{ asset('storage/'.$jadwal->file_path) }}', '{{ $jadwal->title }}', '{{ pathinfo($jadwal->file_path, PATHINFO_EXTENSION) }}')">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <a href="/file/{{ str_replace('/', '_', $jadwal->file_path) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                                    <i class="bi bi-download"></i>
                                                </a>
                                                <button class="btn btn-sm btn-outline-danger" onclick="deleteJadwal({{ $jadwal->id }})">
                                                    <i class="bi bi-trash"></i>
                                                </button>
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
                
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-person-check me-2"></i>Jadwal Mahasiswa Per Individu</h5>
                            </div>
                            <div class="card-body">
                                @php
                                    $jadwalIndividual = \App\Models\JadwalIndividual::with('mahasiswa')->orderBy('created_at', 'desc')->get();
                                @endphp
                                @if($jadwalIndividual->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Mahasiswa</th>
                                                    <th>NIM</th>
                                                    <th>Tanggal</th>
                                                    <th>Jam</th>
                                                    <th>Ruangan</th>
                                                    <th>Dosen Pembimbing</th>
                                                    <th>Dibuat</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($jadwalIndividual as $jadwal)
                                                <tr>
                                                    <td>{{ $jadwal->mahasiswa->name }}</td>
                                                    <td>{{ $jadwal->mahasiswa->nim }}</td>
                                                    <td>{{ $jadwal->tanggal->format('d M Y') }}</td>
                                                    <td>{{ $jadwal->jam }}</td>
                                                    <td>{{ $jadwal->ruang }}</td>
                                                    <td>{{ $jadwal->dosen_pembimbing ?? '-' }}</td>
                                                    <td>{{ $jadwal->created_at->format('d M Y H:i') }}</td>
                                                    <td>
                                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteJadwalIndividual({{ $jadwal->id }})">
                                                            <i class="bi bi-trash"></i> Hapus
                                                        </button>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-4">
                                        <i class="bi bi-person-x text-muted fs-1"></i>
                                        <p class="text-muted mt-2">Belum ada jadwal individual yang dibuat</p>
                                    </div>
                                @endif
                            </div>
                        </div>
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
                    <div class="d-flex align-items-center gap-2">
                        <button id="headerDownloadBtn" class="btn btn-primary btn-sm" onclick="downloadFile()" style="display: none;">
                            <i class="bi bi-download"></i> Download
                        </button>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                </div>
                <div class="modal-body text-center" id="previewContent">
                    <!-- Content will be loaded here -->
                </div>
                <div class="modal-footer" id="downloadSection" style="display: none;">
                    <div class="input-group me-3" style="max-width: 400px;">
                        <span class="input-group-text">Nama File:</span>
                        <input type="text" class="form-control" id="downloadFileName" placeholder="Masukkan nama file...">
                        <button class="btn btn-success" onclick="downloadWithCustomName()">
                            <i class="bi bi-download"></i> Download
                        </button>
                    </div>
                    <button class="btn btn-warning me-2" onclick="saveFileToComputer()">
                        <i class="bi bi-save"></i> Simpan ke Komputer
                    </button>
                    <a id="downloadLink" href="#" target="_blank" class="btn btn-primary me-2">
                        <i class="bi bi-download"></i> Download Asli
                    </a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Document Review -->
    <div class="modal fade" id="documentModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Review Dokumen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="documentForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="documentStatus" name="status">
                        <div class="mb-3">
                            <label class="form-label">Nama Dokumen</label>
                            <input type="text" class="form-control" id="documentName" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mahasiswa</label>
                            <input type="text" class="form-control" id="studentName" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Catatan Review</label>
                            <textarea class="form-control" name="notes" rows="3" placeholder="Berikan catatan untuk mahasiswa..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="statusModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Status Pendaftaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="statusForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="statusValue" name="status">
                        <div class="mb-3">
                            <label class="form-label">Catatan (opsional)</label>
                            <textarea class="form-control" name="keterangan" rows="3" placeholder="Berikan catatan untuk mahasiswa..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentFilePath = '';
        
        function previewFile(fileUrl, fileName, fileExtension) {
            const modal = new bootstrap.Modal(document.getElementById('filePreviewModal'));
            const previewContent = document.getElementById('previewContent');
            const previewTitle = document.getElementById('previewTitle');
            const downloadLink = document.getElementById('downloadLink');
            const downloadFileName = document.getElementById('downloadFileName');
            const downloadSection = document.getElementById('downloadSection');
            
            // Use direct file URL
            currentFilePath = fileUrl.replace('/storage/', '');
            
            previewTitle.textContent = fileName;
            downloadLink.href = fileUrl;
            downloadFileName.value = fileName;
            
            // Hide download section initially
            downloadSection.style.display = 'none';
            document.getElementById('headerDownloadBtn').style.display = 'none';
            
            // Clear previous content
            previewContent.innerHTML = '<div class="text-center py-4"><i class="bi bi-hourglass-split fs-1 text-muted"></i><p class="text-muted mt-2">Memuat file...</p></div>';
            
            // Check file type and display accordingly
            const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'tiff'];
            const pdfExtensions = ['pdf'];
            const docExtensions = ['doc', 'docx', 'wps'];
            
            // Show modal first
            modal.show();
            
            // Load content based on file type
            if (imageExtensions.includes(fileExtension.toLowerCase())) {
                const img = document.createElement('img');
                img.src = fileUrl;
                img.className = 'img-fluid';
                img.style.maxHeight = '70vh';
                img.style.borderRadius = '8px';
                img.style.boxShadow = '0 4px 8px rgba(0,0,0,0.1)';
                img.alt = fileName;
                
                img.onload = function() {
                    previewContent.innerHTML = '';
                    previewContent.appendChild(img);
                    downloadSection.style.display = 'flex';
                    document.getElementById('headerDownloadBtn').style.display = 'block';
                };
                
                img.onerror = function() {
                    previewContent.innerHTML = '<div class="text-center py-4"><i class="bi bi-exclamation-triangle text-danger fs-1"></i><p class="text-danger mt-2">Gagal memuat gambar</p></div>';
                };
            } else if (pdfExtensions.includes(fileExtension.toLowerCase())) {
                previewContent.innerHTML = `<iframe src="${fileUrl}" style="width: 100%; height: 70vh; border: none; border-radius: 8px;" onload="showDownloadSection()"></iframe>`;
            } else if (docExtensions.includes(fileExtension.toLowerCase())) {
                previewContent.innerHTML = `
                    <div class="text-center py-5">
                        <i class="bi bi-file-earmark-word text-primary" style="font-size: 4rem;"></i>
                        <h5 class="mt-3">Dokumen Word</h5>
                        <p class="text-muted">File Word tidak dapat ditampilkan di browser.<br>Klik tombol di bawah untuk download.</p>
                    </div>
                `;
                downloadSection.style.display = 'flex';
                document.getElementById('headerDownloadBtn').style.display = 'block';
            } else {
                previewContent.innerHTML = `
                    <div class="text-center py-5">
                        <i class="bi bi-file-earmark text-secondary" style="font-size: 4rem;"></i>
                        <h5 class="mt-3">File ${fileExtension.toUpperCase()}</h5>
                        <p class="text-muted">File ini tidak dapat ditampilkan di browser.<br>Klik tombol di bawah untuk download.</p>
                    </div>
                `;
                downloadSection.style.display = 'flex';
                document.getElementById('headerDownloadBtn').style.display = 'block';
            }
        }
        
        function showDownloadSection() {
            document.getElementById('downloadSection').style.display = 'flex';
            document.getElementById('headerDownloadBtn').style.display = 'block';
        }
        
        function downloadFile() {
            window.open(document.getElementById('downloadLink').href, '_blank');
        }
        
        function downloadWithCustomName() {
            const customName = document.getElementById('downloadFileName').value.trim();
            if (!customName) {
                alert('Masukkan nama file terlebih dahulu!');
                return;
            }
            
            const downloadUrl = `/download/${currentFilePath}?name=${encodeURIComponent(customName)}`;
            window.open(downloadUrl, '_blank');
        }
        
        function saveFileToComputer() {
            const fileName = document.getElementById('downloadFileName').value.trim() || 'dokumen';
            const secureFileUrl = `/file/${currentFilePath}`;
            
            // Create a temporary link element and trigger download
            fetch(secureFileUrl)
                .then(response => response.blob())
                .then(blob => {
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.style.display = 'none';
                    a.href = url;
                    a.download = fileName;
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(url);
                    document.body.removeChild(a);
                    
                    // Show success message
                    alert(`File "${fileName}" berhasil disimpan ke komputer!`);
                })
                .catch(error => {
                    console.error('Error downloading file:', error);
                    alert('Gagal menyimpan file. Silakan coba lagi.');
                });
        }
        
        function updateStatus(regId, status) {
            document.getElementById('statusForm').action = `/admin/verifikasi/${regId}`;
            document.getElementById('statusValue').value = status;
            new bootstrap.Modal(document.getElementById('statusModal')).show();
        }
        
        function viewDetails(regId) {
            alert('Detail untuk ID: ' + regId);
        }
        
        function updateDocumentStatus(docId, status, docName, studentName) {
            document.getElementById('documentForm').action = `/admin/document/${docId}/update`;
            document.getElementById('documentStatus').value = status;
            document.getElementById('documentName').value = docName;
            document.getElementById('studentName').value = studentName;
            new bootstrap.Modal(document.getElementById('documentModal')).show();
        }
        
        function downloadAllDocuments(regId) {
            window.open(`/admin/download-all/${regId}`, '_blank');
        }
        
        function deleteUser(userId) {
            if (confirm('Apakah Anda yakin ingin menghapus user ini?')) {
                fetch(`/admin/delete-user/${userId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Gagal menghapus user');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan');
                });
            }
        }
        
        function deleteJadwal(jadwalId) {
            if (confirm('Apakah Anda yakin ingin menghapus jadwal ini?')) {
                fetch(`/admin/delete-jadwal/${jadwalId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        alert('Jadwal berhasil dihapus!');
                        location.reload();
                    } else {
                        alert('Gagal menghapus jadwal: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan: ' + error.message);
                });
            }
        }
        
        function deleteJadwalIndividual(jadwalId) {
            if (confirm('Apakah Anda yakin ingin menghapus jadwal individual ini?')) {
                fetch(`/admin/delete-jadwal-individual/${jadwalId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        alert('Jadwal individual berhasil dihapus!');
                        location.reload();
                    } else {
                        alert('Gagal menghapus jadwal: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan: ' + error.message);
                });
            }
        }
    </script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</body>
</html>