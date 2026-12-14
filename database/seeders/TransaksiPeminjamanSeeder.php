<?php

namespace Database\Seeders;

use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use App\Models\User;
use Illuminate\Database\Seeder;

class TransaksiPeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        $pakeko = User::where('email', 'pakeko@ukdw.ac.id')->first();
        $wisnu = User::where('email', 'wisnu@ukdw.ac.id')->first();

        $transaksi = [
            [
                'user_id' => $pakeko->id,
                'peralatan_id' => Peralatan::where('kode_alat', 'LAB-001')->value('id'),
                'jumlah' => 2,
                'tanggal_pinjam' => '2026-12-10',
                'tanggal_kembali' => null,
                'status' => 'dipinjam',
            ],
            [
                'user_id' => $pakeko->id,
                'peralatan_id' => Peralatan::where('kode_alat', 'LAB-002')->value('id'),
                'jumlah' => 3,
                'tanggal_pinjam' => '2026-12-05',
                'tanggal_kembali' => '2026-12-08',
                'status' => 'dikembalikan',
            ],
            [
                'user_id' => $wisnu->id,
                'peralatan_id' => Peralatan::where('kode_alat', 'LAB-005')->value('id'),
                'jumlah' => 1,
                'tanggal_pinjam' => '2026-12-12',
                'tanggal_kembali' => null,
                'status' => 'dipinjam',
            ],
        ];

        foreach ($transaksi as $data) {
            $item = TransaksiPeminjaman::firstOrCreate(
                ['user_id' => $data['user_id'], 'peralatan_id' => $data['peralatan_id'], 'tanggal_pinjam' => $data['tanggal_pinjam']], $data);

            if ($item->wasRecentlyCreated && $item->status === 'dipinjam') {
                Peralatan::where('id', $item->peralatan_id)->decrement('stok', $item->jumlah);
            }
        }
    }
}
