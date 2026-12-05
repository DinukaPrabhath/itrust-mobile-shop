<?php

use App\Http\Controllers\admin\OrderController;
use App\Http\Controllers\admin\PhoneController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\EnsureAdmin;
use App\Models\Phone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

// ---------------------------------------------------------------------------
// Public pages
// ---------------------------------------------------------------------------
Route::get('/', fn () => view('index', ['featured' => Phone::latest()->take(4)->get()]))->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::get('/product', fn () => view('product', ['phones' => Phone::latest()->get()]))->name('product');

Route::post('/contact', function (Request $request) {
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'message' => 'required|string|max:2000',
    ]);

    Log::info('Contact form message', $data);

    return back()->with('success', 'Thanks! Your message has been sent.');
})->middleware('throttle:5,1')->name('contact.send');

// ---------------------------------------------------------------------------
// Customer (authenticated)
// ---------------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [UserController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{phone}', [CartController::class, 'store'])->name('cart.add');
    Route::delete('/cart/remove/{cart}', [CartController::class, 'destroy'])->name('cart.remove');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/orders', [OrdersController::class, 'index'])->name('orders.index');
});

// ---------------------------------------------------------------------------
// Admin only
// ---------------------------------------------------------------------------
Route::middleware(['auth', EnsureAdmin::class])->group(function () {
    Route::controller(PhoneController::class)->group(function () {
        Route::get('/PhoneIndex', 'index')->name('phone.index');
        Route::post('/PhoneStore', 'store')->name('phone.store');
        Route::put('/phone/update/{id}', 'update')->name('phone.update');
        Route::delete('/phone/delete/{id}', 'delete')->name('phone.delete');
    });

    Route::get('/admin/orders', [OrderController::class, 'index'])->name('admin.orders');
    Route::post('/orders/{order}/approve', [OrderController::class, 'approve'])->name('orders.approve');
});

require __DIR__.'/auth.php';
