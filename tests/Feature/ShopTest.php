<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    public function test_shop_workflow(): void
    {
        $this->get('/login')->assertOk();
        $this->actingAs(new User());
        foreach (['/', '/products', '/kategori', '/pelanggan', '/stok-masuk', '/stok-masuk/create', '/stok-keluar', '/penjualan', '/laporan'] as $url) {
            $page = $this->get($url)->assertOk();
            $page->assertSee('aria-label="Menu utama"', false)->assertSee('Logout');
            $this->assertSame(1, substr_count($page->getContent(), 'aria-current="page"'));
        }

        $this->post('/kategori', ['name' => 'Baru'])->assertSessionHas('success');
        $id = DB::table('categories')->where('name', 'Baru')->value('id');
        $p = Product::create([
            'kode_produk' => 'P1', 'nama_produk' => 'Bola', 'kategori' => 'Baru',
            'stok' => 0, 'harga_beli' => 500, 'harga_jual' => 750,
        ]);
        $this->put("/kategori/$id", ['name' => 'Aksesori'])->assertSessionHas('success');
        $this->assertSame('Aksesori', $p->refresh()->kategori);
        $this->delete("/kategori/$id")->assertSessionHasErrors('name');
        $this->post('/pelanggan', ['name' => 'Dina'])->assertSessionHas('success');
        $customer = DB::table('customers')->value('id');
        $this->put("/pelanggan/$customer", ['name' => 'Rina'])->assertSessionHas('success');
        $this->get('/pelanggan')->assertSee('Rina');

        $in = ['product_id' => $p->id, 'tanggal_masuk' => '2026-12-10', 'jumlah' => 10];
        $this->post('/stok-masuk', $in)->assertRedirect('/stok-masuk');
        $this->get('/stok-masuk')->assertSee('Bola');
        $url = '/stok-masuk/'.DB::table('stock_ins')->value('id');
        $this->get("$url/edit")->assertOk()->assertSee('aria-current="page"', false);
        foreach (['/products/create', "/products/{$p->id}/edit"] as $form) {
            $this->get($form)->assertOk()->assertSee('href="'.route('products.index').'" class="active"', false);
        }
        $in['jumlah'] = 8;
        $this->put($url, $in)->assertRedirect('/stok-masuk');
        $this->assertEquals(8, $p->refresh()->stok);

        $out = ['product_id' => $p->id, 'tanggal' => '2026-12-11', 'jumlah' => 3];
        $this->post('/penjualan', $out + ['customer_id' => $customer])->assertSessionHas('success');
        $this->get('/penjualan')->assertSee('Rina');
        $this->post('/stok-keluar', $out + ['note' => 'Rusak'])->assertSessionHas('success');
        $this->get('/stok-keluar')->assertSee('Rusak');
        $this->post('/penjualan', $out)->assertSessionHasErrors('jumlah');
        $in['jumlah'] = 1;
        $this->put($url, $in)->assertSessionHasErrors('jumlah');
        $this->delete($url)->assertSessionHas('error');
        $this->assertEquals(2, $p->refresh()->stok);
        $p->update(['harga_jual' => 1000]);
        $this->get('/laporan')->assertSee('2.250,00')->assertDontSee('Masuk 8 unit')->assertDontSee('Rusak')->assertDontSee('Omzet');
        $this->get('/laporan?akhir=2026-12-10')->assertDontSee('2.250,00')->assertDontSee('Masuk 8 unit')->assertDontSee('Rusak')->assertDontSee('Omzet');
        $this->delete("/pelanggan/$customer")->assertSessionHasErrors('name');
    }
}
