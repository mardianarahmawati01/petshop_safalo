@extends('shell')

@section('pageTitle')Edit Stok Masuk - Safalo Pet Shop
@endsection

@section('styles')

        * { margin:0; padding:0; box-sizing:border-box; font-family:Arial,sans-serif; }
        .content { background:white; padding:25px; margin-top:25px; border-radius:12px; box-shadow:0 3px 10px #0001; max-width:750px; }
        label { display:block; margin:15px 0 7px; font-weight:bold; color:#263b50; }
        input, select, textarea { width:100%; padding:11px; border:1px solid #ccc; border-radius:6px; }
        textarea { min-height:90px; }
        .btn { display:inline-block; padding:11px 17px; border:0; border-radius:6px; background:#263b50; color:white; cursor:pointer; text-decoration:none; margin-top:20px; }
        .back { background:#777; }
        .error { color:red; margin-top:12px; }
@endsection

@section('screen')
<h1>Edit Stok Masuk</h1>
    <p>Perbarui data penambahan persediaan produk.</p>

    <div class="content">
        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('stok.masuk.update', $stockIn->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Nama Produk</label>
            <select name="product_id" required>
                @foreach($products as $product)
                    <option value="{{ $product->id }}"
                        {{ old('product_id', $stockIn->product_id) == $product->id ? 'selected' : '' }}>
                        {{ $product->nama_produk ?? $product->nama_barang ?? 'Produk' }}
                    </option>
                @endforeach
            </select>

            <label>Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk"
                   value="{{ old('tanggal_masuk', $stockIn->tanggal_masuk) }}" required>

            <label>Jumlah Masuk</label>
            <input type="number" name="jumlah" min="1"
                   value="{{ old('jumlah', $stockIn->jumlah) }}" required>

            <label>Supplier</label>
            <input type="text" name="supplier"
                   value="{{ old('supplier', $stockIn->supplier) }}">

            <label>Keterangan</label>
            <textarea name="keterangan">{{ old('keterangan', $stockIn->keterangan) }}</textarea>

            <button type="submit" class="btn">Simpan Perubahan</button>
            <a href="{{ route('stok.masuk') }}" class="btn back">Kembali</a>
        </form>
    </div>
@endsection
