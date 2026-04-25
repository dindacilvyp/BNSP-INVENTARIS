<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::query();

        if ($request->search) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
        }

        $sortable = ['id', 'nama_produk', 'harga', 'stok', 'created_at', 'updated_at'];
        $sortBy   = in_array($request->sort, $sortable) ? $request->sort : 'created_at';
        $sortDir  = $request->dir === 'asc' ? 'asc' : 'desc';

        $query->orderBy($sortBy, $sortDir);

        $barangs = $query->paginate(10)->withQueryString();

        return view('barang.index', compact('barangs', 'sortBy', 'sortDir'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi'   => 'nullable|string',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'harga.required'       => 'Harga wajib diisi.',
            'harga.numeric'        => 'Harga harus berupa angka.',
            'stok.required'        => 'Stok wajib diisi.',
            'stok.integer'         => 'Stok harus bilangan bulat.',
            'stok.min'             => 'Stok tidak boleh negatif.',
        ]);

        Barang::create($request->only(['nama_produk', 'deskripsi', 'harga', 'stok']));

        return redirect()->route('barang.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi'   => 'nullable|string',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'harga.required'       => 'Harga wajib diisi.',
            'harga.numeric'        => 'Harga harus berupa angka.',
            'stok.required'        => 'Stok wajib diisi.',
            'stok.integer'         => 'Stok harus bilangan bulat.',
            'stok.min'             => 'Stok tidak boleh negatif.',
        ]);

        $barang->update($request->only(['nama_produk', 'deskripsi', 'harga', 'stok']));

        return redirect()->route('barang.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Produk berhasil dihapus!');
    }

    public function exportXlsx()
    {
        $barangs = Barang::all();

        $filename = 'data-produk-' . date('Ymd') . '.csv';

        $output = "\xEF\xBB\xBF";
        $output .= "ID,Nama Produk,Deskripsi,Harga (Rp),Stok,Tanggal Dibuat,Tanggal Diperbarui\n";

        foreach ($barangs as $barang) {
            $deskripsi = str_replace(['"', ',', "\n"], [' ', ' ', ' '], $barang->deskripsi ?? '-');
            $nama      = str_replace(['"', ',', "\n"], [' ', ' ', ' '], $barang->nama_produk);

            $output .= implode(',', [
                $barang->id,
                '"' . $nama . '"',
                '"' . $deskripsi . '"',
                $barang->harga,
                $barang->stok,
                $barang->created_at->format('d/m/Y'),
                $barang->updated_at->format('d/m/Y '),
            ]) . "\n";
        }

        return response($output, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Content-Length'      => strlen($output),
        ]);
    }

    public function exportPdf()
    {
        $barangs = Barang::all();
        return view('exports.barang-pdf', compact('barangs'));
    }
}