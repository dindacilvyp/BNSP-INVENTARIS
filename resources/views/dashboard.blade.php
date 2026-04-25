@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-6 text-pink-700">Dashboard</h1>

<!-- STATISTIK -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-green-50 p-6 rounded-2xl shadow">
        <p class="text-pink-600 text-sm">Total Produk</p>
        <h2 class="text-3xl font-bold text-pink-700 mt-2">{{ $totalBarang }}</h2>
    </div>
    <div class="bg-blue-50 p-6 rounded-2xl shadow">
        <p class="text-blue-600 text-sm">Total Stok</p>
        <h2 class="text-3xl font-bold text-blue-700 mt-2">{{ number_format($totalStok) }}</h2>
    </div>

</div>

<!-- TABEL -->
<div class="bg-white rounded-2xl shadow p-6">

    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-semibold text-pink-700">Daftar Produk</h2>
        <a href="{{ route('barang.index') }}" class="text-sm text-pink-500 hover:underline">
            Lihat Semua →
        </a>
    </div>

    <!-- SEARCH + SORT -->
    <form method="GET" class="flex flex-wrap gap-2 items-center mb-4">
        <input type="text" name="search"
            value="{{ request('search') }}"
            placeholder="Cari nama / deskripsi..."
            class="border border-pink-200 rounded-lg px-3 py-2 focus:ring-2 focus:ring-pink-300 outline-none w-64">

        <select name="sort" class="border border-pink-200 rounded-lg px-3 py-2 outline-none">
            <option value="created_at" {{ $sortBy == 'created_at' ? 'selected' : '' }}>Terbaru</option>
            <option value="nama_produk" {{ $sortBy == 'nama_produk' ? 'selected' : '' }}>Nama</option>
            <option value="harga" {{ $sortBy == 'harga' ? 'selected' : '' }}>Harga</option>
            <option value="stok" {{ $sortBy == 'stok' ? 'selected' : '' }}>Stok</option>
        </select>

        <select name="dir" class="border border-pink-200 rounded-lg px-3 py-2 outline-none">
            <option value="desc" {{ $sortDir == 'desc' ? 'selected' : '' }}>↓ Terendah</option>
            <option value="asc"  {{ $sortDir == 'asc'  ? 'selected' : '' }}>↑ Tertinggi</option>
        </select>

        <button type="submit"
            class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-lg">
            Terapkan
        </button>

        @if(request('search') || request('sort'))
        <a href="{{ route('dashboard') }}"
           class="px-4 py-2 rounded-lg border border-pink-200 text-pink-600 hover:bg-pink-50">
            Reset
        </a>
        @endif
    </form>

    <!-- TABLE -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left border-b text-pink-700">
                    <th class="py-3 pr-4">Nama Produk</th>
                    <th class="py-3 pr-4">Deskripsi</th>
                    <th class="py-3 pr-4">Harga</th>
                    <th class="py-3 pr-4">Stok</th>
                    <th class="py-3 pr-4">Dibuat</th>
                    <th class="py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barangTerbaru as $barang)
                <tr class="border-b hover:bg-pink-50 transition">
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
                    <td class="py-3 text-center">
                        <button onclick="openModal({{ $barang->id }}, '{{ addslashes($barang->nama_produk) }}', '{{ addslashes($barang->deskripsi ?? '-') }}', '{{ number_format($barang->harga, 0, ',', '.') }}', '{{ $barang->stok }}', '{{ $barang->created_at->format('d/m/Y') }}', '{{ $barang->updated_at->format('d/m/Y') }}')"
                            class="bg-blue-400 hover:bg-blue-500 text-white px-3 py-1 rounded-lg text-sm">
                            Lihat
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-6 text-gray-400">
                        Belum ada data produk
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <div class="mt-4">
        {{ $barangTerbaru->links() }}
    </div>

</div>

<!-- MODAL DETAIL -->
<div id="modal-detail" class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl p-6 max-w-md w-full mx-4">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-pink-700">Detail Produk</h2>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 text-xl font-bold">✕</button>
        </div>
        <table class="w-full text-sm">
            <tr class="border-b"><td class="py-2 text-gray-500 w-32">Nama Produk</td><td class="py-2 font-medium" id="d-nama"></td></tr>
            <tr class="border-b"><td class="py-2 text-gray-500">Deskripsi</td><td class="py-2" id="d-deskripsi"></td></tr>
            <tr class="border-b"><td class="py-2 text-gray-500">Harga</td><td class="py-2" id="d-harga"></td></tr>
            <tr class="border-b"><td class="py-2 text-gray-500">Stok</td><td class="py-2" id="d-stok"></td></tr>
            <tr class="border-b"><td class="py-2 text-gray-500">Dibuat</td><td class="py-2" id="d-dibuat"></td></tr>
            <tr><td class="py-2 text-gray-500">Diperbarui</td><td class="py-2" id="d-diperbarui"></td></tr>
        </table>
        <div class="mt-4 text-right">
            <button onclick="closeModal()"
                class="px-4 py-2 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
function openModal(id, nama, deskripsi, harga, stok, dibuat, diperbarui) {
    document.getElementById('d-nama').textContent      = nama;
    document.getElementById('d-deskripsi').textContent = deskripsi;
    document.getElementById('d-harga').textContent     = 'Rp ' + harga;
    document.getElementById('d-stok').textContent      = stok;
    document.getElementById('d-dibuat').textContent    = dibuat;
    document.getElementById('d-diperbarui').textContent = diperbarui;
    const modal = document.getElementById('modal-detail');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function closeModal() {
    const modal = document.getElementById('modal-detail');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
document.getElementById('modal-detail').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>

@endsection