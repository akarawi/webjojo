<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // แสดงรายการ Category ทั้งหมด
    public function showDashboard()
    {
        $category = Category::orderBy('id', 'desc')->get();
        return view('admin.dashboard', compact('category'));
    }

    // แสดงหน้าเพิ่ม Category
    public function create()
    {
        return view('admin.category.create');
    }

    // บันทึก Category
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:category,name',
        ]);

        Category::create([
            'name' => $request->name
        ]);

        return redirect()->route('dashboard')->with('success', 'เพิ่มหมวดหมู่สำเร็จ!');
    }

    // อัปเดต Category
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:categories,name,' . $id,
        ]);

        $category = Category::findOrFail($id);
        $category->name = $request->name;
        $category->save();

        return redirect()->route('category.index')->with('success', 'แก้ไขหมวดหมู่สำเร็จ!');
    }

    // ลบ Category
    public function delete($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('category.index')->with('success', 'ลบหมวดหมู่สำเร็จ!');
    }

    public function showproduct($id)
{
    $category = Category::all(); // sidebar ของ dashboard
    $currentCategory = Category::findOrFail($id);
    $products = $currentCategory->products;

    return view('admin.category.product', compact('category', 'currentCategory', 'products'));
}

}
