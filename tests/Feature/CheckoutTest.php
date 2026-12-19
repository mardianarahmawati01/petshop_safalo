<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_cart_is_atomic_and_cannot_be_submitted_twice(): void
    {
        $this->get('/transaksi')->assertRedirect('/login');
        $this->actingAs(new User());
        $items = [];
        foreach (['A', 'B'] as $code) {
            $p = Product::create([
                'kode_produk' => $code, 'nama_produk' => 'Produk '.$code,
                'kategori' => 'Mainan', 'stok' => 5, 'harga_beli' => 800, 'harga_jual' => 1000,
            ]);
            $items[] = ['id' => $p->id, 'qty' => 2, 'price' => 1000];
        }
        $this->get('/transaksi')->assertOk()->assertSee('Keranjang belanja')->assertSee('Produk A');
        $data = ['token' => (string) Str::uuid(), 'items' => $items];
        $bad = $data;
        $bad['items'][1]['qty'] = 8;
        $this->from('/transaksi')->post('/transaksi', $bad)->assertSessionHasErrors('items');
        $this->get('/transaksi')->assertOk();
        $bad = $data;
        $bad['items'][1]['price'] = 1;
        $this->post('/transaksi', $bad)->assertSessionHasErrors('items');
        $this->assertDatabaseCount('outflows', 0);
        $this->assertDatabaseCount('sale_receipts', 0);
        $this->assertEquals(10, Product::sum('stok'));
        $this->post('/transaksi', $data)->assertRedirect('/transaksi')->assertSessionHas('success');
        $this->post('/transaksi', $data)->assertRedirect('/transaksi');
        $this->assertDatabaseCount('sale_receipts', 1);
        $this->assertDatabaseCount('outflows', 2);
        $this->assertEquals(2, Product::where('stok', 3)->count());
        $this->get('/penjualan')->assertSee('TRX-000001');
        $this->get('/laporan')->assertSee('4.000,00')->assertSee('TRX-000001')->assertSee('Produk A')->assertSee('Produk B')->assertViewHas('transactions', fn ($rows) => $rows->count() === 1);
        $this->get('/')->assertViewHas('cards', fn ($cards) => $cards[3][2] == 1);
    }
}
