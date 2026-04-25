@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded-2xl shadow">

    <h1 class="text-xl font-bold text-pink-700 mb-6">Tambah Produk</h1>

    @if($errors->any())
    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
        <ul class="list-disc list-inside text-sm space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('barang.store') }}" method="POST" class="space-y-4">
        @csrf

        <!-- Nama Produk -->
        <div>
            <label class="block text-sm font-medium text-pink-700 mb-1">
                Nama Produk <span class="text-red-500">*</span>
            </label>
            <input type="text" name="nama_produk"
                value="{{ old('nama_produk') }}"
                class="w-full border {{ $errors->has('nama_produk') ? 'border-red-400' : 'border-pink-200' }}
                       rounded-lg p-2 focus:ring-2 focus:ring-pink-300 outline-none"
                placeholder="Contoh: Samsung Galaxy A55">
            @error('nama_produk')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Deskripsi -->
        <div>
            <label class="block text-sm font-medium text-pink-700 mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="3"
                class="w-full border border-pink-200 rounded-lg p-2 focus:ring-2 focus:ring-pink-300 outline-none"
                placeholder="Deskripsi produk (opsional)">{{ old('deskripsi') }}</textarea>
        </div>

        <!-- Harga -->
        <div>
            <label class="block text-sm font-medium text-pink-700 mb-1">
                Harga (Rp) <span class="text-red-500">*</span>
            </label>
            <input type="number" name="harga" min="0" step="0.01"
                value="{{ old('harga') }}"
                class="w-full border {{ $errors->has('harga') ? 'border-red-400' : 'border-pink-200' }}
                       rounded-lg p-2 focus:ring-2 focus:ring-pink-300 outline-none"
                placeholder="Contoh: 5000000">
            @error('harga')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Stok -->
        <div>
            <label class="block text-sm font-medium text-pink-700 mb-1">
                Stok <span class="text-red-500">*</span>
            </label>
            <input type="number" name="stok" min="0"
                value="{{ old('stok') }}"
                class="w-full border {{ $errors->has('stok') ? 'border-red-400' : 'border-pink-200' }}
                       rounded-lg p-2 focus:ring-2 focus:ring-pink-300 outline-none"
                placeholder="Contoh: 50">
            <p class="text-gray-400 text-xs mt-1">Stok harus bilangan positif (≥ 0)</p>
            @error('stok')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-between pt-4">
            <a href="{{ route('barang.index') }}" class="text-pink-500 hover:underline">← Kembali</a>
            <button type="submit"
                class="bg-pink-500 hover:bg-pink-600 text-white px-6 py-2 rounded-lg shadow font-semibold">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection