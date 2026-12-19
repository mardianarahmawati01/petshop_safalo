<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class StockIn extends Model
{
    protected $fillable = [
        'product_id',
        'tanggal_masuk',
        'jumlah',
        'supplier',
        'keterangan',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
