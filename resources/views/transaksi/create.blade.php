<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Transaksi Peminjaman
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('transaksi.store') }}" method="POST" class="space-y-4">
                    @csrf

                    @if(auth()->user()->role === 'admin')
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Peminjam (Anggota)</label>
                            <select name="user_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                <option value="">-- Pilih Anggota --</option>
                                @foreach($anggotaList as $anggota)
                                    <option value="{{ $anggota->id }}" {{ old('user_id') == $anggota->id ? 'selected' : '' }}>
                                        {{ $anggota->name }} ({{ $anggota->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    @else
                        <div class="p-4 bg-gray-50 border rounded text-sm">
                            <b>Peminjam:</b> {{ auth()->user()->name }} ({{ auth()->user()->email }})
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Peralatan</label>
                        <select name="peralatan_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            <option value="">-- Pilih Peralatan --</option>
                            @foreach($peralatanList as $alat)
                                <option value="{{ $alat->id }}" {{ old('peralatan_id') == $alat->id ? 'selected' : '' }}>
                                    [{{ $alat->kode_alat }}] {{ $alat->nama_alat }} (stok: {{ $alat->stok }})
                                </option>
                            @endforeach
                        </select>
                        @error('peralatan_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jumlah</label>
                            <input type="number" name="jumlah" min="1" value="{{ old('jumlah', 1) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @error('jumlah') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Pinjam</label>
                            <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', now()->format('Y-m-d')) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @error('tanggal_pinjam') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-2">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                            Simpan Peminjaman
                        </button>
                        <a href="{{ route('transaksi.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
