<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockInController extends Controller
{
    public function index()
    {
        $stockIns = StockIn::with('product')
            ->latest()
            ->get();

        return view('stock-in.index', compact('stockIns'));
    }

    public function create()
    {
        $products = Product::orderBy('nama_produk')->get();

        return view('stock-in.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'tanggal_masuk' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'supplier' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::where('id', $validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            StockIn::create($validated);

            $product->increment('stok', $validated['jumlah']);
        });

        return redirect()->route('stok.masuk')
            ->with('success', 'Stok masuk berhasil disimpan.');
    }

    public function edit(StockIn $stockIn)
    {
        $products = Product::orderBy('nama_produk')->get();

        return view('stock-in.edit', compact('stockIn', 'products'));
    }

    public function update(Request $request, StockIn $stockIn)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'tanggal_masuk' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'supplier' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $stockIn) {
            $stockIn = StockIn::lockForUpdate()->findOrFail($stockIn->id);
            $oldProduct = Product::where('id', $stockIn->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            $newProduct = Product::where('id', $validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $same = $oldProduct->is($newProduct);
            $removed = $stockIn->jumlah - ($same ? $validated['jumlah'] : 0);
            if ($removed > $oldProduct->stok) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'jumlah' => 'Perubahan ini akan membuat stok negatif.',
                ]);
            }
            $oldProduct->stok -= $removed;
            $oldProduct->save();
            if (!$same) {
                $newProduct->increment('stok', $validated['jumlah']);
            }

            $stockIn->update($validated);
        });

        return redirect()->route('stok.masuk')
            ->with('success', 'Data stok masuk berhasil diperbarui.');
    }

    public function destroy(StockIn $stockIn)
    {
        return DB::transaction(function () use ($stockIn) {
            $stockIn = StockIn::lockForUpdate()->findOrFail($stockIn->id);
            $product = Product::where('id', $stockIn->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($product->stok < $stockIn->jumlah) {
                return back()->with('error', 'Stok sudah digunakan. Catatan tidak dapat dihapus.');
            }
            $product->decrement('stok', $stockIn->jumlah);

            $stockIn->delete();

            return redirect()->route('stok.masuk')->with('success', 'Catatan stok masuk berhasil dihapus.');
        });
    }
}
