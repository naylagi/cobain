<!DOCTYPE html>
<html>
<head>
    <title>Test Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Test Form Pendaftaran</h2>
        
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </div>
        @endif
        
        <form method="POST" action="{{ route('mahasiswa.register.store') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-3">
                <label>Jenis Sidang</label>
                <select name="jenis_sidang" class="form-control" required>
                    <option value="">Pilih</option>
                    <option value="kerja_praktik">KP</option>
                    <option value="proposal">Proposal</option>
                    <option value="skripsi">Skripsi</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label>Judul</label>
                <input type="text" name="judul" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label>Dosen Pembimbing</label>
                <input type="text" class="form-control" value="{{ Auth::user()->dosenPembimbing->name ?? 'Belum ada dosen pembimbing' }}" readonly>
                <input type="hidden" name="dosen_pembimbing" value="{{ Auth::user()->dosenPembimbing->name ?? '' }}">
                <small class="text-muted">Dosen pembimbing tidak dapat diubah. Hubungi admin jika perlu diubah.</small>
            </div>
            
            <div class="mb-3">
                <label>File (Max 5MB)</label>
                <input type="file" name="dokumen" class="form-control" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Submit</button>
            <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>
