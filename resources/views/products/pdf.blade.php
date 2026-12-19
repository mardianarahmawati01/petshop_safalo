<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Produk Safalo Pet Shop</title>
    <style>
        @page { margin: 32pt; }
        body { font: 9pt "DejaVu Sans", sans-serif; color: #243b53; }
        h1 { font-size: 18pt; margin: 0; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td { padding: 6pt; border: 1px solid #d7dfe7; word-wrap: break-word; text-align: left; }
        th { background: #243b53; color: white; }
        tr:nth-child(even) { background: #f4f6f9; }
        .number { text-align: right; }
    </style>
</head>
<body>
    <h1>Data Produk Safalo Pet Shop</h1>
    <p>{{ now('Asia/Jakarta')->format('d/m/Y H:i') }} WIB &middot; {{ $products->count() }} produk</p>
    <table>
        <thead>
            <tr>
                <th style="width:4%">No</th>
                <th style="width:13%">Kode Produk</th>
                <th style="width:24%">Nama Produk</th>
                <th style="width:16%">Kategori</th>
                <th style="width:7%" class="number">Stok</th>
                <th class="number">Harga Beli</th>
                <th class="number">Harga Jual</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->kode_produk }}</td>
                    <td>{{ $product->nama_produk }}</td>
                    <td>{{ $product->kategori }}</td>
                    <td class="number">{{ $product->stok }}</td>
                    <td class="number">Rp {{ number_format($product->harga_beli, 0, ',', '.') }}</td>
                    <td class="number">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Belum ada data produk.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>