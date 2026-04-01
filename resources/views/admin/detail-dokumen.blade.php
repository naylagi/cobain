<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Dokumen - SIPESMA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #ff7e5f 0%, #feb47b 50%, #d2691e 100%); min-height: 100vh; }
        .main-content { background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .header-card { background: linear-gradient(135deg, #ff7e5f 0%, #feb47b 50%, #d2691e 100%); color: white; border-radius: 15px 15px 0 0; }
        .document-card { border: 1px solid #e9ecef; border-radius: 10px; transition: all 0.3s ease; }
        .document-card:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .status-badge { font-size: 0.8rem; padding: 0.4rem 0.8rem; }
        .btn-action { border-radius: 8px; padding: 0.4rem 1rem; font-size: 0.85rem; }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                <div class="main-content">
                    <div class="header-card p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mb-1"><i class="bi bi-file-earmark-text me-2"></i>Detail Dokumen</h4>
                                <p class="mb-0 opacity-75">{{ $registration->user->name }} - {{ $registration->user->nim }}</p>
                            </div>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-light">
                                <i class="bi bi-arrow-left me-1"></i>Kembali
                            </a>
                        </div>
                    </div>

                    <div class="p-4">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card border-0 bg-light">
                                    <div class="card-body">
                                        <h6 class="text-muted mb-2">Informasi Pendaftaran</h6>
                                        <p class="mb-1"><strong>Jenis Sidang:</strong> {{ strtoupper($registration->jenis_sidang) }}</p>
                                        <p class="mb-1"><strong>Tanggal Daftar:</strong> {{ $registration->created_at->format('d/m/Y H:i') }}</p>
                                        <p class="mb-0"><strong>Status:</strong> 
                                            <span class="badge bg-{{ $registration->status == 'pending' ? 'warning' : ($registration->status == 'approved' ? 'success' : 'danger') }}">
                                                {{ ucfirst($registration->status) }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @php
                            $documentsByType = [
                                'kerja_praktik' => [
                                    'Surat Permohonan Seminar KP',
                                    'Surat Selesai Bimbingan',
                                    'Penilaian Perusahaan',
                                    'Draft Laporan KP',
                                    'Kartu Bimbingan KP',
                                    'Surat Bebas Keuangan'
                                ],
                                'proposal' => [
                                    'Surat Permohonan Seminar Proposal Skripsi',
                                    'Surat Keterangan Selesai Bimbingan',
                                    'Draft Laporan Proposal',
                                    'Surat Bebas Kewajiban Keuangan'
                                ],
                                'skripsi' => [
                                    'Transkrip Nilai',
                                    'Sertifikat KP',
                                    'Surat Permohonan Sidang Skripsi',
                                    'Surat Selesai Bimbingan',
                                    'Draft Skripsi Lengkap',
                                    'Surat Bebas Keuangan'
                                ]
                            ];
                            
                            $requiredDocs = $documentsByType[$registration->jenis_sidang] ?? [];
                        @endphp

                        <div class="card border-0">
                            <div class="card-header bg-light">
                                <h5 class="mb-0"><i class="bi bi-files me-2"></i>Dokumen {{ strtoupper($registration->jenis_sidang) }}</h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>No</th>
                                                <th>Nama Dokumen</th>
                                                <th>Status</th>
                                                <th>File</th>
                                                <th>Catatan Admin</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($requiredDocs as $index => $docName)
                                                @php
                                                    $document = $registration->documentVerifications->where('document_name', $docName)->first();
                                                @endphp
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>
                                                        <strong>{{ $docName }}</strong>
                                                    </td>
                                                    <td>
                                                        @if($document)
                                                            <span class="badge status-badge bg-{{ $document->status == 'approved' ? 'success' : ($document->status == 'rejected' ? 'danger' : 'warning') }}">
                                                                {{ ucfirst($document->status) }}
                                                            </span>
                                                        @else
                                                            <span class="badge status-badge bg-secondary">Belum Upload</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($document && $document->file_path)
                                                            <a href="{{ asset('storage/'.$document->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                                <i class="bi bi-eye me-1"></i>Lihat
                                                            </a>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($document && $document->admin_notes)
                                                            <small class="text-muted">{{ $document->admin_notes }}</small>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($document && $document->file_path)
                                                            @if($document->status == 'pending')
                                                                <button class="btn btn-sm btn-success btn-action me-1" onclick="updateStatus({{ $document->id }}, 'approved')">
                                                                    <i class="bi bi-check-lg"></i>
                                                                </button>
                                                                <button class="btn btn-sm btn-danger btn-action" onclick="updateStatus({{ $document->id }}, 'rejected')">
                                                                    <i class="bi bi-x-lg"></i>
                                                                </button>
                                                            @elseif($document->status == 'approved')
                                                                <button class="btn btn-sm btn-warning btn-action" onclick="updateStatus({{ $document->id }}, 'pending')">
                                                                    <i class="bi bi-arrow-clockwise"></i>
                                                                </button>
                                                            @elseif($document->status == 'rejected')
                                                                <button class="btn btn-sm btn-success btn-action me-1" onclick="updateStatus({{ $document->id }}, 'approved')">
                                                                    <i class="bi bi-check-lg"></i>
                                                                </button>
                                                                <button class="btn btn-sm btn-warning btn-action" onclick="updateStatus({{ $document->id }}, 'pending')">
                                                                    <i class="bi bi-arrow-clockwise"></i>
                                                                </button>
                                                            @endif
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Review -->
    <div class="modal fade" id="reviewModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Review Dokumen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="reviewForm">
                        <input type="hidden" id="documentId">
                        <input type="hidden" id="documentStatus">
                        <div class="mb-3">
                            <label class="form-label">Catatan (Opsional)</label>
                            <textarea class="form-control" id="reviewNotes" rows="3" placeholder="Berikan catatan untuk mahasiswa..."></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" onclick="submitReview()">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateStatus(documentId, status) {
            document.getElementById('documentId').value = documentId;
            document.getElementById('documentStatus').value = status;
            document.getElementById('reviewNotes').value = '';
            
            const modal = new bootstrap.Modal(document.getElementById('reviewModal'));
            modal.show();
        }

        function submitReview() {
            const documentId = document.getElementById('documentId').value;
            const status = document.getElementById('documentStatus').value;
            const notes = document.getElementById('reviewNotes').value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch(`/admin/document/${documentId}/update`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    status: status,
                    notes: notes
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('reviewModal'));
                    modal.hide();
                    location.reload();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat memproses review');
            });
        }
    </script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</body>
</html>