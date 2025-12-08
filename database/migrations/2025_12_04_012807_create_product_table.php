<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();                           // PK
            $table->string('name');                 // ชื่อสินค้า
            $table->text('description')->nullable();// รายละเอียดสินค้า
            $table->decimal('price', 10, 2);        // ราคา
            $table->integer('stock')->default(0);   // จำนวนคงเหลือ
            $table->string('image')->nullable();    // รูปสินค้า (เก็บชื่อไฟล์)

            // Foreign Key category
            $table->unsignedBigInteger('category_id');
            $table->foreign('category_id')
                ->references('id')
                ->on('category')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};