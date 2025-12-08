<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $table = 'category'; // ชื่อตารางจริง
    protected $fillable = ['name']; // อนุญาตให้ mass assign field name
    public function products()
{
    return $this->hasMany(Product::class, 'category_id');
}
}
