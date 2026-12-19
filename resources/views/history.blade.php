@extends('shop')
@section('title', $sale ? 'Penjualan' : 'Stok Keluar')
@section('content')
<section>
    <h2>Catat {{ $sale ? 'penjualan' : 'stok keluar' }}</h2>
    <p>{{ $sale ? 'Harga mengikuti harga jual produk saat disimpan. Stok berkurang otomatis.' : 'Gunakan untuk barang rusak, hilang, atau keperluan lain di luar penjualan.' }}</p>
    @if($products->isEmpty())
        <a href="{{ route('products.create') }}">Tambah produk terlebih dahulu</a>
    @else
    <form method="POST" class="fields" action="{{ route($sale ? 'penjualan.store' : 'stok.keluar.store') }}">
        @csrf
        <label>Tanggal<input type="date" name="tanggal" required value="{{ old('tanggal', now('Asia/Jakarta')->toDateString()) }}"></label>
        <label style="flex-basis:320px">Produk
            <select name="product_id" required>
                <option value="">Pilih produk</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" @selected(old('product_id') == $product->id) @disabled($product->stok < 1)>
                        {{ $product->kode_produk }} · {{ $product->nama_produk }} (stok {{ $product->stok }})
                        @if($sale)
                            Rp {{ number_format($product->harga_jual, 2, ',', '.') }}
                        @endif
                    </option>
                @endforeach
            </select>
        </label>
        <label>Jumlah<input name="jumlah" type="number" min="1" value="{{ old('jumlah', 1) }}" required></label>
        @if($sale)
            <label>Pelanggan
                <select name="customer_id">
                    <option value="">Umum</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>{{ $customer->name }}</option>
                    @endforeach
                </select>
            </label>
        @endif
        <label>{{ $sale ? 'Catatan' : 'Alasan' }}<input name="note" value="{{ old('note') }}" @required(!$sale)></label>
        <button>Simpan</button>
    </form>
    @endif
</section>
<section>
    <h2>Riwayat transaksi</h2>
    @include('movements')
</section>
@endsection
