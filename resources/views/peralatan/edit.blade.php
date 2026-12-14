<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Peralatan
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('peralatan.update', $peralatan->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kode Alat</label>
                            <input type="text" name="kode_alat" value="{{ old('kode_alat', $peralatan->kode_alat) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @error('kode_alat') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Nama Alat</label>
                            <input type="text" name="nama_alat" value="{{ old('nama_alat', $peralatan->nama_alat) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @error('nama_alat') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kategori</label>
                            <input type="text" name="kategori" value="{{ old('kategori', $peralatan->kategori) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @error('kategori') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Stok</label>
                            <input type="number" name="stok" min="0" value="{{ old('stok', $peralatan->stok) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @error('stok') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kondisi</label>
                            <select name="kondisi" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="baik" {{ old('kondisi', $peralatan->kondisi) === 'baik' ? 'selected' : '' }}>Baik</option>
                                <option value="rusak_ringan" {{ old('kondisi', $peralatan->kondisi) === 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                            </select>
                            @error('kondisi') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-2">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('peralatan.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
