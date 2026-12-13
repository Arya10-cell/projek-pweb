<?php

namespace Database\Seeders;

use App\Models\Dokter as DokterModel;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class dokter extends Seeder
{
    /**
     * Setiap dokter punya akun login (role dokter) + satu baris di tabel dokter.
     * Password semua akun dokter: password
     */
    public function run(): void
    {
        $daftar = [
            ['Dr. Budi Santoso', 'dokter@gmail.com', 'Laki-laki', '081234567890', 'Dokter Umum', 'aktif'],
            ['Dr. Siti Aminah', 'siti.dokter@gmail.com', 'Perempuan', '081234567891', 'Dokter Gigi', 'aktif'],
            ['Dr. Andi Wijaya', 'andi.dokter@gmail.com', 'Laki-laki', '081234567892', 'Dokter Anak', 'aktif'],
            ['Dr. Rina Pratiwi', 'rina.dokter@gmail.com', 'Perempuan', '081234567893', 'Dokter Kandungan', 'nonaktif'],
        ];

        foreach ($daftar as [$nama, $email, $jk, $telp, $spesialisasi, $status]) {
            $user = User::create([
                'nama' => $nama,
                'email' => $email,
                'password' => Hash::make('password'),
                'no_telepon' => $telp,
                'jenis_kelamin' => $jk,
                'role' => 'dokter',
            ]);

            DokterModel::create([
                'id_user' => $user->id_user,
                'spesialisasi' => $spesialisasi,
                'status' => $status,
            ]);
        }
    }
}
