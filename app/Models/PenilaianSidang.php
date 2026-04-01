<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenilaianSidang extends Model
{
    protected $table = 'penilaian_sidang';
    
    protected $fillable = [
        'sidang_registration_id',
        'penguji_id',
        'posisi_penguji',
        'nilai_presentasi',
        'nilai_materi',
        'nilai_penguasaan',
        'nilai_akhir',
        'catatan'
    ];

    public function sidangRegistration()
    {
        return $this->belongsTo(SidangRegistration::class);
    }

    public function penguji()
    {
        return $this->belongsTo(User::class, 'penguji_id');
    }

    // Hitung nilai akhir dari komponen nilai
    public function hitungNilaiAkhir()
    {
        if ($this->nilai_presentasi && $this->nilai_materi && $this->nilai_penguasaan) {
            $this->nilai_akhir = ($this->nilai_presentasi + $this->nilai_materi + $this->nilai_penguasaan) / 3;
            $this->save();
        }
    }
}
