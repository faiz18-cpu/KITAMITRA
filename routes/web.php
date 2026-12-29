<?php
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MitraOrderController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ReviewController;

// HALAMAN UTAMA
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// AUTHENTICATION
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

// DASHBOARD DAN PESANAN PENGGUNA
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // PESANAN CUSTOMER
    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/orders/create', [OrderController::class, 'create'])
        ->name('orders.create');

    Route::post('/orders', [OrderController::class, 'store'])
        ->name('orders.store');

    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');

    Route::patch('/orders/{id}/cancel', [OrderController::class, 'cancel'])
    ->name('orders.cancel');
   
    // PENGELOLAAN PROFIL
    Route::get('/profile', [ProfileController::class, 'edit'])
    ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
    ->name('profile.update');
   
    // KEAMANAN AKUN - GANTI PASSWORD
    Route::get('/profile/password', [PasswordController::class, 'edit'])
    ->name('profile.password.edit');

    Route::put('/profile/password', [PasswordController::class, 'update'])
    ->name('profile.password.update');
 
    // ROUTE NOTIFIKASI CUSTOMER
    Route::get('/notifications', [NotificationController::class, 'index'])
    ->name('notifications.index');

    Route::post('/notifications/{id}/read', [NotificationController::class, 'read'])
    ->name('notifications.read');

    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])
    ->name('notifications.readAll');

    // PESANAN MITRA
    Route::get('/mitra/orders', [MitraOrderController::class, 'index'])
        ->name('mitra.orders.index');

    Route::patch('/mitra/orders/{id}/accept', [MitraOrderController::class, 'accept'])
        ->name('mitra.orders.accept');

    Route::get('/mitra/my-orders', [MitraOrderController::class, 'myOrders'])
        ->name('mitra.orders.my');
        Route::get('/mitra/income', [MitraOrderController::class, 'income'])
    ->name('mitra.income');

    Route::patch('/mitra/my-orders/{id}/start', [MitraOrderController::class, 'start'])
        ->name('mitra.orders.start');

    Route::patch('/mitra/my-orders/{id}/complete', [MitraOrderController::class, 'complete'])
        ->name('mitra.orders.complete');

        // Rating dan Ulasan Customer
Route::post('/orders/{orderId}/review', [ReviewController::class, 'store'])
    ->name('reviews.store');
    
});
// DASHBOARD DAN KELOLA LAYANAN ADMIN
Route::middleware(['auth', 'admin'])->group(function () {

    // Dashboard Admin
    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.dashboard');

    // Halaman Kelola Layanan
    Route::get('/admin/services', [AdminController::class, 'services'])
        ->name('admin.services');

    // Memperbarui Layanan
    Route::patch('/admin/services/{id}', [AdminController::class, 'updateService'])
        ->name('admin.services.update');

            // KELOLA PENGGUNA
    Route::get('/admin/users', [AdminController::class, 'users'])
        ->name('admin.users');

    // MENGUBAH STATUS PENGGUNA
    Route::patch('/admin/users/{id}/status', [AdminController::class, 'updateUserStatus'])
        ->name('admin.users.status');
      
        Route::get('/admin/orders', [AdminController::class, 'orders'])
    ->name('admin.orders');

    Route::get('/admin/orders/export', [AdminController::class, 'exportOrders'])
    ->name('admin.orders.export');

    Route::get('/admin/orders/{id}', [AdminController::class, 'orderDetail'])
    ->name('admin.orders.detail');

});