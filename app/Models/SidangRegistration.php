<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SidangRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'jenis_sidang',
        'judul',
        'dosen_pembimbing',
        'file_persyaratan',
        'status',
        'keterangan',
        'tempat_kp',
        'durasi',
        'bidang_penelitian',
        'dosen_pembimbing_2',
        'progress',
        'admin_status',
        'pembimbing_status',
        'admin_notes',
        'pembimbing_notes',
        'admin_reviewed_at',
        'pembimbing_reviewed_at',
        'nilai_akhir',
        'status_penilaian'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jadwal()
    {
        return $this->hasOne(JadwalSidang::class);
    }
    
    public function documentVerifications()
    {
        return $this->hasMany(DocumentVerification::class);
    }

    public function penilaianSidang()
    {
        return $this->hasMany(PenilaianSidang::class);
    }

    // Hitung nilai akhir dari semua penguji
    public function hitungNilaiAkhir()
    {
        $penilaian = $this->penilaianSidang;
        
        if ($penilaian->isEmpty()) {
            return null;
        }

        // Cek jumlah penguji sesuai jenis sidang
        $jumlahPengujiDibutuhkan = $this->jenis_sidang === 'Skripsi' ? 3 : 2;
        
        // Hitung rata-rata dari penguji yang sudah memberi nilai
        $nilaiPenguji = $penilaian->whereNotNull('nilai_akhir');
        
        if ($nilaiPenguji->count() === 0) {
            $this->status_penilaian = 'belum_dinilai';
        } elseif ($nilaiPenguji->count() < $jumlahPengujiDibutuhkan) {
            $this->status_penilaian = 'sebagian_dinilai';
        } else {
            $this->status_penilaian = 'selesai_dinilai';
        }

        // Hitung rata-rata nilai
        if ($nilaiPenguji->count() > 0) {
            $this->nilai_akhir = $nilaiPenguji->avg('nilai_akhir');
        }

        $this->save();
        return $this->nilai_akhir;
    }
}