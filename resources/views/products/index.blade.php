@extends('shell')

@section('pageTitle')Data Produk Safalo
@endsection

@section('styles')

        h1 {
            color: #263b50;
        }

        .btn {
            display: inline-block;
            background: #263b50;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 6px;
            margin: 15px 0;
        }

        .product-tools { display: flex; gap: 10px; flex-wrap: wrap; margin: 15px 0; }
        .product-tools .btn { margin: 0; }
        .product-tools .pdf { background: #b42318; }
        .product-tools a:hover { filter: brightness(1.15); }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #263b50;
            color: white;
        }

        [role="alert"] { color: #b42318; }
        .table-wrap { overflow-x: auto; }
@endsection

@section('screen')
<h1>Data Produk Safalo Pet Shop</h1>

    <div class="product-tools">
        <a href="{{ route('products.create') }}" class="btn">+ Tambah Produk</a>
        <a href="{{ route('products.pdf') }}" class="btn pdf">Simpan PDF</a>
    </div>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p role="alert">{{ session('error') }}</p>
    @endif

    <div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->kode_produk }}</td>
                    <td>{{ $product->nama_produk }}</td>
                    <td>{{ $product->kategori }}</td>
                    <td>{{ $product->stok }}</td>
                    <td>Rp {{ number_format($product->harga_beli, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</td>
                    <td>
                        <div class="actions">
                            <a class="btn" href="{{ route('products.edit', $product) }}">Edit</a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST"
                                  data-name="{{ $product->nama_produk }}"
                                  onsubmit="return confirm('Hapus produk ' + this.dataset.name + ' secara permanen?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada data produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
@endsection
