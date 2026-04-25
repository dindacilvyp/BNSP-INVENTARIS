@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded-2xl shadow">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-xl font-bold text-pink-700">Data Produk</h1>
        <a href="{{ route('barang.create') }}"
           class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-lg shadow transition">
            + Tambah Produk
        </a>
    </div>

    <!-- ALERT -->
    @if(session('success'))
    <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded-lg">
        {{ session('success') }}
    </div>
    @endif

    <!-- SEARCH + EXPORT -->
    <div class="flex flex-wrap gap-2 items-center justify-between mb-4">
        <form method="GET" class="flex gap-2">
            <input type="hidden" name="sort" value="{{ $sortBy }}">
            <input type="hidden" name="dir"  value="{{ $sortDir }}">
            <input type="text" name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama / deskripsi..."
                class="border border-pink-200 rounded-lg px-3 py-2 focus:ring-2 focus:ring-pink-300 outline-none w-64">
            <button type="submit"
                class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-lg">
                Cari
            </button>
            @if(request('search'))
            <a href="{{ route('barang.index') }}"
               class="px-4 py-2 rounded-lg border border-pink-200 text-pink-600 hover:bg-pink-50">
                Reset
            </a>
            @endif
        </form>

        <!-- TOMBOL EXPORT -->
        <div class="flex gap-2">
            <a href="{{ route('barang.export.xlsx') }}"
               class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg shadow text-sm">
                ⬇ Export XLSX
            </a>
            <a href="{{ route('barang.export.pdf') }}"
               class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow text-sm">
                ⬇ Export PDF
            </a>
        </div>
    </div>

    <!-- TABLE -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left border-b text-pink-700">
                    @php
                        // Helper untuk link sort
                        function sortLink($col, $label, $sortBy, $sortDir) {
                            $dir = ($sortBy === $col && $sortDir === 'asc') ? 'desc' : 'asc';
                            $arrow = '';
                            if ($sortBy === $col) {
                                $arrow = $sortDir === 'asc' ? ' ↑' : ' ↓';
                            }
                            $url = request()->fullUrlWithQuery(['sort' => $col, 'dir' => $dir]);
                            return "<a href=\"$url\" class=\"hover:text-pink-500\">{$label}{$arrow}</a>";
                        }
                    @endphp
                    <th class="py-3 pr-4">{!! sortLink('id', 'ID', $sortBy, $sortDir) !!}</th>
                    <th class="py-3 pr-4">{!! sortLink('nama_produk', 'Nama Produk', $sortBy, $sortDir) !!}</th>
                    <th class="py-3 pr-4">Deskripsi</th>
                    <th class="py-3 pr-4">{!! sortLink('harga', 'Harga', $sortBy, $sortDir) !!}</th>
                    <th class="py-3 pr-4">{!! sortLink('stok', 'Stok', $sortBy, $sortDir) !!}</th>
                    <th class="py-3 pr-4">{!! sortLink('created_at', 'Dibuat', $sortBy, $sortDir) !!}</th>
                    <th class="py-3 pr-4">{!! sortLink('updated_at', 'Diperbarui', $sortBy, $sortDir) !!}</th>
                    <th class="py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barangs as $barang)
                <tr class="border-b hover:bg-pink-50 transition">
                    <td class="py-3 pr-4 text-gray-500">{{ $barang->id }}</td>
                    <td class="py-3 pr-4 font-medium">{{ $barang->nama_produk }}</td>
                    <td class="py-3 pr-4 text-gray-500 max-w-xs truncate">
                        {{ $barang->deskripsi ?? '-' }}
                    </td>
                    <td class="py-3 pr-4">Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                    <td class="py-3 pr-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $barang->stok <= 5 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                            {{ $barang->stok }}
                        </span>
                    </td>
                    <td class="py-3 pr-4 text-gray-500 text-xs">
                        {{ $barang->created_at->format('d/m/Y') }}
                    </td>
                    <td class="py-3 pr-4 text-gray-500 text-xs">
                        {{ $barang->updated_at->format('d/m/Y') }}
                    </td>
                    <td class="py-3 text-center space-x-1">
                        <!-- EDIT -->
                        <a href="{{ route('barang.edit', $barang->id) }}"
                           class="bg-blue-400 hover:bg-blue-500 text-white px-3 py-1 rounded-lg text-sm">
                            Edit
                        </a>

                        <!-- HAPUS dengan konfirmasi modal -->
                        <button onclick="confirmDelete({{ $barang->id }}, '{{ addslashes($barang->nama_produk) }}')"
                            class="bg-red-400 hover:bg-red-500 text-white px-3 py-1 rounded-lg text-sm">
                            Hapus
                        </button>

                        <form id="delete-form-{{ $barang->id }}"
                              action="{{ route('barang.destroy', $barang->id) }}"
                              method="POST" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-8 text-gray-400">
                        Belum ada data produk
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <div class="mt-4">
        {{ $barangs->links() }}
    </div>

</div>

<!-- MODAL KONFIRMASI HAPUS -->
<div id="modal-hapus" class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center z-50 flex">
    <div class="bg-white rounded-2xl shadow-xl p-6 max-w-sm w-full mx-4">
        <h2 class="text-lg font-bold text-gray-800 mb-2">Konfirmasi Hapus</h2>
        <p class="text-gray-600 mb-6">
            Apakah kamu yakin ingin menghapus produk
            <span id="modal-nama" class="font-semibold text-red-600"></span>?
            Tindakan ini tidak bisa dibatalkan.
        </p>
        <div class="flex justify-end gap-3">
            <button onclick="closeModal()"
                class="px-4 py-2 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50">
                Batal
            </button>
            <button id="btn-hapus-confirm"
                class="px-4 py-2 rounded-lg bg-red-500 hover:bg-red-600 text-white font-semibold">
                Ya, Hapus
            </button>
        </div>
    </div>
</div>

<script>
function confirmDelete(id, nama) {
    document.getElementById('modal-nama').textContent = '"' + nama + '"';
    document.getElementById('btn-hapus-confirm').onclick = function() {
        document.getElementById('delete-form-' + id).submit();
    };
    document.getElementById('modal-hapus').classList.remove('hidden');
    document.getElementById('modal-hapus').classList.add('flex');
}
function closeModal() {
    document.getElementById('modal-hapus').classList.add('hidden');
    document.getElementById('modal-hapus').classList.remove('flex');
}
// Tutup modal kalau klik backdrop
document.getElementById('modal-hapus').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>
@endsection