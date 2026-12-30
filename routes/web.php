<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,MarketController,OrderController,AdminController,PaymentController};
Route::get('/',[MarketController::class,'index'])->name('home');
Route::get('/produk/{product}',[MarketController::class,'show'])->name('products.show');
Route::middleware('guest')->group(function(){
 Route::get('/daftar',[AuthController::class,'registerForm'])->name('register');
 Route::post('/daftar',[AuthController::class,'register'])->middleware('throttle:5,1');
 Route::get('/masuk',[AuthController::class,'loginForm'])->name('login');
 Route::post('/masuk',[AuthController::class,'login'])->middleware('throttle:5,1');
});
Route::post('/keluar',[AuthController::class,'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function(){
 Route::get('/dashboard',fn()=>view('dashboard'))->name('dashboard');
 Route::get('/pesanan',[OrderController::class,'index'])->name('orders.index');
 Route::post('/pesan/{product}',[OrderController::class,'store'])->name('orders.store');
 Route::get('/pembayaran/{order}',[PaymentController::class,'show'])->name('payments.show');
Route::post('/pembayaran/{order}',[PaymentController::class,'confirm'])->name('payments.confirm');
 Route::middleware('role:seller,super_admin')->group(function(){
  Route::get('/listing/baru',[MarketController::class,'create'])->name('products.create');
  Route::post('/listing/baru',[MarketController::class,'store'])->name('products.store');
 });
});
Route::middleware(['auth','role:super_admin'])->prefix('admin')->name('admin.')->group(function(){
 Route::get('/',[AdminController::class,'index'])->name('index');
 Route::post('/user/{user}/role',[AdminController::class,'role'])->name('role');
});
