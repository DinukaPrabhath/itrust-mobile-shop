<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Phone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    //
    public function index()
    {
        $cartItems = Cart::with('phone')
            ->where('user_id', Auth::id())
            ->get();

        return view('cart', compact('cartItems'));
    }

    // Add to cart
    public function store(Request $request, Phone $phone)
    {
        $cart = Cart::updateOrCreate(
            ['user_id' => Auth::id(), 'phone_id' => $phone->id],
            ['quantity' => DB::raw('quantity ')]
        );

        return redirect()->route('cart.index')->with('success', $phone->name.' added to cart!');
    }

    // Optional: remove from cart
    public function destroy(Cart $cart)
    {
        abort_unless($cart->user_id === Auth::id(), 403);

        $name = $cart->phone->name;
        $cart->delete();

        return redirect()->route('cart.index')->with('success', $name.' removed from cart.');
    }
}
