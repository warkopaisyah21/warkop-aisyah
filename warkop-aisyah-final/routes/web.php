<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TableQrController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/storage/products/{filename}', function (string $filename) {
    $path = 'products/'.$filename;
    $disk = Storage::disk('public');

    if ($disk->exists($path)) {
        return $disk->response($path);
    }

    $product = Product::withTrashed()
        ->where('image_path', $path)
        ->whereNotNull('image_data')
        ->first();

    abort_unless($product, 404);

    $binary = base64_decode($product->image_data, true);
    abort_if($binary === false, 404);

    return response($binary, 200, [
        'Content-Type' => $product->image_mime ?: 'image/jpeg',
        'Content-Disposition' => 'inline; filename="'.$filename.'"',
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->where('filename', '[A-Za-z0-9_-]+\.(?:jpg|jpeg|png|webp)')->name('storage.products');

Route::get('/', [CustomerController::class, 'home'])->name('home');
Route::get('/meja/{table}', [CustomerController::class, 'enterTable'])->where('table', '\\d{1,2}')->name('tables.enter');
Route::get('/qr/meja/{table}', [TableQrController::class, 'show'])->where('table', '\\d{1,2}')->name('tables.qr');
Route::get('/menu', [CustomerController::class, 'menu'])->name('menu');
Route::post('/keranjang/tambah/{product}', [CustomerController::class, 'addToCart'])->name('cart.add');
Route::get('/keranjang', [CustomerController::class, 'cart'])->name('cart.index');
Route::patch('/keranjang/ubah/{cartItem}', [CustomerController::class, 'updateCart'])->where('cartItem', '[0-9]+(?::(?:hot|cold))?')->name('cart.update');
Route::delete('/keranjang/hapus/{cartItem}', [CustomerController::class, 'removeFromCart'])->where('cartItem', '[0-9]+(?::(?:hot|cold))?')->name('cart.remove');
Route::get('/checkout', [CustomerController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [CustomerController::class, 'placeOrder'])->name('checkout.store');
Route::get('/pesanan/{orderNumber}', [CustomerController::class, 'confirmation'])->name('orders.confirmation');
Route::get('/status', [CustomerController::class, 'status'])->name('orders.status');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
});
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,kasir'])->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/kasir', [AdminController::class, 'pointOfSale'])->name('pos');
    Route::post('/kasir', [AdminController::class, 'storePointOfSale'])->name('pos.store');

    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders');
    Route::patch('/pesanan/{order}', [OrderController::class, 'update'])->name('orders.update');

    Route::middleware('role:admin')->group(function () {
        Route::delete('/pesanan/{order}', [OrderController::class, 'destroy'])->name('orders.delete');
        Route::get('/qr-meja', [AdminController::class, 'tableQrs'])->name('table-qrs');
        Route::get('/menu', [ProductController::class, 'index'])->name('products');
        Route::post('/menu', [ProductController::class, 'store'])->name('products.store');
        Route::patch('/menu/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/menu/{product}', [ProductController::class, 'destroy'])->name('products.delete');
        Route::get('/laporan', [ReportController::class, 'index'])->name('report');
        Route::get('/laporan/ekspor-csv', [ReportController::class, 'exportCsv'])->name('report.csv');
    });
});
