<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ShopController extends Controller
{
    public function directory(Request $request)
    {
        $menu = $request->route()->getName();
        $rows = DB::table($menu === 'kategori' ? 'categories' : 'customers')->orderBy('name')->get();

        return view('directory', compact('menu', 'rows'));
    }

    public function save(Request $request, ?int $id = null)
    {
        $category = $request->routeIs('kategori.*');
        $table = $category ? 'categories' : 'customers';
        $rules = ['name' => ['required', 'string', 'max:255']];
        if ($category) {
            $rules['name'][] = Rule::unique('categories')->ignore($id);
        } else {
            $rules['phone'] = 'nullable|string|max:32';
            $rules['address'] = 'nullable|string|max:2000';
        }
        $data = $request->validate($rules);

        DB::transaction(function () use ($table, $category, $id, $data) {
            if ($id === null) {
                DB::table($table)->insert($data);
                return;
            }
            $query = DB::table($table)->where('id', $id);
            $row = $query->lockForUpdate()->first();
            abort_unless($row, 404);
            $query->update($data);
            if ($category) {
                Product::where('kategori', $row->name)->update(['kategori' => $data['name']]);
            }
        });

        return redirect()->route($category ? 'kategori' : 'pelanggan')->with('success', 'Data berhasil disimpan.');
    }

    public function remove(Request $request, int $id)
    {
        $category = $request->routeIs('kategori.*');
        return DB::transaction(function () use ($category, $id) {
            $query = DB::table($category ? 'categories' : 'customers')->where('id', $id);
            $row = $query->lockForUpdate()->first();
            abort_unless($row, 404);
            $used = $category ? Product::where('kategori', $row->name)->exists()
                : DB::table('outflows')->where('customer_id', $id)->exists();
            if ($used) {
                return back()->withErrors(['name' => 'Data masih digunakan dan tidak dapat dihapus.']);
            }
            $query->delete();
            return back()->with('success', 'Data berhasil dihapus.');
        });
    }

    private function movements()
    {
        return DB::table('outflows as o')
            ->join('products as p', 'p.id', '=', 'o.product_id')
            ->leftJoin('customers as c', 'c.id', '=', 'o.customer_id')
            ->select('o.*', 'p.nama_produk', 'p.kode_produk', 'c.name as customer')
            ->selectRaw('ROUND(o.price * o.jumlah, 2) as total')
            ->orderByDesc('o.tanggal')->orderByDesc('o.id');
    }

    public function history(Request $request)
    {
        $sale = $request->routeIs('penjualan');
        $rows = $this->movements()->where('o.sale', $sale)->get();
        $products = Product::orderBy('nama_produk')->get();
        $customers = $sale ? DB::table('customers')->orderBy('name')->get() : [];

        return view('history', compact('sale', 'rows', 'products', 'customers'));
    }

    public function record(Request $request)
    {
        $sale = $request->routeIs('penjualan.store');
        $data = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'tanggal' => 'required|date_format:Y-m-d',
            'jumlah' => 'required|integer|min:1|max:2147483647',
            'note' => [$sale ? 'nullable' : 'required', 'string', 'max:255'],
            'customer_id' => $sale ? 'nullable|integer|exists:customers,id' : 'prohibited',
        ]);

        DB::transaction(function () use ($data, $sale) {
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);
            if ($product->stok < $data['jumlah']) {
                throw ValidationException::withMessages(['jumlah' => 'Stok produk tidak mencukupi.']);
            }
            $product->decrement('stok', $data['jumlah']);
            DB::table('outflows')->insert($data + [
                'sale' => $sale,
                'price' => $sale ? $product->harga_jual : null,
            ]);
        });

        return redirect()->route($sale ? 'penjualan' : 'stok.keluar')
            ->with('success', 'Transaksi tersimpan dan stok telah dikurangi.');
    }

    public function report(Request $request)
    {
        $request->validate([
            'mulai' => 'nullable|date_format:Y-m-d',
            'akhir' => ['nullable', 'date_format:Y-m-d', Rule::when($request->filled('mulai'), 'after_or_equal:mulai')],
        ]);
        $sales = $this->movements()->where('o.sale', true);
        foreach (['mulai' => '>=', 'akhir' => '<='] as $key => $op) {
            if ($request->filled($key)) {
                $sales->where('o.tanggal', $op, $request->input($key));
            }
        }

        // Penjualan satuan lama tidak memiliki nomor struk.
        $transactions = $sales->get()->groupBy(fn ($row) => $row->receipt_id
            ? sprintf('TRX-%06d', $row->receipt_id)
            : sprintf('PJ-%06d', $row->id));

        return view('report', compact('transactions'));
    }
}