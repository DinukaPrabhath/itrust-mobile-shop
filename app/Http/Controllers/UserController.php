<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Phone;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        if (Auth::user()->user_type === 'admin') {
            return view('admin.dashboard', [
                'stats' => [
                    'phones' => Phone::count(),
                    'customers' => User::where('user_type', 'user')->count(),
                    'orders' => Order::count(),
                    'pending' => Order::where('status', 'pending')->count(),
                    'revenue' => Order::where('status', 'completed')->sum('total'),
                ],
                'recent' => Order::with('user')->latest()->take(5)->get(),
            ]);
        }

        return view('dashboard');
    }
}
