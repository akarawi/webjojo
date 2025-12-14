<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout()
    {
        $user = Auth::user();

        // ดึง cart ของ user
        $cartItems = CartItem::whereHas('cart', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->with('product')->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'ไม่มีสินค้าในตะกร้า');
        }

        DB::beginTransaction();

        try {
            // 1. คำนวณราคารวม
            $totalPrice = 0;
            foreach ($cartItems as $item) {
                $totalPrice += $item->price * $item->quantity;
            }

            // 2. สร้าง order
            $order = Order::create([
                'user_id' => $user->id,
                'total_price' => $totalPrice,
                'status' => 'paid',
            ]);

            // 3. ย้าย cart_items → order_items
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                ]);
            }

            // 4. ล้างตะกร้า
            CartItem::whereIn('id', $cartItems->pluck('id'))->delete();

            DB::commit();

            return redirect()->route('storepage')
                ->with('success', 'สั่งซื้อสำเร็จ');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}



