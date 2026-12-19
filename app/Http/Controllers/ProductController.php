<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();

        return view('products.index', compact('products'));
    }

    public function pdf()
    {
        $products = Product::latest()->get();
        $pdf = new \Dompdf\Dompdf();
        $pdf->setPaper('A4', 'landscape');
        $pdf->loadHtml(view('products.pdf', compact('products'))->render(), 'UTF-8');
        $pdf->render();

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="data-produk-safalo.pdf"',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function create()
    {
        return view('products.create', ['categories' => DB::table('categories')->orderBy('name')->pluck('name')]);
    }

    public function store(Request $request)
    {
        Product::create($this->validatedProduct($request));

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        return view('products.create', ['product' => $product, 'categories' => DB::table('categories')->orderBy('name')->pluck('name')]);
    }

    public function update(Request $request, Product $product)
    {
        $product->update($this->validatedProduct($request, $product));

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        return DB::transaction(function () use ($product) {
            $product = Product::lockForUpdate()->findOrFail($product->id);

            if (StockIn::where('product_id', $product->id)->exists()
                || DB::table('outflows')->where('product_id', $product->id)->exists()) {
                return redirect()->route('products.index')
                    ->with('error', 'Produk tidak dapat dihapus karena memiliki riwayat transaksi stok.');
            }

            $product->delete();

            return redirect()->route('products.index')
                ->with('success', 'Produk berhasil dihapus!');
        });
    }

    private function validatedProduct(Request $request, ?Product $product = null): array
    {
        $uniqueCode = Rule::unique('products', 'kode_produk');
        if ($product) {
            $uniqueCode->ignore($product);
        }

        return $request->validate([
            'kode_produk' => ['required', 'string', 'max:255', $uniqueCode],
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required|string|max:255|exists:categories,name',
            'stok' => 'required|integer|min:0|max:2147483647',
            'harga_beli' => 'required|numeric|min:0|max:9999999999.99',
            'harga_jual' => 'required|numeric|min:0|max:9999999999.99',
            'deskripsi' => 'nullable|string',
        ]);
    }
}
