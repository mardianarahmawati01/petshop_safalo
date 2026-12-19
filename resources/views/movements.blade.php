<table>
    <thead><tr><th>Tanggal</th><th>Produk</th><th>Jenis</th><th>Jumlah</th><th>Pelanggan</th><th>Total</th><th>Catatan</th></tr></thead>
    <tbody>
    @forelse($rows as $row)
        <tr>
            <td>{{ $row->tanggal }}</td>
            <td>{{ $row->kode_produk }} · {{ $row->nama_produk }}</td>
            <td>{{ $row->sale ? 'Penjualan' : 'Stok keluar' }}</td>
            <td>{{ $row->jumlah }}</td>
            <td>{{ $row->sale ? ($row->customer ?? 'Umum') : '-' }}</td>
            <td>{{ $row->sale ? 'Rp '.number_format($row->total, 2, ',', '.') : '-' }}</td>
            <td>{{ $row->note }}</td>
        </tr>
    @empty
        <tr><td colspan="7">Belum ada transaksi.</td></tr>
    @endforelse
    </tbody>
</table>
