<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        // 1 data contoh
        Barang::firstOrCreate(
            ['kode_barang' => 'BRG-00001'],
            [
                'kategori_id' => 1,
                'nama_barang' => 'Komputer Desktop',
                'tahun_pengadaan' => 2024,
                'jumlah' => 10,
                'lokasi' => 'Laboratorium Komputer',
            ]
        );

        // Melengkapi data sampai 21 baris
        $sisaData = 21 - Barang::count();

        if ($sisaData > 0) {
            Barang::factory($sisaData)->create();
        }
    }
}