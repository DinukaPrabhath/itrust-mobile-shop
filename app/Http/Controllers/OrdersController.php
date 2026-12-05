<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrdersController extends Controller
{
    //
    public function index()
    {
        $orders = Order::with('items.phone')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('order', compact('orders'));

        
    }
     public function store(Request $request)
    {
       $total = 0;

       $cartItems = Cart::with('phone')
           ->where('user_id', Auth::id())
           ->get();


           foreach ($cartItems as $item) {
           $total += $item->phone->price * $item->quantity;
       }


       $verificationCode = 'ITM-' . random_int(100000, 999999);


       Order::create([
           'user_id' => Auth::id(),
           'phone' => $request->input('phone'),
           'status' => 'pending',
           'total' => $total,
           'verification_code' => $verificationCode,
       ]);

       Cart::where('user_id', Auth::id())->delete();

       return redirect()->route('orders.index')->with('success', 'Order placed successfully.');
    }
}
