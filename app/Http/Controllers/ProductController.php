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

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // ลบรูปจากโฟลเดอร์ด้วย
        $imagePath = public_path('images/products/' . $product->image);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }

        // ลบข้อมูลสินค้า
        $product->delete();

        return redirect()->back()->with('success', 'ลบสินค้าเรียบร้อย!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categoryList = Category::all();

        return view('admin.product.edit', compact('product', 'categoryList'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
            'category_id' => 'required|exists:category,id',
        ]);

        // เก็บชื่อรูปเดิมไว้ก่อน
        $imageName = $product->image;

        // ถ้ามีการอัปโหลดรูปใหม่
        if ($request->hasFile('image')) {

            // ลบรูปเก่า
            $oldImage = public_path('images/products/' . $product->image);
            if (file_exists($oldImage)) {
                unlink($oldImage);
            }

            // อัปโหลดรูปใหม่
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images/products'), $imageName);
        }

        // อัปเดตข้อมูล
        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imageName,
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('dashboard')->with('success', 'Product updated successfully.');
    }

}
