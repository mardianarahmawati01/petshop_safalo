<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\LoginController;

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [
        LoginController::class,
        'showLogin'
    ])->name('login');

    Route::post('/login', [
        LoginController::class,
        'login'
    ])
    ->middleware('throttle:5,1')
    ->name('login.process');

});

/*
|--------------------------------------------------------------------------
| HALAMAN SETELAH LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/', function () {

        $cards = [
            ['products.index', 'Total Produk', Product::count(), 'produk'],
            ['kategori', 'Kategori Produk', DB::table('categories')->count(), 'kategori'],
            ['stok.masuk', 'Stok Masuk', DB::table('stock_ins')->sum('jumlah'), 'unit'],
            ['penjualan', 'Penjualan', DB::table('outflows')->where('sale', true)->selectRaw('COUNT(DISTINCT receipt_id) + COUNT(*) - COUNT(receipt_id) AS total')->value('total'), 'transaksi'],
        ];

        return view('dashboard', compact('cards'));

    })->name('dashboard');


    Route::get('/transaksi', [CheckoutController::class, 'index'])->name('transaksi');
    Route::post('/transaksi', [CheckoutController::class, 'store'])->name('transaksi.store');

    // DATA PRODUK
    Route::get('/products/pdf', [ProductController::class, 'pdf'])->name('products.pdf');
    Route::resource('products', ProductController::class)->except('show');


    // STOK MASUK
    Route::resource('stok-masuk', StockInController::class)
        ->except('show')
        ->names([
            'index'   => 'stok.masuk',
            'create'  => 'stok.masuk.create',
            'store'   => 'stok.masuk.store',
            'show'    => 'stok.masuk.show',
            'edit'    => 'stok.masuk.edit',
            'update'  => 'stok.masuk.update',
            'destroy' => 'stok.masuk.destroy',
        ])
        ->parameters([
            'stok-masuk' => 'stockIn'
        ]);


    foreach (['kategori', 'pelanggan'] as $menu) {
        Route::get("/$menu", [ShopController::class, 'directory'])->name($menu);
        Route::post("/$menu", [ShopController::class, 'save'])->name("$menu.store");
        Route::put("/$menu/{id}", [ShopController::class, 'save'])->name("$menu.update");
        Route::delete("/$menu/{id}", [ShopController::class, 'remove'])->name("$menu.destroy");
    }

    foreach (['stok-keluar' => 'stok.keluar', 'penjualan' => 'penjualan'] as $path => $menu) {
        Route::get("/$path", [ShopController::class, 'history'])->name($menu);
        Route::post("/$path", [ShopController::class, 'record'])->name("$menu.store");
    }

    Route::get('/laporan', [ShopController::class, 'report'])->name('laporan');

    // LOGOUT
    Route::post('/logout', [
        LoginController::class,
        'logout'
    ])->name('logout');

});
