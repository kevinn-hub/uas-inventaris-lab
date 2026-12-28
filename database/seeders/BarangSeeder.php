<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        Barang::create([
            'kategori_id' => 1,
            'kode_barang' => 'BRG-00001',
            'nama_barang' => 'Komputer Desktop',
            'tahun_pengadaan' => 2024,
            'jumlah' => 10,
            'lokasi' => 'Laboratorium Komputer',
        ]);

        Barang::factory(20)->create();
    }
}
