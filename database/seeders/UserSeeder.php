<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('user')->insert([
            [
                'nama' => 'Paijo',
                'email' => 'Paijo@gmail.com',
                'password' => Hash::make('password'),
                'no_telepon' => '081234567890',
                'alamat' => 'Jl.Jawa No. 1',
                'jenis_kelamin' => 'Laki-laki',
                'role' => 'admin',
            ],
            [
                'nama' => 'Athanv',
                'email' => 'Athanv@gmail.com',
                'password' => Hash::make('password'),
                'no_telepon' => '081234567890',
                'alamat' => 'Jl.Jawa No. 2',
                'jenis_kelamin' => 'Laki-laki',
                'role' => 'admin',
            ],
            [
                'nama' => 'Siti',
                'email' => 'pasien@gmail.com',
                'password' => Hash::make('password'),
                'no_telepon' => '081234567899',
                'alamat' => 'Jl.Jawa No. 3',
                'jenis_kelamin' => 'Perempuan',
                'role' => 'pasien',
            ],
        ]);
    }
}
