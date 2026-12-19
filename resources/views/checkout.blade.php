@extends('shop')
@section('title', 'Transaksi')
@section('styles')
    @parent
    .pos { display:grid; grid-template-columns:minmax(0, 1.6fr) minmax(340px, 1fr); gap:20px; align-items:start }
    .pos section { margin:0; border:1px solid #e0e7ef; box-shadow:0 4px 14px #243b5308 }
    .pos h2 { display:flex; justify-content:space-between; gap:12px; align-items:center }
    .pos small { color:#52677d; font-size:13px; font-weight:400 }
    .catalog { display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(min(190px,100%),1fr)); margin-top:18px }
    .product { display:flex; flex-direction:column; gap:7px; padding:16px; border:1px solid #dbe4ec; border-radius:10px; background:white; color:#243b53; text-align:left; overflow-wrap:anywhere }
    .product:not(:disabled):hover { border-color:#df961b; background:#fffaf1 }
    .product span { display:flex; justify-content:space-between; align-items:center; width:100%; margin-top:auto; font-weight:bold }
    .product b { padding:3px 10px; border-radius:7px; background:#fff0ce; font-size:18px }
    .pos button:disabled { opacity:.55; cursor:not-allowed }
    .basket { position:sticky; top:18px; max-height:calc(100vh - 36px) }
    .basket h2 span { font-size:13px; padding:4px 10px; background:#edf3fa; border-radius:20px }
    .line { padding:16px 0; border-bottom:1px solid #e1e8ef; overflow-wrap:anywhere }
    .line small { display:block; margin:3px 0 10px }
    .row { display:flex; align-items:center; justify-content:space-between; gap:8px; flex-wrap:wrap }
    .qty { display:flex; gap:4px }
    .qty input { margin:0; width:64px; padding:4px; text-align:center }
    .qty button { width:32px; padding:4px; background:#eaf0f6; color:#243b53; font-weight:bold }
    .remove { color:#aa2618; background:none; padding:4px; font-size:13px }
    .total { margin:20px 0; font-size:17px }
    .total strong { font-size:22px }
    .checkout { width:100%; background:#ffb541; color:#192e43; font-weight:bold; padding:13px }
    #empty { text-align:center; padding:26px 8px; color:#52677d; background:#f6f8fb; border-radius:8px }
    .pos [hidden] { display:none }
    @media(max-width:1050px) {
        .pos { grid-template-columns:minmax(0,1fr) }
        .basket { position:static; max-height:none }
        .catalog { max-height:45vh; overflow:auto }
    }
@endsection
@section('content')
@php($previous = collect((array) old('items', []))->filter(fn ($row) => is_array($row) && is_numeric($row['id'] ?? null) && is_numeric($row['qty'] ?? null))->keyBy('id'))
<div class="pos">
    <section>
        <h2>Daftar produk <small>{{ $products->count() }} produk</small></h2>
        <input id="search" type="search" placeholder="Cari nama atau kode produk" aria-label="Cari produk">
        <div class="catalog">
            @foreach($products as $product)
                <button type="button" class="product" data-id="{{ $product->id }}" @disabled($product->stok < 1)>
                    <small>{{ $product->kode_produk }} · {{ $product->stok > 0 ? 'Stok '.$product->stok : 'Habis' }}</small>
                    <strong>{{ $product->nama_produk }}</strong>
                    <span>Rp {{ number_format($product->harga_jual, 2, ',', '.') }} <b aria-hidden="true">+</b></span>
                </button>
            @endforeach
        </div>
        <p id="missing" hidden>Produk tidak ditemukan.</p>
    </section>
    <section class="basket">
        <form method="POST" action="{{ route('transaksi.store') }}" id="basket">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <h2>Keranjang belanja <span id="count" aria-live="polite">0 unit</span></h2>
            <label>Pelanggan
                <select name="customer_id">
                    <option value="">Umum</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>{{ $customer->name }}</option>
                    @endforeach
                </select>
            </label>
            <p id="empty">Pilih produk untuk mulai berbelanja.</p>
            @foreach($products as $product)
                @php($id = $product->id)
                <div class="line" id="line-{{ $id }}" hidden>
                    <div class="row">
                        <strong>{{ $product->nama_produk }}</strong>
                        <button class="remove" type="button">Hapus</button>
                    </div>
                    <small>{{ $product->kode_produk }} · Rp {{ number_format($product->harga_jual, 2, ',', '.') }} per unit</small>
                    <input type="hidden" name="items[{{ $id }}][id]" value="{{ $id }}" disabled>
                    <input class="price" type="hidden" name="items[{{ $id }}][price]" value="{{ $product->harga_jual }}" disabled>
                    <div class="row">
                        <div class="qty">
                            <button type="button" aria-label="Kurangi jumlah">−</button>
                            <input type="number" name="items[{{ $id }}][qty]" min="1" max="{{ $product->stok }}"
                                   value="{{ (int) ($previous->get($id)['qty'] ?? 0) }}" required disabled aria-label="Jumlah {{ $product->nama_produk }}">
                            <button type="button" aria-label="Tambah jumlah">+</button>
                        </div>
                        <strong class="subtotal"></strong>
                    </div>
                </div>
            @endforeach
            <div class="row total">Total <strong id="total" aria-live="polite">Rp 0</strong></div>
            <button class="checkout" disabled>Simpan transaksi</button>
            <noscript>Aktifkan JavaScript untuk menggunakan keranjang.</noscript>
        </form>
    </section>
</div>
<script>
(() => {
    const form = document.querySelector('#basket');
    const submit = form.querySelector('.checkout');
    const search = document.querySelector('#search');
    const money = new Intl.NumberFormat('id-ID', {style:'currency', currency:'IDR', minimumFractionDigits:2});
    const lines = [...document.querySelectorAll('.product')].map(card => {
        const line = document.getElementById('line-' + card.dataset.id);
        const qty = line.querySelector('[type=number]');
        const [minus, plus] = line.querySelectorAll('.qty button');
        const max = Number(qty.max);
        const cents = Math.round(Number(line.querySelector('.price').value) * 100);
        function set(value) {
            qty.value = Math.max(0, Math.min(max, Math.trunc(value)));
            render();
        }
        card.onclick = plus.onclick = () => set(Number(qty.value) + 1);
        minus.onclick = () => set(Number(qty.value) - 1);
        line.querySelector('.remove').onclick = () => set(0);
        qty.oninput = () => render();
        return {card, line, qty, plus, minus, cents, max};
    });
    function render() {
        let count = 0, total = 0, invalid = false;
        for (const {card, line, qty, plus, minus, cents, max} of lines) {
            const n = Number(qty.value);
            line.hidden = qty.value === '0';
            for (const field of line.querySelectorAll('input')) field.disabled = line.hidden;
            card.disabled = plus.disabled = n >= max;
            minus.disabled = n <= 1;
            if (line.hidden) continue;
            invalid ||= !qty.validity.valid;
            line.querySelector('.subtotal').textContent = money.format(n * cents / 100);
            count += n;
            total += n * cents;
        }
        document.querySelector('#empty').hidden = count > 0 || invalid;
        document.querySelector('#count').textContent = count + ' unit';
        document.querySelector('#total').textContent = money.format(total / 100);
        submit.disabled = invalid || count === 0;
    }
    search.oninput = () => {
        const query = search.value.trim().toLowerCase();
        for (const {card} of lines) card.hidden = !card.textContent.toLowerCase().includes(query);
        document.querySelector('#missing').hidden = lines.some(({card}) => !card.hidden);
    };
    form.onsubmit = () => { submit.disabled = true; };
    window.addEventListener('pageshow', render);
    search.oninput();
    render();
})();
</script>
@endsection
