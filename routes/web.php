<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\Login;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\ReservationManager;
use App\Livewire\Admin\MenuManager;
use App\Livewire\Admin\CategoryManager;
use App\Livewire\Admin\OrderManager;
use App\Livewire\Admin\CateringManager;

Route::get('/', function () {
    return view('home.index');
});

Route::get('/checkout', function () {
    return view('checkout');
})->name('checkout');

Route::get('/login', Login::class)->name('login');

Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/admin', Dashboard::class)->name('admin.dashboard');
    Route::get('/admin/reservations', ReservationManager::class)->name('admin.reservations');
    Route::get('/admin/menus', MenuManager::class)->name('admin.menus');
    Route::get('/admin/categories', CategoryManager::class)->name('admin.categories');
    Route::get('/admin/orders', OrderManager::class)->name('admin.orders');
    Route::get('/admin/catering', CateringManager::class)->name('admin.catering');
});
