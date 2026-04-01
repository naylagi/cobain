<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Sidang - SIPESMA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">SIPESMA</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('mahasiswa.dashboard') }}">Dashboard</a>
                <a class="nav-link" href="{{ route('logout') }}">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Pendaftaran Sidang</h2>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('mahasiswa.register.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Jenis Sidang</label>
                        <select class="form-control" name="jenis_sidang" id="jenis_sidang" required>
                            <option value="">Pilih Jenis Sidang</option>
                            <option value="kerja_praktik">Kerja Praktik</option>
                            <option value="proposal">Proposal</option>
                            <option value="skripsi">Skripsi</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" class="form-control" name="judul" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Penguji</label>
                        <input type="text" class="form-control" 
                               value="{{ Auth::user()->dosenPembimbing->name ?? 'Belum diset oleh admin' }}" 
                               readonly style="background-color: #e9ecef; cursor: not-allowed;">
                        <small class="text-muted"><i>Penguji hanya dapat diubah oleh admin.</i></small>
                    </div>

                    <!-- KP Fields -->
                    <div id="kp-fields" style="display:none;">
                        <div class="mb-3">
                            <label class="form-label">Tempat KP</label>
                            <input type="text" class="form-control" name="tempat_kp">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Durasi (bulan)</label>
                            <input type="number" class="form-control" name="durasi">
                        </div>
                    </div>

                    <!-- Proposal Fields -->
                    <div id="proposal-fields" style="display:none;">
                        <div class="mb-3">
                            <label class="form-label">Bidang Penelitian</label>
                            <input type="text" class="form-control" name="bidang_penelitian">
                        </div>
                    </div>

                    <!-- Skripsi Fields -->
                    <div id="skripsi-fields" style="display:none;">
                        <div class="mb-3">
                            <label class="form-label">Progress (%)</label>
                            <input type="number" class="form-control" name="progress" min="0" max="100">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">File Persyaratan (PDF, Word, Gambar - Max 5MB)</label>
                        <input type="file" class="form-control" name="dokumen" 
                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Kirim Pendaftaran</button>
                    <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('jenis_sidang').addEventListener('change', function() {
            document.getElementById('kp-fields').style.display = 'none';
            document.getElementById('proposal-fields').style.display = 'none';
            document.getElementById('skripsi-fields').style.display = 'none';

            if (this.value === 'kerja_praktik') {
                document.getElementById('kp-fields').style.display = 'block';
            } else if (this.value === 'proposal') {
                document.getElementById('proposal-fields').style.display = 'block';
            } else if (this.value === 'skripsi') {
                document.getElementById('skripsi-fields').style.display = 'block';
            }
        });
    </script>
</body>
</html>
