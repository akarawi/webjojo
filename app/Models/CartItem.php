<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = [
        'cart_id',
        'product_id',
        'quantity',
        'price'
    ];

    // 🔹 cart ที่ cart_item สังกัด
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    // 🔹 สินค้า
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
