@extends('layouts.app')

@section('content')

<div class="bg-white p-6 rounded-2xl shadow">

    <h1 class="text-xl font-bold text-green-700 mb-4">
        Detail Barang
    </h1>

    <div class="space-y-2">
        <p><b>Nama:</b> {{ $barang->nama_barang }}</p>
        <p><b>Kategori:</b> {{ $barang->kategori->nama_kategori }}</p>
        <p><b>Stok:</b> {{ $barang->stok }}</p>
        <p><b>Harga:</b> Rp {{ number_format($barang->harga, 0, ',', '.') }}</p>
    </div>

    <a href="{{ route('barang.index') }}"
       class="inline-block mt-4 text-green-600 hover:underline">
        ← Kembali
    </a>

</div>

@endsection