<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalBarang  = Barang::count();
        $totalStok    = Barang::sum('stok');
        $stokMenipis  = Barang::where('stok', '<=', 5)->count();

        $query = Barang::query();

        // SEARCH
        if ($request->search) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
        }

        // SORT
        $sortable = ['nama_produk', 'harga', 'stok', 'created_at'];
        $sortBy   = in_array($request->sort, $sortable) ? $request->sort : 'created_at';
        $sortDir  = $request->dir === 'asc' ? 'asc' : 'desc';
        $query->orderBy($sortBy, $sortDir);

        $barangTerbaru = $query->paginate(5)->withQueryString();

        return view('dashboard', compact(
            'totalBarang', 'totalStok', 'stokMenipis',
            'barangTerbaru', 'sortBy', 'sortDir'
        ));
    }
}