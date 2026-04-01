<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mahasiswa - SIPESMA</title>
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
            <a class="navbar-brand fw-bold" href="{{ route('dosen.dashboard') }}">
                <i class="bi bi-mortarboard-fill me-2"></i>SIPESMA - Detail Mahasiswa
            </a>
            <a href="{{ route('dosen.dashboard') }}" class="btn btn-light">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Mahasiswa Info -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card" style="background: linear-gradient(135deg, #A0522D 0%, #D2B48C 100%); color: white;">
                    <div class="card-body">
                        <h3>{{ $mahasiswa->name }}</h3>
                        <p class="mb-0">NIM: {{ $mahasiswa->nim }} | {{ $mahasiswa->prodi ?? 'Program Studi belum diisi' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row mb-4">
            <div class="col-lg-4 mb-3">
                <div class="card h-100 text-center" style="cursor: pointer; transition: all 0.2s ease;" onclick="showDetail('kp')" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'">
                    <div class="card-body">
                        <div class="icon-wrapper mx-auto mb-3" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: rgba(160, 82, 45, 0.1);">
                            <i class="bi bi-briefcase" style="font-size: 2rem; color: #A0522D;"></i>
                        </div>
                        <h5 class="mb-2" style="color: #A0522D;">Kerja Praktik</h5>
                        @if($kpData)
                            <span class="badge bg-success mb-2">Ada Data</span>
                            <p class="text-muted small mb-0">{{ Str::limit($kpData->judul, 40) }}</p>
                        @else
                            <span class="badge bg-secondary mb-2">Belum Ada Data</span>
                            <p class="text-muted small mb-0">Mahasiswa belum mendaftar KP</p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-3">
                <div class="card h-100 text-center" style="cursor: pointer; transition: all 0.2s ease;" onclick="showDetail('proposal')" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'">
                    <div class="card-body">
                        <div class="icon-wrapper mx-auto mb-3" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: rgba(210, 180, 140, 0.3);">
                            <i class="bi bi-file-text" style="font-size: 2rem; color: #D2B48C;"></i>
                        </div>
                        <h5 class="mb-2" style="color: #D2B48C;">Proposal</h5>
                        @if($proposalData)
                            <span class="badge bg-success mb-2">Ada Data</span>
                            <p class="text-muted small mb-0">{{ Str::limit($proposalData->judul, 40) }}</p>
                        @else
                            <span class="badge bg-secondary mb-2">Belum Ada Data</span>
                            <p class="text-muted small mb-0">Mahasiswa belum mendaftar Proposal</p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-3">
                <div class="card h-100 text-center" style="cursor: pointer; transition: all 0.2s ease;" onclick="showDetail('skripsi')" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'">
                    <div class="card-body">
                        <div class="icon-wrapper mx-auto mb-3" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: rgba(245, 222, 179, 0.5);">
                            <i class="bi bi-book" style="font-size: 2rem; color: #CD853F;"></i>
                        </div>
                        <h5 class="mb-2" style="color: #CD853F;">Skripsi</h5>
                        @if($skripsiData)
                            <span class="badge bg-success mb-2">Ada Data</span>
                            <p class="text-muted small mb-0">{{ Str::limit($skripsiData->judul, 40) }}</p>
                        @else
                            <span class="badge bg-secondary mb-2">Belum Ada Data</span>
                            <p class="text-muted small mb-0">Mahasiswa belum mendaftar Skripsi</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Content -->
        <div id="kp-detail" class="detail-section" style="display: {{ $kpData ? 'block' : ($proposalData ? 'none' : ($skripsiData ? 'none' : 'block')) }};">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-briefcase me-2"></i>Data Kerja Praktik</h5>
                </div>
                <div class="card-body">
                    @if($kpData)
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <p><strong>Judul:</strong> {{ $kpData->judul }}</p>
                                <p><strong>Dosen Pembimbing:</strong> {{ $kpData->dosen_pembimbing }}</p>
                                <p><strong>Status:</strong> 
                                    @if($kpData->status == 'menunggu')
                                        <span class="badge bg-warning">Menunggu</span>
                                    @elseif($kpData->status == 'diterima')
                                        <span class="badge bg-success">Diterima</span>
                                    @else
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Tempat KP:</strong> {{ $kpData->tempat_kp ?? 'Belum diisi' }}</p>
                                <p><strong>Durasi:</strong> {{ $kpData->durasi ?? 'Belum diisi' }}</p>
                                <p><strong>Tanggal Daftar:</strong> {{ $kpData->created_at->format('d M Y') }}</p>
                            </div>
                        </div>
                        
                        <h6>Dokumen KP</h6>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Dokumen</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($kpData->documentVerifications as $doc)
                                    <tr>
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
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" onclick="previewFile('{{ route('file.show', str_replace('/', '_', $doc->file_path)) }}', '{{ $doc->document_name }}', '{{ pathinfo($doc->file_path, PATHINFO_EXTENSION) }}')">
                                                <i class="bi bi-eye me-1"></i>Lihat
                                            </button>
                                            <a href="{{ route('file.show', str_replace('/', '_', $doc->file_path)) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                                <i class="bi bi-download me-1"></i>Unduh
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-briefcase text-muted" style="font-size: 4rem;"></i>
                            <h5 class="text-muted mt-3">Belum Ada Data KP</h5>
                            <p class="text-muted">Mahasiswa belum mendaftar Kerja Praktik</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div id="proposal-detail" class="detail-section" style="display: {{ !$kpData && $proposalData ? 'block' : 'none' }};">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-file-text me-2"></i>Data Proposal</h5>
                </div>
                <div class="card-body">
                    @if($proposalData)
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <p><strong>Judul:</strong> {{ $proposalData->judul }}</p>
                                <p><strong>Dosen Pembimbing:</strong> {{ $proposalData->dosen_pembimbing }}</p>
                                <p><strong>Status:</strong> 
                                    @if($proposalData->status == 'menunggu')
                                        <span class="badge bg-warning">Menunggu</span>
                                    @elseif($proposalData->status == 'diterima')
                                        <span class="badge bg-success">Diterima</span>
                                    @else
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Bidang Penelitian:</strong> {{ $proposalData->bidang_penelitian ?? 'Belum diisi' }}</p>
                                <p><strong>Tanggal Daftar:</strong> {{ $proposalData->created_at->format('d M Y') }}</p>
                            </div>
                        </div>
                        
                        <h6>Dokumen Proposal</h6>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Dokumen</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($proposalData->documentVerifications as $doc)
                                    <tr>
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
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" onclick="previewFile('{{ route('file.show', str_replace('/', '_', $doc->file_path)) }}', '{{ $doc->document_name }}', '{{ pathinfo($doc->file_path, PATHINFO_EXTENSION) }}')">
                                                <i class="bi bi-eye me-1"></i>Lihat
                                            </button>
                                            <a href="{{ route('file.show', str_replace('/', '_', $doc->file_path)) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                                <i class="bi bi-download me-1"></i>Unduh
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-file-text text-muted" style="font-size: 4rem;"></i>
                            <h5 class="text-muted mt-3">Belum Ada Data Proposal</h5>
                            <p class="text-muted">Mahasiswa belum mendaftar Proposal</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div id="skripsi-detail" class="detail-section" style="display: {{ !$kpData && !$proposalData && $skripsiData ? 'block' : 'none' }};">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-book me-2"></i>Data Skripsi</h5>
                </div>
                <div class="card-body">
                    @if($skripsiData)
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <p><strong>Judul:</strong> {{ $skripsiData->judul }}</p>
                                <p><strong>Dosen Pembimbing 1:</strong> {{ $skripsiData->dosen_pembimbing }}</p>
                                <p><strong>Status:</strong> 
                                    @if($skripsiData->status == 'menunggu')
                                        <span class="badge bg-warning">Menunggu</span>
                                    @elseif($skripsiData->status == 'diterima')
                                        <span class="badge bg-success">Diterima</span>
                                    @else
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Dosen Pembimbing 2:</strong> {{ $skripsiData->dosen_pembimbing_2 ?? 'Tidak ada' }}</p>
                                <p><strong>Progress:</strong> {{ $skripsiData->progress ?? 'Dalam pengerjaan' }}</p>
                                <p><strong>Tanggal Daftar:</strong> {{ $skripsiData->created_at->format('d M Y') }}</p>
                            </div>
                        </div>
                        
                        <h6>Dokumen Skripsi</h6>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Dokumen</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($skripsiData->documentVerifications as $doc)
                                    <tr>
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
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" onclick="previewFile('{{ route('file.show', str_replace('/', '_', $doc->file_path)) }}', '{{ $doc->document_name }}', '{{ pathinfo($doc->file_path, PATHINFO_EXTENSION) }}')">
                                                <i class="bi bi-eye me-1"></i>Lihat
                                            </button>
                                            <a href="{{ route('file.show', str_replace('/', '_', $doc->file_path)) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                                <i class="bi bi-download me-1"></i>Unduh
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-book text-muted" style="font-size: 4rem;"></i>
                            <h5 class="text-muted mt-3">Belum Ada Data Skripsi</h5>
                            <p class="text-muted">Mahasiswa belum mendaftar Skripsi</p>
                        </div>
                    @endif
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
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showDetail(section) {
            // Hide all detail sections
            document.querySelectorAll('.detail-section').forEach(el => el.style.display = 'none');
            
            // Show selected section
            document.getElementById(section + '-detail').style.display = 'block';
        }
        
        function previewFile(fileUrl, fileName, fileExtension) {
            const modal = new bootstrap.Modal(document.getElementById('filePreviewModal'));
            const previewContent = document.getElementById('previewContent');
            const previewTitle = document.getElementById('previewTitle');
            
            previewTitle.textContent = fileName;
            previewContent.innerHTML = '<div class="text-center py-4"><i class="bi bi-hourglass-split fs-1 text-muted"></i><p class="text-muted mt-2">Memuat file...</p></div>';
            
            modal.show();
            
            const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'tiff'];
            const pdfExtensions = ['pdf'];
            
            if (imageExtensions.includes(fileExtension.toLowerCase())) {
                const img = new Image();
                img.onload = function() {
                    previewContent.innerHTML = `<img src="${fileUrl}" class="img-fluid" style="max-height: 70vh; border-radius: 8px;" alt="${fileName}">`;
                };
                img.onerror = function() {
                    previewContent.innerHTML = '<div class="text-center py-4"><i class="bi bi-exclamation-triangle text-danger fs-1"></i><p class="text-danger mt-2">Gagal memuat gambar</p></div>';
                };
                img.src = fileUrl;
            } else if (pdfExtensions.includes(fileExtension.toLowerCase())) {
                previewContent.innerHTML = `<iframe src="${fileUrl}" style="width: 100%; height: 70vh; border: none; border-radius: 8px;"></iframe>`;
            } else {
                previewContent.innerHTML = `
                    <div class="text-center py-5">
                        <i class="bi bi-file-earmark text-secondary" style="font-size: 4rem;"></i>
                        <h5 class="mt-3">File ${fileExtension.toUpperCase()}</h5>
                        <p class="text-muted">File ini tidak dapat ditampilkan di browser.<br>Klik tombol download untuk mengunduh.</p>
                        <a href="${fileUrl}" target="_blank" class="btn btn-primary">Download File</a>
                    </div>
                `;
            }
        }
    </script>
</body>
</html>