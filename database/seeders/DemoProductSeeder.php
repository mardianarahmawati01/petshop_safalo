<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoProductSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['SAF002', 'Pakan Kucing Tuna 1 kg', 'Makanan', 24, 38000, 48000],
            ['SAF003', 'Pakan Anjing Ayam 2 kg', 'Makanan', 16, 72000, 89000],
            ['SAF004', 'Pelet Kelinci 500 g', 'Makanan', 35, 14000, 19000],
            ['SAF005', 'Makanan Basah Salmon 85 g', 'Makanan', 60, 6500, 9000],
            ['SAF006', 'Susu Kucing Bebas Laktosa 200 ml', 'Minuman', 18, 12000, 16000],
            ['SAF007', 'Kaldu Ayam Kucing 100 ml', 'Minuman', 12, 8000, 11500],
            ['SAF008', 'Bola Karet Anjing 7 cm', 'Mainan', 21, 11000, 17000],
            ['SAF009', 'Tongkat Bulu Kucing', 'Mainan', 14, 9000, 15000],
            ['SAF010', 'Terowongan Hamster', 'Mainan', 8, 22000, 32000],
            ['SAF011', 'Sikat Gigi Hewan', 'Kesehatan Hewan', 10, 7500, 12000],
            ['SAF012', 'Tisu Pembersih Telinga 30 Lembar', 'Kesehatan Hewan', 5, 18000, 25000],
            ['SAF013', 'Pelembap Telapak Kaki 30 g', 'Kesehatan Hewan', 3, 25000, 35000],
        ];

        DB::transaction(function () use ($rows) {
            foreach ($rows as [$kode, $nama, $kategori, $stok, $beli, $jual]) {
                if (!DB::table('categories')->where('name', $kategori)->exists()) {
                    throw new \RuntimeException("Kategori tidak ditemukan: $kategori");
                }
                Product::firstOrCreate(['kode_produk' => $kode], [
                    'nama_produk' => $nama,
                    'kategori' => $kategori,
                    'stok' => $stok,
                    'harga_beli' => $beli,
                    'harga_jual' => $jual,
                    'deskripsi' => 'Data contoh Safalo Pet Shop.',
                ]);
            }
        });
    }
}
