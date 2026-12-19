@extends('shell')

@section('pageTitle'){{ isset($product) ? 'Edit' : 'Tambah' }} Produk Safalo
@endsection

@section('styles')

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        h1 {
            color: #263b50;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        button, .back {
            display: inline-block;
            margin-top: 20px;
            padding: 11px 18px;
            border: none;
            border-radius: 6px;
            background: #263b50;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .error {
            color: red;
            font-size: 13px;
        }
@endsection

@section('screen')
<div class="container">

    <h1>{{ isset($product) ? 'Edit' : 'Tambah' }} Produk Safalo</h1>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ isset($product) ? route('products.update', $product) : route('products.store') }}" method="POST">
        @csrf
        @isset($product)
            @method('PUT')
        @endisset

        <label>Kode Produk</label>
        <input type="text" name="kode_produk" value="{{ old('kode_produk', $product->kode_produk ?? '') }}" required>

        <label>Nama Produk</label>
        <input type="text" name="nama_produk" value="{{ old('nama_produk', $product->nama_produk ?? '') }}" required>

        <label>Kategori</label>
        <select name="kategori" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $category)
                <option value="{{ $category }}" @selected(old('kategori', $product->kategori ?? '') === $category)>{{ $category }}</option>
            @endforeach
        </select>
        <a href="{{ route('kategori') }}">Kelola kategori</a>

        <label>Stok</label>
        <input type="number" name="stok" value="{{ old('stok', $product->stok ?? '') }}" min="0" required>

        <label>Harga Beli</label>
        <input type="number" name="harga_beli" step="0.01" value="{{ old('harga_beli', $product->harga_beli ?? '') }}" min="0" required>

        <label>Harga Jual</label>
        <input type="number" name="harga_jual" step="0.01" value="{{ old('harga_jual', $product->harga_jual ?? '') }}" min="0" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="4">{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>

        <button type="submit">{{ isset($product) ? 'Simpan Perubahan' : 'Simpan Produk' }}</button>

        <a href="{{ route('products.index') }}" class="back">
            Kembali
        </a>

    </form>

</div>
@endsection
