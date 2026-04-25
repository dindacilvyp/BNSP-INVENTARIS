@extends('layouts.app')

@section('content')

<div class="max-w-xl mx-auto bg-white p-6 rounded-2xl shadow">

    <h1 class="text-xl font-bold text-pink-700 mb-6">
        Edit Kategori
    </h1>

    <form action="{{ route('kategori.update', $kategori->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm text-pink-700 mb-1">Nama Kategori</label>
            <input type="text" name="nama_kategori"
                value="{{ $kategori->nama_kategori }}"
                class="w-full border border-pink-200 rounded-lg p-2 focus:ring-2 focus:ring-pink-300">
        </div>

        <div>
            <label class="block text-sm text-pink-700 mb-1">Deskripsi</label>
            <textarea name="deskripsi"
                class="w-full border border-pink-200 rounded-lg p-2 focus:ring-2 focus:ring-pink-300"
                rows="3">{{ $kategori->deskripsi }}</textarea>
        </div>

        <div class="flex justify-between pt-4">
            <a href="{{ route('kategori.index') }}" class="text-pink-500 hover:underline">
                ← Kembali
            </a>

            <button class="bg-pink-400 hover:bg-pink-500 text-white px-4 py-2 rounded-lg shadow">
                Update
            </button>
        </div>

    </form>

</div>

@endsection