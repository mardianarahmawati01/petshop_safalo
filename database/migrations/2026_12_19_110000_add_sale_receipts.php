<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sale_receipts', function (Blueprint $table) {
            $table->id();
            $table->uuid('token')->unique();
        });
        Schema::table('outflows', function (Blueprint $table) {
            $table->unsignedBigInteger('receipt_id')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::table('outflows', function (Blueprint $table) {
            $table->dropIndex(['receipt_id']);
            $table->dropColumn('receipt_id');
        });
        Schema::dropIfExists('sale_receipts');
    }
};
