<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Mahasiswa</th>
                <th>Jenis Sidang</th>
                <th>Dokumen</th>
                <th>Status</th>
                <th>Upload Date</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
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
                        <span class="badge bg-warning">⏳ Pending</span>
                    @elseif($doc->status == 'approved')
                        <span class="badge bg-success">✅ Approved</span>
                    @else
                        <span class="badge bg-danger">❌ Rejected</span>
                    @endif
                </td>
                <td>{{ $doc->created_at->format('d M Y H:i') }}</td>
                <td>
                    <button class="btn btn-sm btn-outline-primary me-1" onclick="previewFile('{{ asset('storage/'.$doc->file_path) }}', '{{ $doc->document_name }}', '{{ pathinfo($doc->file_path, PATHINFO_EXTENSION) }}')">
                        <i class="bi bi-eye"></i> Lihat
                    </button>
                    <a href="/file/{{ str_replace('/', '_', $doc->file_path) }}" target="_blank" class="btn btn-sm btn-outline-success me-1">
                        <i class="bi bi-download"></i> Unduh
                    </a>
                    @if($doc->status == 'pending')
                        <button class="btn btn-sm btn-success me-1" onclick="updateDocumentStatus({{ $doc->id }}, 'approved', '{{ $doc->document_name }}', '{{ $doc->sidangRegistration->user->name }}')">
                            <i class="bi bi-check"></i> Setujui
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="updateDocumentStatus({{ $doc->id }}, 'rejected', '{{ $doc->document_name }}', '{{ $doc->sidangRegistration->user->name }}')">
                            <i class="bi bi-x"></i> Tolak
                        </button>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@if($documents->count() == 0)
    <div class="text-center py-4">
        <i class="bi bi-file-earmark text-muted" style="font-size: 3rem;"></i>
        <p class="text-muted mt-2">Belum ada dokumen yang diupload</p>
    </div>
@endif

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

<script>
let currentFilePath = '';

function previewFile(fileUrl, fileName, fileExtension) {
    const modal = new bootstrap.Modal(document.getElementById('filePreviewModal'));
    const previewContent = document.getElementById('previewContent');
    const previewTitle = document.getElementById('previewTitle');
    const downloadLink = document.getElementById('downloadLink');
    const downloadFileName = document.getElementById('downloadFileName');
    const downloadSection = document.getElementById('downloadSection');
    
    // Convert storage URL to file route
    const filePath = fileUrl.replace('/storage/', '');
    const secureFileUrl = `/file/${filePath}`;
    currentFilePath = filePath;
    
    previewTitle.textContent = fileName;
    downloadLink.href = secureFileUrl;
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
        // Display image
        const img = new Image();
        img.onload = function() {
            previewContent.innerHTML = `
                <img src="${secureFileUrl}" class="img-fluid" style="max-height: 70vh; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);" alt="${fileName}">
            `;
            downloadSection.style.display = 'flex';
            document.getElementById('headerDownloadBtn').style.display = 'block';
        };
        img.onerror = function() {
            previewContent.innerHTML = '<div class="text-center py-4"><i class="bi bi-exclamation-triangle text-danger fs-1"></i><p class="text-danger mt-2">Gagal memuat gambar</p></div>';
        };
        img.src = secureFileUrl;
    } else if (pdfExtensions.includes(fileExtension.toLowerCase())) {
        // Display PDF in iframe
        previewContent.innerHTML = `
            <iframe src="${secureFileUrl}" style="width: 100%; height: 70vh; border: none; border-radius: 8px;" onload="showDownloadSection()"></iframe>
        `;
    } else if (docExtensions.includes(fileExtension.toLowerCase())) {
        // For Word documents, show download option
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
        // For other file types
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
    const secureFileUrl = `/file/${currentFilePath}`;
    window.open(secureFileUrl, '_blank');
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
</script>