<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $siswas = [
            [
                'nis' => '2021001',
                'nama' => 'Ahmad Rizki',
                'email' => 'ahmad.rizki@email.com',
                'kelas' => '10A',
                'jenis_kelamin' => 'Laki-laki'
            ],
            [
                'nis' => '2021002',
                'nama' => 'Siti Nurhaliza',
                'email' => 'siti.nurhaliza@email.com',
                'kelas' => '10A',
                'jenis_kelamin' => 'Perempuan'
            ],
            [
                'nis' => '2021003',
                'nama' => 'Budi Santoso',
                'email' => 'budi.santoso@email.com',
                'kelas' => '10B',
                'jenis_kelamin' => 'Laki-laki'
            ],
            [
                'nis' => '2021004',
                'nama' => 'Papoy',
                'email' => 'papoy@email.com',
                'kelas' => '10B',
                'jenis_kelamin' => 'Laki-laki'
            ],
            [
                'nis' => '2021005',
                'nama' => 'Alg',
                'email' => 'alg@email.com',
                'kelas' => '10B',
                'jenis_kelamin' => 'Perempuan'
            ],
            [
                'nis' => '2021006',
                'nama' => 'Nina Putri',
                'email' => 'nina.putri@email.com',
                'kelas' => '10C',
                'jenis_kelamin' => 'Perempuan'
            ],
            [
                'nis' => '2021007',
                'nama' => 'Doni Kurniawan',
                'email' => 'doni.kurniawan@email.com',
                'kelas' => '10C',
                'jenis_kelamin' => 'Laki-laki'
            ],
            [
                'nis' => '2021008',
                'nama' => 'Lia Marlina',
                'email' => 'lia.marlina@email.com',
                'kelas' => '10D',
                'jenis_kelamin' => 'Perempuan'
            ],
            [
                'nis' => '2021009',
                'nama' => 'Rian Firmansyah',
                'email' => 'rian.firmansyah@email.com',
                'kelas' => '10D',
                'jenis_kelamin' => 'Laki-laki'
            ],
            [
                'nis' => '2021010',
                'nama' => 'Yuni Safitri',
                'email' => 'yuni.safitri@email.com',
                'kelas' => '10E',
                'jenis_kelamin' => 'Perempuan'
            ],
            [
                'nis' => '2021011',
                'nama' => 'Fajar Hidayat',
                'email' => 'fajar.hidayat@email.com',
                'kelas' => '10E',
                'jenis_kelamin' => 'Laki-laki'
            ],
            [
                'nis' => '2021012',
                'nama' => 'Mega Ayu',
                'email' => 'mega.ayu@email.com',
                'kelas' => '10F',
                'jenis_kelamin' => 'Perempuan'
            ],
            [
                'nis' => '2021013',
                'nama' => 'Ilham Saputra',
                'email' => 'ilham.saputra@email.com',
                'kelas' => '10F',
                'jenis_kelamin' => 'Laki-laki',
                'status' => 'tidak aktif'
            ],
            [
                'nis' => '2021014',
                'nama' => 'Desi Ratna',
                'email' => 'desi.ratna@email.com',
                'kelas' => '10G',
                'jenis_kelamin' => 'Perempuan'
            ],
            [
                'nis' => '2021015',
                'nama' => 'Tomi Wijaya',
                'email' => 'tomi.wijaya@email.com',
                'kelas' => '10G',
                'jenis_kelamin' => 'Laki-laki'
            ],
            [
                'nis' => '2021016',
                'nama' => 'Salsa Bilqis',
                'email' => 'salsa.bilqis@email.com',
                'kelas' => '10H',
                'jenis_kelamin' => 'Perempuan',
                'status' => 'tidak aktif'
            ],
            [
                'nis' => '2021017',
                'nama' => 'Raka Pratama',
                'email' => 'raka.pratama@email.com',
                'kelas' => '10H',
                'jenis_kelamin' => 'Laki-laki'
            ],
            [
                'nis' => '2021018',
                'nama' => 'Anisa Larasati',
                'email' => 'anisa.larasati@email.com',
                'kelas' => '10I',
                'jenis_kelamin' => 'Perempuan',
                'status' => 'tidak aktif'
            ],
            [
                'nis' => '2021019',
                'nama' => 'Eko Supriyanto',
                'email' => 'eko.supriyanto@email.com',
                'kelas' => '10I',
                'jenis_kelamin' => 'Laki-laki'
            ],
            [
                'nis' => '2021020',
                'nama' => 'Rani Oktaviani',
                'email' => 'rani.oktaviani@email.com',
                'kelas' => '10J',
                'jenis_kelamin' => 'Perempuan'
            ],
        ];

        foreach ($siswas as $siswa) {
            DB::table('siswas')->insert($siswa);
        }
    }
}
