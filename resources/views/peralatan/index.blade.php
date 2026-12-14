<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Peralatan Laboratorium
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                    <div class="flex items-center gap-2">
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('peralatan.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                                + Tambah Peralatan
                            </a>
                        @else
                            <span class="px-3 py-2 text-sm bg-gray-200 text-gray-700 rounded">Mode Anggota [{{ auth()->user()->role }}]</span>
                        @endif
                    </div>

                    <form method="GET" action="{{ route('peralatan.index') }}" class="flex items-center gap-2">
                        <select name="kondisi" class="border-gray-300 rounded-md shadow-sm text-sm">
                            <option value="">-- Semua Kondisi --</option>
                            <option value="baik" {{ $kondisiFilter === 'baik' ? 'selected' : '' }}>Baik</option>
                            <option value="rusak_ringan" {{ $kondisiFilter === 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                        </select>
                        <button type="submit" class="px-3 py-2 bg-gray-700 text-white text-sm rounded hover:bg-gray-800">
                            Filter
                        </button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-300 text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-3 py-2">No.</th>
                                <th class="border px-3 py-2">Kode Alat</th>
                                <th class="border px-3 py-2 text-left">Nama Alat</th>
                                <th class="border px-3 py-2 text-left">Kategori</th>
                                <th class="border px-3 py-2">Stok</th>
                                <th class="border px-3 py-2">Kondisi</th>
                                @if(auth()->user()->role === 'admin')
                                    <th class="border px-3 py-2">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $p)
                                <tr>
                                    <td class="border px-3 py-2 text-center">{{ $loop->iteration }}</td>
                                    <td class="border px-3 py-2 text-center">{{ $p->kode_alat }}</td>
                                    <td class="border px-3 py-2">{{ $p->nama_alat }}</td>
                                    <td class="border px-3 py-2">{{ $p->kategori }}</td>
                                    <td class="border px-3 py-2 text-center {{ $p->stok === 0 ? 'text-red-600 font-semibold' : '' }}">{{ $p->stok }}</td>
                                    <td class="border px-3 py-2 text-center">
                                        @if($p->kondisi === 'baik')
                                            <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">Baik</span>
                                        @else
                                            <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-800">Rusak Ringan</span>
                                        @endif
                                    </td>
                                    @if(auth()->user()->role === 'admin')
                                        <td class="border px-3 py-2 text-center whitespace-nowrap">
                                            <a href="{{ route('peralatan.edit', $p->id) }}" class="px-3 py-1 bg-amber-500 text-white text-xs rounded hover:bg-amber-600">
                                                Edit
                                            </a>

                                            <form action="{{ route('peralatan.destroy', $p->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus peralatan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-700">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="border px-3 py-4 text-center text-gray-500">Belum ada data peralatan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
