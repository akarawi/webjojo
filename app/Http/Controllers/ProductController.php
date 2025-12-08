<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function create()
    {
        // ดึงข้อมูล Category ทั้งหมด
        $categoryList = Category::all();

        // ส่งไปที่ view
        return view('admin.product.create', compact('categoryList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'required|image|mimes:jpg,jpeg,png',
            'category_id' => 'required|exists:category,id', // ตรงกับ table category ของคุณ
        ]);

        // อัปโหลดไฟล์
        $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
        $request->file('image')->move(public_path('images/products'), $imageName);

        // สร้าง Product
        Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imageName,
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('dashboard')->with('success', 'Product created successfully.');
    }
}
