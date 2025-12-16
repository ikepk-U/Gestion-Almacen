<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Models\User;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\SupplierController;


// Simulamos que el primer usuario está logueado
$user = User::first();
view()->share('user', $user);

// Ruta perfil de usuario (UserProfileController)
Route::get('/profile', [UserProfileController::class, 'show'])->name('profile.show');

// Redirige la raíz al listado de categorías
Route::get('/', function () {
    return redirect()->route('categories.index');
});

// Rutas CRUD de categorías y productos
Route::resource('categories', CategoryController::class);
Route::resource('products', ProductController::class);

// Ruta inventario completo
Route::get('/inventory', [CategoryController::class, 'inventory'])->name('inventory');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rutas con middleware auth (ProfileController)
Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('suppliers', SupplierController::class);

require __DIR__.'/auth.php';
