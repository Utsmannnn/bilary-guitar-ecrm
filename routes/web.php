<?php

use App\Http\Controllers\Admin\ChatController as AdminChatController;
use App\Http\Controllers\Admin\CrmController as AdminCrmController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\VoucherController as AdminVoucherController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoyaltyController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TestimonialController;
use Illuminate\Support\Facades\Route;

// ==================== HALAMAN PUBLIK (TANPA LOGIN) ====================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/testimoni', [TestimonialController::class, 'index'])->name('testimonials.index');

// Live Chat dapat diakses oleh tamu maupun member
Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
Route::post('/chat', [ChatController::class, 'send'])->name('chat.send');

// ==================== AUTENTIKASI ====================
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Keranjang (boleh lihat/tambah saat tamu; checkout wajib login)
Route::get('/keranjang', [OrderController::class, 'cart'])->name('orders.cart');
Route::post('/keranjang/tambah/{product}', [OrderController::class, 'addToCart'])->name('orders.cart.add');
Route::patch('/keranjang/update/{product}', [OrderController::class, 'updateCart'])->name('orders.cart.update');
Route::delete('/keranjang/hapus/{product}', [OrderController::class, 'removeFromCart'])->name('orders.cart.remove');

// ==================== AREA MEMBER (WAJIB LOGIN) ====================
Route::middleware('auth')->group(function () {
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('orders.checkout');
    Route::get('/pesan-custom', [OrderController::class, 'customForm'])->name('orders.custom');
    Route::post('/pesan-custom', [OrderController::class, 'submitCustom'])->name('orders.custom.store');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{order}/bukti-bayar', [OrderController::class, 'uploadProof'])->name('orders.proof');

    Route::get('/riwayat', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/riwayat/{order}/testimoni', [TestimonialController::class, 'store'])->name('testimonials.store');

    Route::get('/poin', [LoyaltyController::class, 'index'])->name('loyalty.index');

    Route::get('/pengaduan', [ComplaintController::class, 'index'])->name('complaints.index');
    Route::post('/pengaduan', [ComplaintController::class, 'store'])->name('complaints.store');
});

// ==================== AREA ADMIN & OWNER (RBAC) ====================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,owner'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/pelanggan', [AdminCustomerController::class, 'index'])->name('customers.index');
    Route::get('/pelanggan/export-csv', [AdminCustomerController::class, 'exportCsv'])->name('customers.export');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/produk', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/produk/tambah', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/produk', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/produk/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/produk/{product}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/produk/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/pesanan/{order}', [AdminOrderController::class, 'updateStatus'])->name('orders.update');

    Route::get('/testimoni', [AdminCrmController::class, 'testimonials'])->name('testimonials.index');
    Route::patch('/testimoni/{testimonial}', [AdminCrmController::class, 'moderateTestimonial'])->name('testimonials.moderate');

    Route::get('/pengaduan', [AdminCrmController::class, 'complaints'])->name('complaints.index');
    Route::patch('/pengaduan/{complaint}', [AdminCrmController::class, 'updateComplaint'])->name('complaints.update');

    Route::get('/email-logs', [AdminCrmController::class, 'emailLogs'])->name('emails.index');

    Route::get('/voucher', [AdminVoucherController::class, 'index'])->name('vouchers.index');
    Route::post('/voucher', [AdminVoucherController::class, 'store'])->name('vouchers.store');
    Route::patch('/voucher/{voucher}/toggle', [AdminVoucherController::class, 'toggle'])->name('vouchers.toggle');
    Route::delete('/voucher/{voucher}', [AdminVoucherController::class, 'destroy'])->name('vouchers.destroy');

    Route::get('/chat', [AdminChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/balas', [AdminChatController::class, 'reply'])->name('chat.reply');
});
