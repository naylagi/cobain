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
                            <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye me-1"></i>Lihat
                            </a>
                            @if($doc->status == 'pending')
                                <button class="btn btn-sm btn-success" onclick="updateDocumentStatus({{ $doc->id }}, 'approved', '{{ $doc->document_name }}', '{{ $doc->sidangRegistration->user->name }}')">
                                    <i class="bi bi-check me-1"></i>Setujui
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="updateDocumentStatus({{ $doc->id }}, 'rejected', '{{ $doc->document_name }}', '{{ $doc->sidangRegistration->user->name }}')">
                                    <i class="bi bi-x me-1"></i>Tolak
                                </button>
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