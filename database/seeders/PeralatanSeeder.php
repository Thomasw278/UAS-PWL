<?php

namespace Database\Seeders;

use App\Models\Peralatan;
use Illuminate\Database\Seeder;

class PeralatanSeeder extends Seeder
{
    public function run(): void
    {
        $peralatan = [
            ['kode_alat' => 'LAB-001', 'nama_alat' => 'Mikroskop Binokuler', 'kategori' => 'Optik', 'stok' => 8, 'kondisi' => 'baik'],
            ['kode_alat' => 'LAB-002', 'nama_alat' => 'Multimeter Digital', 'kategori' => 'Elektronika', 'stok' => 15, 'kondisi' => 'baik'],
            ['kode_alat' => 'LAB-003', 'nama_alat' => 'Osiloskop', 'kategori' => 'Elektronika', 'stok' => 4, 'kondisi' => 'rusak_ringan'],
            ['kode_alat' => 'LAB-004', 'nama_alat' => 'Gelas Ukur 250 ml', 'kategori' => 'Kimia', 'stok' => 25, 'kondisi' => 'baik'],
            ['kode_alat' => 'LAB-005', 'nama_alat' => 'Proyektor LCD', 'kategori' => 'Multimedia', 'stok' => 3, 'kondisi' => 'baik'],
        ];

        foreach ($peralatan as $alat) {
            Peralatan::updateOrCreate(['kode_alat' => $alat['kode_alat']],$alat);
        }
    }
}
