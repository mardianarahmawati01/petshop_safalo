<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index()
    {
        return view('checkout', [
            'products' => Product::orderBy('nama_produk')->get(),
            'customers' => DB::table('customers')->orderBy('name')->get(),
            'token' => (string) Str::uuid(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'token' => 'required|uuid',
            'customer_id' => 'nullable|integer|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer|min:1|distinct',
            'items.*.qty' => 'required|integer|min:1|max:2147483647',
            'items.*.price' => 'required|numeric|min:0',
        ], [
            'items.required' => 'Keranjang masih kosong.',
            'items.*.qty.min' => 'Jumlah produk minimal satu.',
        ]);

        $receipt = DB::transaction(function () use ($data) {
            if (!DB::table('sale_receipts')->insertOrIgnore(['token' => $data['token']])) {
                return null;
            }
            $id = DB::table('sale_receipts')->where('token', $data['token'])->value('id');
            $items = collect($data['items'])->sortBy('id');
            $date = now('Asia/Jakarta')->toDateString();
            foreach ($items as $item) {
                $product = Product::lockForUpdate()->find($item['id']);
                if (!$product || $product->stok < $item['qty']) {
                    throw ValidationException::withMessages(['items' => 'Produk tidak tersedia atau stok kurang. Periksa kembali keranjang.']);
                }
                if ((float) $product->harga_jual !== (float) $item['price']) {
                    throw ValidationException::withMessages(['items' => 'Harga berubah. Periksa kembali total belanja sebelum menyimpan.']);
                }
                $product->decrement('stok', $item['qty']);
                DB::table('outflows')->insert([
                    'receipt_id' => $id,
                    'product_id' => $product->id,
                    'customer_id' => $data['customer_id'] ?? null,
                    'tanggal' => $date,
                    'jumlah' => $item['qty'],
                    'price' => $product->harga_jual,
                    'sale' => true,
                    'note' => sprintf('TRX-%06d', $id),
                ]);
            }
            return $id;
        });

        return redirect()->route('transaksi')->with('success', $receipt
            ? sprintf('Transaksi TRX-%06d berhasil disimpan.', $receipt)
            : 'Transaksi sudah tercatat. Stok tidak dikurangi lagi.');
    }
}
