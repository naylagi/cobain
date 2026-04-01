<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PenilaianSidang;
use App\Models\SidangRegistration;
use Illuminate\Support\Facades\Auth;

class PenilaianController extends Controller
{
    // Form input nilai untuk penguji
    public function formNilai($sidangId)
    {
        $sidang = SidangRegistration::with(['user', 'penilaianSidang.penguji'])->findOrFail($sidangId);
        $pengujiId = Auth::id();
        
        // Cek apakah penguji sudah memberi nilai
        $penilaian = PenilaianSidang::where('sidang_registration_id', $sidangId)
            ->where('penguji_id', $pengujiId)
            ->first();
        
        return view('dosen.form-nilai', compact('sidang', 'penilaian'));
    }

    // Simpan atau update nilai
    public function simpanNilai(Request $request, $sidangId)
    {
        $request->validate([
            'nilai_presentasi' => 'required|numeric|min:0|max:100',
            'nilai_materi' => 'required|numeric|min:0|max:100',
            'nilai_penguasaan' => 'required|numeric|min:0|max:100',
            'catatan' => 'nullable|string'
        ]);

        $pengujiId = Auth::id();
        
        // Cari atau buat penilaian
        $penilaian = PenilaianSidang::updateOrCreate(
            [
                'sidang_registration_id' => $sidangId,
                'penguji_id' => $pengujiId
            ],
            [
                'nilai_presentasi' => $request->nilai_presentasi,
                'nilai_materi' => $request->nilai_materi,
                'nilai_penguasaan' => $request->nilai_penguasaan,
                'catatan' => $request->catatan
            ]
        );

        // Hitung nilai akhir penguji
        $penilaian->hitungNilaiAkhir();

        // Hitung nilai akhir sidang (rata-rata semua penguji)
        $sidang = SidangRegistration::find($sidangId);
        $sidang->hitungNilaiAkhir();

        return redirect()->back()->with('success', 'Nilai berhasil disimpan');
    }

    // Lihat detail nilai (untuk admin/mahasiswa)
    public function detailNilai($sidangId)
    {
        $sidang = SidangRegistration::with(['user', 'penilaianSidang.penguji'])->findOrFail($sidangId);
        
        return view('nilai.detail', compact('sidang'));
    }
}
