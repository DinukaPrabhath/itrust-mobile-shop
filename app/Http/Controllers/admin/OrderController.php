<?php

namespace App\Http\Controllers\admin;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user', 'items.phone')->latest()->get();
        return view('admin.orders', compact('orders'));
    }
public function approve(Order $order)
{
    if($order->status === 'pending') {
        $order->status = 'completed';
        $order->save();
    }
    return redirect()->back()->with('success', 'Order approved!');
}


}
