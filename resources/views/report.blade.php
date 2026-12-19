@extends('shop')
@section('title', 'Riwayat Transaksi')
@section('styles')
    @parent
    .filters { gap: 12px; }
    .filters label { font-weight: 600; font-size: 14px; }
    .filters input { height: 44px; font-weight: normal; }
    .filter-actions { display: flex; flex-wrap: wrap; gap: 8px; }
    .filter-actions > * {
        display: inline-flex; align-items: center; justify-content: center;
        min-height: 44px; padding: 0 16px; border-radius: 8px;
        font: 600 14px Arial, sans-serif; text-decoration: none;
    }
    .filter-actions a { background: white; color: #243b53; border: 1px solid #bac8d6; }
    .filter-actions a:hover { background: #eef3f8; }
    .filter-actions button:hover { background: #385672; }
    .filter-actions .print { background: #ffb541; color: #192e43; gap: 8px; }
    .filter-actions .print:hover { background: #f5a623; }
    .filter-actions > :focus-visible, .filters input:focus-visible { outline: 2px solid #24639c; outline-offset: 2px; }
    .period { color: #52677d; border-top: 1px solid #e3e9ef; padding-top: 18px; margin-top: 22px; }
    @media print {
        form.fields.filters { display: none; }
        .period { margin-top: 0; padding-top: 0; border: 0; }
        body { background: white; font-size: 10pt; }
        section { margin: 0 0 16pt; }
        h2 { break-after: avoid; }
        tr { break-inside: avoid; }
        th, td { padding: 5pt 4pt; overflow-wrap: anywhere; }
        td:first-child, td:last-child { white-space: nowrap; }
    }
    @media (max-width: 1050px) {
        .filter-actions { flex-basis: 100%; }
        .filter-actions > * { flex: 1 0 auto; }
    }
@endsection
@section('content')
<section>
    <form class="fields filters" method="GET">
        <label>Dari tanggal<input type="date" name="mulai" value="{{ request('mulai') }}"></label>
        <label>Sampai tanggal<input type="date" name="akhir" value="{{ request('akhir') }}"></label>
        <div class="filter-actions">
            <button type="submit">Terapkan</button>
            <a href="{{ route('laporan') }}">Semua tanggal</a>
            <button class="print" type="button" onclick="window.print()">
                <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="2" stroke-linejoin="round">
                    <path d="M6 8V3h12v5M6 17H3V8h18v9h-3M6 14h12v7H6zM16 11h2"/>
                </svg>
                Cetak
            </button>
        </div>
    </form>
    <p class="period">
        @if(request()->filled('mulai') || request()->filled('akhir'))
            {{ request('mulai') ? 'Dari '.request('mulai') : '' }}
            {{ request('akhir') ? 'Sampai '.request('akhir') : '' }}
        @else
            Semua periode
        @endif
    </p>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th><th>No. Transaksi</th><th>Pelanggan</th>
                <th>Produk dan jumlah</th><th>Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $number => $items)
                <tr>
                    <td>{{ $items->first()->tanggal }}</td>
                    <td>{{ $number }}</td>
                    <td>{{ $items->first()->customer ?? 'Umum' }}</td>
                    <td>
                        @foreach($items as $item)
                            <div>{{ $item->kode_produk }} · {{ $item->nama_produk }} × {{ $item->jumlah }}</div>
                        @endforeach
                    </td>
                    <td>Rp {{ number_format($items->sum('total'), 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada transaksi pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</section>
@endsection