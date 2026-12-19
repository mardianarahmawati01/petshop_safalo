<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
        });

        $names = DB::table('products')->distinct()->pluck('kategori')
            ->merge(['Makanan', 'Minuman', 'Mainan', 'Kesehatan Hewan'])->uniqueStrict();
        foreach ($names as $name) {
            DB::table('categories')->insertOrIgnore(['name' => $name]);
        }

        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 32)->nullable();
            $table->text('address')->nullable();
        });

        Schema::create('outflows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained()->restrictOnDelete();
            $table->date('tanggal')->index();
            $table->integer('jumlah');
            $table->boolean('sale');
            $table->decimal('price', 12, 2)->nullable();
            $table->string('note')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('outflows');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('categories');
    }
};
