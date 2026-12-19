@extends('shell')

@section('pageTitle')Stok Masuk - Safalo Pet Shop
@endsection

@section('styles')

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        .header {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #243b53;
            margin-bottom: 10px;
        }

        .header p {
            color: #777;
        }

        /* CONTENT */

        .content {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .content h2 {
            color: #243b53;
            margin-bottom: 20px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
        }

        th {
            background: #243b53;
            color: white;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #f7f7f7;
        }

        .btn {
            display: inline-block;
            background: #f5a623;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .btn:hover {
            background: #e69515;
        }

        .empty {
            text-align: center;
            color: #777;
            padding: 25px;
        }
@endsection

@section('screen')
<div class="header">

            <h1>Data Stok Masuk</h1>

            <p>
                Kelola penambahan persediaan
                produk Safalo Pet Shop.
            </p>

        </div>

        <div class="content">

            <h2>Daftar Stok Masuk</h2>

            <a href="{{ route('stok.masuk.create') }}"
               class="btn">

                + Tambah Stok Masuk

            </a>

            @if(session('success') || session('error'))
                <p role="status">{{ session('success') ?? session('error') }}</p>
            @endif
            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Jumlah Masuk</th>
                            <th>Tanggal</th>
                            <th>Supplier</th><th>Keterangan</th><th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse (($stockIns ?? collect()) as $item)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $item->product->nama_produk }}</td>
                                <td>{{ $item->jumlah }}</td>
                                <td>{{ $item->tanggal_masuk }}</td>
                                <td>{{ $item->supplier }}</td>
                                <td>{{ $item->keterangan }}</td>
                                <td>
                                    <div class="actions">
                                        <a class="btn" href="{{ route('stok.masuk.edit', $item) }}">Edit</a>
                                        <form method="POST" action="{{ route('stok.masuk.destroy', $item) }}"
                                              onsubmit="return confirm('Hapus catatan dan kurangi stok?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn" type="submit">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="empty">

                                    Belum ada data stok masuk.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
@endsection
