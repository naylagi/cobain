<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin SIPESMA',
            'email' => 'admin@sipesma.com',
            'nip' => '123456',
            'role' => 'admin',
            'password' => Hash::make('admin123')
        ]);

        // Dosen Pembimbing IF (Teknik Informatika)
        $dosenIF = [
            ['name' => 'Dr. Ahmad Fauzi, M.Kom', 'nip' => '198501001'],
            ['name' => 'Prof. Budi Santoso, Ph.D', 'nip' => '198503003'],
            ['name' => 'Dr. Andi Wijaya, M.T', 'nip' => '198505005'],
            ['name' => 'Dr. Rudi Hartono, M.Kom', 'nip' => '198506006'],
            ['name' => 'Prof. Dr. Hendra Kusuma, M.Sc', 'nip' => '198507007'],
            ['name' => 'Dr. Bambang Suryadi, M.T', 'nip' => '198508008'],
            ['name' => 'Dr. Agus Setiawan, M.Kom', 'nip' => '198509009'],
            ['name' => 'Dr. Dedi Prasetyo, M.T', 'nip' => '198510010']
        ];

        foreach ($dosenIF as $dosen) {
            User::create([
                'name' => $dosen['name'],
                'email' => strtolower(str_replace([' ', '.', ','], ['', '', ''], explode(',', $dosen['name'])[0])) . '@sipesma.com',
                'nip' => $dosen['nip'],
                'fakultas' => 'IF',
                'role' => 'dosen',
                'password' => Hash::make('dosen123')
            ]);
        }

        // Dosen Pembimbing SI (Sistem Informasi)
        $dosenSI = [
            ['name' => 'Dr. Siti Nurhaliza, M.T', 'nip' => '198502002'],
            ['name' => 'Dr. Maya Sari, M.Kom', 'nip' => '198504004'],
            ['name' => 'Dr. Dewi Lestari, M.T', 'nip' => '198511011'],
            ['name' => 'Prof. Dr. Rina Kusuma, M.Sc', 'nip' => '198512012'],
            ['name' => 'Dr. Fitri Handayani, M.Kom', 'nip' => '198513013'],
            ['name' => 'Dr. Indah Permata, M.T', 'nip' => '198514014'],
            ['name' => 'Dr. Ratna Sari, M.Kom', 'nip' => '198515015'],
            ['name' => 'Dr. Wulan Dari, M.T', 'nip' => '198516016']
        ];

        foreach ($dosenSI as $dosen) {
            User::create([
                'name' => $dosen['name'],
                'email' => strtolower(str_replace([' ', '.', ','], ['', '', ''], explode(',', $dosen['name'])[0])) . '@sipesma.com',
                'nip' => $dosen['nip'],
                'fakultas' => 'SI',
                'role' => 'dosen',
                'password' => Hash::make('dosen123')
            ]);
        }

        // Mahasiswa
        $mahasiswa = [
            ['name' => 'Ahmad Rizki Pratama', 'nim' => '2021001', 'fakultas' => 'IF', 'dosen_pembimbing' => '198501001'],
            ['name' => 'Siti Nurhaliza Putri', 'nim' => '2021002', 'fakultas' => 'IF', 'dosen_pembimbing' => '198503003'],
            ['name' => 'Budi Santoso Wijaya', 'nim' => '2021003', 'fakultas' => 'SI', 'dosen_pembimbing' => '198502002'],
            ['name' => 'Maya Sari Dewi', 'nim' => '2021004', 'fakultas' => 'SI', 'dosen_pembimbing' => '198504004'],
            ['name' => 'Andi Firmansyah', 'nim' => '2021005', 'fakultas' => 'IF', 'dosen_pembimbing' => '198505005'],
            ['name' => 'Dewi Lestari', 'nim' => '2020001', 'fakultas' => 'SI', 'dosen_pembimbing' => '198511011'],
            ['name' => 'Reza Fahlevi', 'nim' => '2020002', 'fakultas' => 'IF', 'dosen_pembimbing' => '198506006'],
            ['name' => 'Indira Kusuma', 'nim' => '2020003', 'fakultas' => 'SI', 'dosen_pembimbing' => '198512012'],
            ['name' => 'Fajar Nugroho', 'nim' => '2019001', 'fakultas' => 'IF', 'dosen_pembimbing' => '198507007'],
            ['name' => 'Rina Maharani', 'nim' => '2019002', 'fakultas' => 'SI', 'dosen_pembimbing' => '198513013']
        ];

        foreach ($mahasiswa as $mhs) {
            $dosenPembimbing = User::where('nip', $mhs['dosen_pembimbing'])->first();
            
            User::create([
                'name' => $mhs['name'],
                'email' => strtolower(str_replace(' ', '.', $mhs['name'])) . '@student.sipesma.com',
                'nim' => $mhs['nim'],
                'fakultas' => $mhs['fakultas'],
                'dosen_pembimbing_id' => $dosenPembimbing ? $dosenPembimbing->id : null,
                'prodi' => $mhs['fakultas'] == 'IF' ? 'Teknik Informatika' : 'Sistem Informasi',
                'semester' => 8,
                'no_hp' => '081234567890',
                'role' => 'mahasiswa',
                'password' => Hash::make('password123')
            ]);
        }

        // Sample Announcements
        \App\Models\Announcement::create([
            'title' => 'Pengumuman Jadwal Sidang',
            'content' => 'Jadwal sidang periode ini telah tersedia. Silakan cek jadwal masing-masing di menu sidang.',
            'type' => 'info',
            'is_active' => true
        ]);

        \App\Models\Announcement::create([
            'title' => 'Batas Waktu Pendaftaran',
            'content' => 'Batas waktu pendaftaran sidang adalah tanggal 31 Januari 2026. Pastikan semua berkas sudah lengkap.',
            'type' => 'warning',
            'is_active' => true
        ]);
    }
}