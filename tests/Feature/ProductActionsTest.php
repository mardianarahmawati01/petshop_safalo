<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductActionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_actions_and_stock_history(): void
    {
        $this->actingAs(new User());
        $data = [
            'kode_produk' => 'A1', 'nama_produk' => 'Bola', 'kategori' => 'Mainan',
            'stok' => 3, 'harga_beli' => 500, 'harga_jual' => 750,
        ];
        $this->get(route('products.create'))->assertOk();
        $this->post(route('products.store'), $data)->assertSessionHas('success');
        $product = Product::firstOrFail();
        $this->get(route('products.index'))->assertSee('Edit')->assertSee('Hapus')->assertSee('Simpan PDF');
        $pdf = $this->get(route('products.pdf'));
        $pdf->assertOk()->assertDownload('data-produk-safalo.pdf')->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $pdf->getContent());
        $this->get(route('products.edit', $product))->assertSee('Bola')->assertSee('PUT');
        $data['nama_produk'] = 'Bola Kucing';
        $this->put(route('products.update', $product), $data)->assertSessionHas('success');
        $this->assertDatabaseHas('products', $data);

        $data['kode_produk'] = 'A2';
        $other = Product::create($data);
        $this->put(route('products.update', $product), $data)->assertSessionHasErrors('kode_produk');
        $this->delete(route('products.destroy', $other))->assertSessionHas('success');
        $this->assertModelMissing($other);

        $stock = StockIn::create([
            'product_id' => $product->id, 'tanggal_masuk' => '2026-12-19', 'jumlah' => 3,
        ]);
        $this->delete(route('products.destroy', $product))->assertSessionHas('error');
        $this->assertModelExists($product);
        $this->assertModelExists($stock);
    }
}
