<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-900">
                    Selamat Datang, <b>{{ auth()->user()->name }}</b>
                    <span class="ms-1 px-2 py-1 text-xs rounded bg-indigo-100 text-indigo-800 uppercase">{{ auth()->user()->role }}</span>
                </p>
                <p class="text-sm text-gray-500 mt-1">
                    @if(auth()->user()->role === 'admin')
                        Ringkasan seluruh transaksi peminjaman peralatan laboratorium.
                    @else
                        Ringkasan peminjaman peralatan milik Anda.
                    @endif
                </p>
            </div>

            {{-- Ringkasan jumlah transaksi & peralatan --}}
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <div class="text-sm text-gray-500">Total Transaksi</div>
                    <div class="text-2xl font-semibold text-gray-800">{{ $ringkasan['total'] }}</div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <div class="text-sm text-gray-500">Dipinjam</div>
                    <div class="text-2xl font-semibold text-yellow-700">{{ $ringkasan['dipinjam'] }}</div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <div class="text-sm text-gray-500">Dikembalikan</div>
                    <div class="text-2xl font-semibold text-green-700">{{ $ringkasan['dikembalikan'] }}</div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <div class="text-sm text-gray-500">Jenis Peralatan</div>
                    <div class="text-2xl font-semibold text-gray-800">{{ $ringkasan['jenis_alat'] }}</div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <div class="text-sm text-gray-500">Total Stok Tersedia</div>
                    <div class="text-2xl font-semibold text-indigo-700">{{ $ringkasan['total_stok'] }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 {{ auth()->user()->role === 'admin' ? 'lg:grid-cols-2' : '' }} gap-6">
                {{-- Peminjaman yang belum dikembalikan --}}
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-semibold text-gray-800">Peminjaman Aktif</h3>
                        <a href="{{ route('transaksi.index') }}" class="text-sm text-indigo-600 hover:underline">Lihat semua transaksi</a>
                    </div>
                    <table class="min-w-full border border-gray-300 text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-3 py-2 text-left">Peralatan</th>
                                @if(auth()->user()->role === 'admin')
                                    <th class="border px-3 py-2 text-left">Peminjam</th>
                                @endif
                                <th class="border px-3 py-2">Jumlah</th>
                                <th class="border px-3 py-2">Tanggal Pinjam</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($peminjamanAktif as $t)
                                <tr>
                                    <td class="border px-3 py-2">{{ $t->peralatan->nama_alat ?? '-' }}</td>
                                    @if(auth()->user()->role === 'admin')
                                        <td class="border px-3 py-2">{{ $t->user->name ?? '-' }}</td>
                                    @endif
                                    <td class="border px-3 py-2 text-center">{{ $t->jumlah }}</td>
                                    <td class="border px-3 py-2 text-center">{{ $t->tanggal_pinjam->format('Y-m-d') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="border px-3 py-4 text-center text-gray-500">Tidak ada peminjaman aktif.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Rekap peminjaman per anggota (khusus admin) --}}
                @if(auth()->user()->role === 'admin')
                    <div class="bg-white shadow-sm sm:rounded-lg p-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="font-semibold text-gray-800">Rekap Peminjaman Anggota</h3>
                            <a href="{{ route('peralatan.create') }}" class="text-sm text-indigo-600 hover:underline">+ Tambah Peralatan</a>
                        </div>
                        <table class="min-w-full border border-gray-300 text-sm">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="border px-3 py-2 text-left">Nama Anggota</th>
                                    <th class="border px-3 py-2">Total</th>
                                    <th class="border px-3 py-2">Dipinjam</th>
                                    <th class="border px-3 py-2">Dikembalikan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rekapAnggota as $a)
                                    <tr>
                                        <td class="border px-3 py-2">{{ $a->name }}</td>
                                        <td class="border px-3 py-2 text-center">{{ $a->transaksi_peminjaman_count }}</td>
                                        <td class="border px-3 py-2 text-center">{{ $a->dipinjam_count }}</td>
                                        <td class="border px-3 py-2 text-center">{{ $a->dikembalikan_count }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="border px-3 py-4 text-center text-gray-500">Belum ada akun anggota.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
