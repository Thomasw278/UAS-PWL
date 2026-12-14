<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiPeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $statusFilter = $request->query('status');

        $data = TransaksiPeminjaman::with(['user', 'peralatan'])
            ->when($user->role === 'anggota', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->when($statusFilter, function ($query) use ($statusFilter) {
                $query->where('status', $statusFilter);
            })
            ->orderBy('tanggal_pinjam', 'desc')
            ->get();

        return view('transaksi.index', compact('data', 'statusFilter'));
    }

    public function create()
    {
        $anggotaList = User::where('role', 'anggota')->orderBy('name')->get();
        $peralatanList = Peralatan::where('stok', '>', 0)->orderBy('nama_alat')->get();
        return view('transaksi.create', compact('anggotaList', 'peralatanList'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'user_id' => [$user->role === 'admin' ? 'required' : 'nullable', 'exists:users,id'],
            'peralatan_id' => ['required', 'exists:peralatan,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_pinjam' => ['required', 'date'],
        ]);

        // Anggota tambah sesuai id user
        if ($user->role === 'anggota') {
            $validated['user_id'] = $user->id;
        }

        $validated['status'] = 'dipinjam';
        $validated['tanggal_kembali'] = null;

        DB::transaction(function () use ($validated) {
            $this->kurangiStok($validated['peralatan_id'], $validated['jumlah']);
            TransaksiPeminjaman::create($validated);
        });

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi peminjaman berhasil ditambahkan.');
    }

    public function edit(TransaksiPeminjaman $transaksi)
    {
        $user = auth()->user();

        if ($user->role === 'anggota' && $transaksi->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak mengubah transaksi ini.');
        }

        $anggotaList = User::where('role', 'anggota')->orderBy('name')->get();
        $peralatanList = Peralatan::orderBy('nama_alat')->get();
        return view('transaksi.edit', compact('transaksi', 'anggotaList', 'peralatanList'));
    }

    public function update(Request $request, TransaksiPeminjaman $transaksi)
    {
        $user = auth()->user();

        if ($user->role === 'anggota' && $transaksi->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak mengubah transaksi ini.');
        }

        if ($user->role === 'admin') {
            $validated = $request->validate([
                'user_id' => ['required', 'exists:users,id'],
                'peralatan_id' => ['required', 'exists:peralatan,id'],
                'jumlah' => ['required', 'integer', 'min:1'],
                'tanggal_pinjam' => ['required', 'date'],
                'tanggal_kembali' => ['nullable', 'date', 'after_or_equal:tanggal_pinjam'],
                'status' => ['required', 'in:dipinjam,dikembalikan'],
            ]);
        } else {
            $validated = $request->validate([
                'status' => ['required', 'in:dipinjam,dikembalikan'],
            ]);
        }

        $baru = array_merge($transaksi->only(['peralatan_id', 'jumlah', 'tanggal_kembali']), $validated);

        if ($baru['status'] === 'dikembalikan' && empty($baru['tanggal_kembali'])) {
            $validated['tanggal_kembali'] = now()->toDateString();
        }
        if ($baru['status'] === 'dipinjam') {
            $validated['tanggal_kembali'] = null;
        }

        DB::transaction(function () use ($transaksi, $baru, $validated) {
            if ($transaksi->status === 'dipinjam') {
                $this->tambahStok($transaksi->peralatan_id, $transaksi->jumlah);
            }
            if ($baru['status'] === 'dipinjam') {
                $this->kurangiStok($baru['peralatan_id'], $baru['jumlah']);
            }

            $transaksi->update($validated);
        });

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi peminjaman berhasil diperbarui.');
    }

    public function destroy(TransaksiPeminjaman $transaksi)
    {
        DB::transaction(function () use ($transaksi) {
            if ($transaksi->status === 'dipinjam') {
                $this->tambahStok($transaksi->peralatan_id, $transaksi->jumlah);
            }

            $transaksi->delete();
        });

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi peminjaman berhasil dihapus.');
    }

    public function pdf(Request $request)
    {
        $user = auth()->user();
        $statusFilter = $request->query('status');

        $transaksi = TransaksiPeminjaman::with(['user', 'peralatan'])
            ->when($user->role === 'anggota', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->when($statusFilter, function ($query) use ($statusFilter) {
                $query->where('status', $statusFilter);
            })
            ->orderBy('tanggal_pinjam', 'desc')
            ->get();

        $pdf = Pdf::loadView('transaksi.pdf', compact('transaksi', 'user', 'statusFilter'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('Laporan_Peminjaman_' . now()->format('Ymd_His') . '.pdf');
    }

    private function kurangiStok(int $peralatanId, int $jumlah): void
    {
        $peralatan = Peralatan::lockForUpdate()->findOrFail($peralatanId);

        if ($peralatan->stok < $jumlah) {
            throw ValidationException::withMessages([
                'jumlah' => "Stok {$peralatan->nama_alat} tidak mencukupi (tersisa {$peralatan->stok}).",
            ]);
        }

        $peralatan->decrement('stok', $jumlah);
    }

    private function tambahStok(int $peralatanId, int $jumlah): void
    {
        Peralatan::lockForUpdate()->findOrFail($peralatanId)->increment('stok', $jumlah);
    }
}
