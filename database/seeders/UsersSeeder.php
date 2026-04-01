<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run()
    {
        // Admin
        User::updateOrCreate(
            ['nim' => '123456'],
            [
                'name' => 'Administrator',
                'email' => 'admin@sipesma.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'prodi' => 'Sistem Informasi'
            ]
        );

        // Dosen Pembimbing
        $dosens = [
            [
                'nim' => '198501001',
                'name' => 'Dr. Ahmad Fauzi, M.Kom',
                'email' => 'ahmad.fauzi@sipesma.com',
                'password' => Hash::make('dosen123'),
                'role' => 'dosen',
                'prodi' => 'Teknik Informatika'
            ],
            [
                'nim' => '198502002',
                'name' => 'Dr. Siti Nurhaliza, M.T',
                'email' => 'siti.nurhaliza@sipesma.com',
                'password' => Hash::make('dosen123'),
                'role' => 'dosen',
                'prodi' => 'Sistem Informasi'
            ],
            [
                'nim' => '198503003',
                'name' => 'Prof. Budi Santoso, Ph.D',
                'email' => 'budi.santoso@sipesma.com',
                'password' => Hash::make('dosen123'),
                'role' => 'dosen',
                'prodi' => 'Teknik Informatika'
            ]
        ];

        foreach ($dosens as $dosen) {
            User::updateOrCreate(
                ['nim' => $dosen['nim']],
                $dosen
            );
        }

        // Mahasiswa
        $mahasiswas = [
            [
                'nim' => '2021001',
                'name' => 'Ahmad Rizki Pratama',
                'email' => 'ahmad.rizki@student.com',
                'password' => Hash::make('password123'),
                'role' => 'mahasiswa',
                'prodi' => 'Teknik Informatika'
            ],
            [
                'nim' => '2021002',
                'name' => 'Siti Nurhaliza Putri',
                'email' => 'siti.nurhaliza@student.com',
                'password' => Hash::make('password123'),
                'role' => 'mahasiswa',
                'prodi' => 'Sistem Informasi'
            ],
            [
                'nim' => '2021003',
                'name' => 'Budi Santoso Wijaya',
                'email' => 'budi.santoso@student.com',
                'password' => Hash::make('password123'),
                'role' => 'mahasiswa',
                'prodi' => 'Teknik Informatika'
            ],
            [
                'nim' => '2021004',
                'name' => 'Maya Sari Dewi',
                'email' => 'maya.sari@student.com',
                'password' => Hash::make('password123'),
                'role' => 'mahasiswa',
                'prodi' => 'Sistem Informasi'
            ],
            [
                'nim' => '2021005',
                'name' => 'Andi Firmansyah',
                'email' => 'andi.firmansyah@student.com',
                'password' => Hash::make('password123'),
                'role' => 'mahasiswa',
                'prodi' => 'Teknik Informatika'
            ],
            [
                'nim' => '2020001',
                'name' => 'Dewi Lestari',
                'email' => 'dewi.lestari@student.com',
                'password' => Hash::make('password123'),
                'role' => 'mahasiswa',
                'prodi' => 'Sistem Informasi'
            ],
            [
                'nim' => '2020002',
                'name' => 'Reza Fahlevi',
                'email' => 'reza.fahlevi@student.com',
                'password' => Hash::make('password123'),
                'role' => 'mahasiswa',
                'prodi' => 'Teknik Informatika'
            ],
            [
                'nim' => '2020003',
                'name' => 'Indira Kusuma',
                'email' => 'indira.kusuma@student.com',
                'password' => Hash::make('password123'),
                'role' => 'mahasiswa',
                'prodi' => 'Sistem Informasi'
            ],
            [
                'nim' => '2019001',
                'name' => 'Fajar Nugroho',
                'email' => 'fajar.nugroho@student.com',
                'password' => Hash::make('password123'),
                'role' => 'mahasiswa',
                'prodi' => 'Teknik Informatika'
            ],
            [
                'nim' => '2019002',
                'name' => 'Rina Maharani',
                'email' => 'rina.maharani@student.com',
                'password' => Hash::make('password123'),
                'role' => 'mahasiswa',
                'prodi' => 'Sistem Informasi'
            ]
        ];

        foreach ($mahasiswas as $mahasiswa) {
            User::updateOrCreate(
                ['nim' => $mahasiswa['nim']],
                $mahasiswa
            );
        }

        echo "Users created successfully!\n";
        echo "Admin: nim=123456, email=admin@sipesma.com, password=admin123\n";
        echo "Dosen: nim=198501001/198502002/198503003, password=dosen123\n";
        echo "Mahasiswa: nim=2021001-2021005/2020001-2020003/2019001-2019002, password=password123\n";
    }
}
