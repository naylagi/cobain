<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalIndividual extends Model
{
    use HasFactory;

    protected $table = 'jadwal_individual';
    
    protected $fillable = [
        'mahasiswa_id',
        'tanggal',
        'jam',
        'ruang',
        'dosen_pembimbing',
        'created_by'
    ];

    protected $casts = [
        'tanggal' => 'date'
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}