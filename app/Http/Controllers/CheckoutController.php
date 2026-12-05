<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with('phone')->where('user_id', Auth::id())->get();

        if($cartItems->isEmpty()){
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $total = $cartItems->sum(function($item) {
            return $item->phone->price * $item->quantity;
        });

        return view('checkout', compact('cartItems','total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|max:255',
            'phone'=>'required|string|max:20',
            'address'=>'required|string|max:500',
        ]);

        $cartItems = Cart::with('phone')->where('user_id', Auth::id())->get();

        if($cartItems->isEmpty()){
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        DB::transaction(function() use ($request, $cartItems){
            $total = $cartItems->sum(function($item) {
                return $item->phone->price * $item->quantity;
            });

            $order = Order::create([
                'user_id'=>Auth::id(),
                'name'=>$request->name,
                'email'=>$request->email,
                'phone'=>$request->phone,
                'address'=>$request->address,
                'total'=>$total,
                'status'=>'pending',
                'verification_code'=>'ITM-'.random_int(100000, 999999),
            ]);

            foreach($cartItems as $item){
                OrderItem::create([
                    'order_id'=>$order->id,
                    'phone_id'=>$item->phone->id,
                    'quantity'=>$item->quantity,
                    'price'=>$item->phone->price,
                ]);
            }

            // clear cart
            Cart::where('user_id', Auth::id())->delete();
        });

        return redirect()->route('orders.index')->with('success','Order placed successfully!');
    }
}
