<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();


        $transaksi = TransaksiPeminjaman::with(['user', 'peralatan'])
            ->when($user->role === 'anggota', function ($query) use ($user) { $query->where('user_id', $user->id);})
            ->get();

        $ringkasan = [
            'total' => $transaksi->count(),
            'dipinjam' => $transaksi->where('status', 'dipinjam')->count(),
            'dikembalikan' => $transaksi->where('status', 'dikembalikan')->count(),
            'jenis_alat' => Peralatan::count(),
            'total_stok' => Peralatan::sum('stok'),
        ];

        $peminjamanAktif = $transaksi->where('status', 'dipinjam')->sortBy('tanggal_pinjam')->take(5);


        $rekapAnggota = collect();
        if ($user->role === 'admin') {
            $rekapAnggota = User::where('role', 'anggota')
                ->withCount([
                    'transaksiPeminjaman',
                    'transaksiPeminjaman as dipinjam_count' => fn ($q) => $q->where('status', 'dipinjam'),
                    'transaksiPeminjaman as dikembalikan_count' => fn ($q) => $q->where('status', 'dikembalikan'),
                ])
                ->orderBy('name')
                ->get();
        }

        return view('dashboard', compact('ringkasan', 'peminjamanAktif', 'rekapAnggota'));
    }
}
