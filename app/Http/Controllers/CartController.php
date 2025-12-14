<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // หน้า cart
    public function index()
    {
        $cart = Cart::firstOrCreate([
            'user_id' => Auth::id()
        ]);

        $cartItems = $cart->items()->with('product')->get();

        $totalQty = $cartItems->sum('quantity');
        $totalPrice = $cartItems->sum(fn($item) => $item->price * $item->quantity);

        return view('cartpage', compact(
            'cartItems',
            'totalQty',
            'totalPrice'
        ));
    }

    // เพิ่มสินค้า
    public function add($id)
    {
        $product = Product::findOrFail($id);

        $cart = Cart::firstOrCreate([
            'user_id' => Auth::id()
        ]);

        $item = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $id)
            ->first();

        if ($item) {
            $item->increment('quantity');
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $id,
                'quantity' => 1,
                'price' => $product->price
            ]);
        }

        return back()->with('success', 'เพิ่มสินค้าแล้ว');
    }

    // อัปเดตจำนวน
    public function update(Request $request, $id)
    {
        CartItem::where('id', $id)->update([
            'quantity' => $request->quantity
        ]);

        return back();
    }

    // ลบสินค้า
    public function remove($id)
    {
        CartItem::where('id', $id)->delete();
        return back();
    }
}
