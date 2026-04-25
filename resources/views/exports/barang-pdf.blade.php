<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Produk</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        h2 { text-align: center; color: #be185d; margin-bottom: 4px; }
        .sub { text-align: center; color: #888; font-size: 11px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #fce7f3; color: #be185d; padding: 8px; border: 1px solid #fbcfe8; text-align: left; }
        td { padding: 7px 8px; border: 1px solid #fbcfe8; }
        tr:nth-child(even) td { background: #fdf2f8; }
        .footer { margin-top: 12px; font-size: 10px; color: #888; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="margin-bottom:16px">
        <button onclick="window.print()"
            style="background:#be185d;color:white;padding:8px 20px;border:none;border-radius:8px;cursor:pointer;font-size:13px">
            🖨️ Print / Save as PDF
        </button>
        <button onclick="window.history.back()"
            style="margin-left:8px;padding:8px 20px;border:1px solid #ccc;border-radius:8px;cursor:pointer;font-size:13px">
            ← Kembali
        </button>
    </div>

    <h2>Data Produk — Toko Elektronik</h2>
    <p class="sub">Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Deskripsi</th>
                <th>Harga (Rp)</th>
                <th>Stok</th>
                <th>Dibuat</th>
                <th>Diperbarui</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barangs as $barang)
            <tr>
                <td>{{ $barang->id }}</td>
                <td>{{ $barang->nama_produk }}</td>
                <td>{{ $barang->deskripsi ?? '-' }}</td>
                <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                <td>{{ $barang->stok }}</td>
                <td>{{ $barang->created_at->format('d/m/Y') }}</td>
                <td>{{ $barang->updated_at->format('d/m/Y') }}</td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;padding:16px;color:#888">Belum ada data</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="footer">Total: {{ $barangs->count() }} produk</p>

    <script>
        // Auto buka dialog print
        window.onload = function() { window.print(); }
    </script>
</body>
</html>