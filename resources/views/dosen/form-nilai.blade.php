@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Form Penilaian Sidang</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6><strong>Mahasiswa:</strong> {{ $sidang->user->name }} ({{ $sidang->user->nim }})</h6>
                        <h6><strong>Jenis Sidang:</strong> {{ $sidang->jenis_sidang }}</h6>
                        <h6><strong>Judul:</strong> {{ $sidang->judul }}</h6>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('penilaian.simpan', $sidang->id) }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label">Nilai Presentasi (0-100)</label>
                            <input type="number" name="nilai_presentasi" class="form-control @error('nilai_presentasi') is-invalid @enderror" 
                                   value="{{ old('nilai_presentasi', $penilaian->nilai_presentasi ?? '') }}" 
                                   min="0" max="100" step="0.01" required>
                            @error('nilai_presentasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nilai Materi (0-100)</label>
                            <input type="number" name="nilai_materi" class="form-control @error('nilai_materi') is-invalid @enderror" 
                                   value="{{ old('nilai_materi', $penilaian->nilai_materi ?? '') }}" 
                                   min="0" max="100" step="0.01" required>
                            @error('nilai_materi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nilai Penguasaan (0-100)</label>
                            <input type="number" name="nilai_penguasaan" class="form-control @error('nilai_penguasaan') is-invalid @enderror" 
                                   value="{{ old('nilai_penguasaan', $penilaian->nilai_penguasaan ?? '') }}" 
                                   min="0" max="100" step="0.01" required>
                            @error('nilai_penguasaan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catatan (Opsional)</label>
                            <textarea name="catatan" class="form-control" rows="3">{{ old('catatan', $penilaian->catatan ?? '') }}</textarea>
                        </div>

                        @if($penilaian && $penilaian->nilai_akhir)
                            <div class="alert alert-info">
                                <strong>Nilai Akhir Anda:</strong> {{ number_format($penilaian->nilai_akhir, 2) }}
                            </div>
                        @endif

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('dosen.dashboard') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan Nilai</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Daftar Nilai Penguji Lain -->
            @if($sidang->penilaianSidang->count() > 0)
                <div class="card mt-3">
                    <div class="card-header">
                        <h6 class="mb-0">Status Penilaian</h6>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Penguji</th>
                                    <th>Nilai Akhir</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sidang->penilaianSidang as $nilai)
                                    <tr>
                                        <td>{{ $nilai->penguji->name }}</td>
                                        <td>
                                            @if($nilai->nilai_akhir)
                                                {{ number_format($nilai->nilai_akhir, 2) }}
                                            @else
                                                <span class="text-muted">Belum dinilai</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($nilai->nilai_akhir)
                                                <span class="badge bg-success">Selesai</span>
                                            @else
                                                <span class="badge bg-warning">Menunggu</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        @if($sidang->nilai_akhir)
                            <div class="alert alert-success mt-3">
                                <strong>Nilai Akhir Sidang (Rata-rata):</strong> {{ number_format($sidang->nilai_akhir, 2) }}
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
