@extends('layouts.app')

@section('content')

<div class="bg-white p-6 rounded-2xl shadow">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-xl font-bold text-pink-700">Kategori</h1>

        <a href="{{ route('kategori.create') }}"
           class="bg-pink-400 hover:bg-pink-500 text-white px-4 py-2 rounded-lg shadow">
            + Tambah Kategori
        </a>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm">

            <thead>
                <tr class="text-left border-b text-pink-700">
                    <th class="py-3">#</th>
                    <th class="py-3">Nama Kategori</th>
                    <th class="py-3">Deskripsi</th>
                    <th class="py-3">Jumlah Barang</th>
                    <th class="py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($kategoris as $kategori)
                <tr class="border-b hover:bg-pink-50">

                    <td class="py-3">{{ $loop->iteration }}</td>

                    <td class="py-3 font-medium">
                        {{ $kategori->nama_kategori }}
                    </td>

                    <td class="py-3">
                        {{ $kategori->deskripsi ?? '-' }}
                    </td>

                    <td class="py-3">
                        <span class="bg-pink-100 text-pink-700 px-3 py-1 rounded-full text-xs">
                            {{ $kategori->barangs->count() }}
                        </span>
                    </td>

                    <td class="py-3 text-center space-x-2">

                        <a href="{{ route('kategori.edit', $kategori->id) }}"
                           class="bg-green-300 hover:bg-green-400 text-white px-3 py-1 rounded-lg text-sm-shadow">
                            Edit
                        </a>

                        <form action="{{ route('kategori.destroy', $kategori->id) }}" method="POST" class="inline"
                              onsubmit="return confirm('Yakin hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-pink-300 hover:bg-pink-400 text-white px-3 py-1 rounded">
                                Hapus
                            </button>
                        </form>

                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-gray-500">
                        Belum ada kategori
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $kategoris->links() }}
    </div>

</div>

@endsection