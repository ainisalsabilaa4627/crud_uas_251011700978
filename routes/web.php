<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\AuthController;

// Halaman utama
Route::get('/', function () {
    $menus = \App\Models\Menu::where('status', 'Tersedia')
        ->latest()
        ->get();

    $bestSellers = \App\Models\Menu::where('status', 'Tersedia')
        ->where('is_best_seller', true)
        ->latest()
        ->take(4)
        ->get();

    return view('home', compact('menus', 'bestSellers'));
})->name('home');

Route::get('/menu', function (\Illuminate\Http\Request $request) {
    $query = \App\Models\Menu::where('status', 'Tersedia');

    // Pencarian berdasarkan nama menu
    if ($request->filled('search')) {
        $query->where('nama_menu', 'like', '%' . $request->search . '%');
    }

    // Daftar kategori untuk filter
    $kategoris = \App\Models\Menu::where('status', 'Tersedia')
        ->select('kategori')
        ->distinct()
        ->orderBy('kategori')
        ->pluck('kategori');

    // Pagination 8 menu per halaman
    $menus = $query->latest()
        ->paginate(8)
        ->withQueryString();

    return view('menu', compact('menus', 'kategoris'));
})->name('menu');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Autentikasi User
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Login Administrator
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin']);

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Admin
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

// Data Menu

// Export PDF Data Menu
Route::get('/menus/export-pdf', [MenuController::class, 'exportPdf'])
    ->name('menus.export-pdf');

// CRUD Data Menu
Route::resource('menus', MenuController::class);
       
// Export PDF Data User
Route::get('/users/export-pdf', [UserController::class, 'exportPdf'])
    ->name('users.export-pdf');

// Data User
Route::get('/users', [UserController::class, 'index'])
    ->name('users.index');

Route::get('/users/create', [UserController::class, 'create'])
    ->name('users.create');

Route::post('/users', [UserController::class, 'store'])
    ->name('users.store');

Route::get('/users/{user}/edit', [UserController::class, 'edit'])
    ->name('users.edit');

Route::put('/users/{user}', [UserController::class, 'update'])
    ->name('users.update');

Route::delete('/users/{user}', [UserController::class, 'destroy'])
    ->name('users.destroy');


    });


