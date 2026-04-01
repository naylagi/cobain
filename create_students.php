<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

$students = [
    ['nim' => '2021001', 'name' => 'Ahmad Rizki Pratama', 'email' => 'ahmad.rizki@student.ac.id'],
    ['nim' => '2021002', 'name' => 'Siti Nurhaliza Putri', 'email' => 'siti.nurhaliza@student.ac.id'],
    ['nim' => '2021003', 'name' => 'Budi Santoso Wijaya', 'email' => 'budi.santoso@student.ac.id'],
    ['nim' => '2021004', 'name' => 'Maya Sari Dewi', 'email' => 'maya.sari@student.ac.id'],
    ['nim' => '2021005', 'name' => 'Andi Firmansyah', 'email' => 'andi.firmansyah@student.ac.id'],
    ['nim' => '2020001', 'name' => 'Dewi Lestari', 'email' => 'dewi.lestari@student.ac.id'],
    ['nim' => '2020002', 'name' => 'Reza Fahlevi', 'email' => 'reza.fahlevi@student.ac.id'],
    ['nim' => '2020003', 'name' => 'Indira Kusuma', 'email' => 'indira.kusuma@student.ac.id'],
    ['nim' => '2019001', 'name' => 'Fajar Nugroho', 'email' => 'fajar.nugroho@student.ac.id'],
    ['nim' => '2019002', 'name' => 'Rina Maharani', 'email' => 'rina.maharani@student.ac.id']
];

foreach ($students as $student) {
    DB::table('users')->insert([
        'nim' => $student['nim'],
        'name' => $student['name'],
        'email' => $student['email'],
        'password' => Hash::make('password123'),
        'role' => 'mahasiswa',
        'created_at' => now(),
        'updated_at' => now()
    ]);
    echo "Created: {$student['name']} (NIM: {$student['nim']})\n";
}

echo "\nTotal: " . count($students) . " mahasiswa created successfully!\n";
echo "Default password: password123\n";
