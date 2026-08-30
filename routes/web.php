<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MarketingController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Sitio público (marketing)
|--------------------------------------------------------------------------
*/

Route::get('/', [MarketingController::class, 'home'])->name('home');

Route::get('/funciones', [MarketingController::class, 'features'])->name('web.features');
Route::get('/precios', [MarketingController::class, 'pricing'])->name('web.pricing');
Route::get('/nosotros', [MarketingController::class, 'about'])->name('web.about');
Route::get('/socios', [MarketingController::class, 'partner'])->name('web.partner');
Route::get('/contacto', [MarketingController::class, 'contact'])->name('web.contact');
Route::post('/contacto', [ContactController::class, 'store'])->name('web.contact.store');
Route::get('/faqs', [MarketingController::class, 'faqs'])->name('web.faqs');
Route::post('/newsletter', [NewsletterController::class, 'store'])->name('web.newsletter');
Route::get('/politica-de-privacidad', [MarketingController::class, 'privacy'])->name('web.privacy');
Route::get('/software-para-farmacias-en-{region}', [MarketingController::class, 'region'])
    ->where('region', '[a-z0-9-]+')
    ->name('web.region');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post}', [BlogController::class, 'show'])->name('blog.show');

/*
|--------------------------------------------------------------------------
| Área autenticada
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Administración (inventario, clientes y categorías)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('medicamentos', MedicineController::class)
        ->parameters(['medicamentos' => 'medicine']);
    Route::resource('clientes', ClienteController::class)
        ->parameters(['clientes' => 'cliente']);
    Route::resource('categorias', CategoryController::class)
        ->parameters(['categorias' => 'category']);

    // Gestión de inventario: resumen, movimientos, entradas, salidas y lotes
    Route::get('/inventario', [InventoryController::class, 'index'])->name('inventario.index');
    Route::get('/inventario/movimientos', [InventoryController::class, 'movements'])->name('inventario.movements');
    Route::get('/inventario/lotes', [InventoryController::class, 'lotes'])->name('inventario.lotes');
    Route::get('/inventario/entradas/nueva', [InventoryController::class, 'createEntry'])->name('inventario.entries.create');
    Route::post('/inventario/entradas', [InventoryController::class, 'storeEntry'])->name('inventario.entries.store');
    Route::get('/inventario/salidas/nueva', [InventoryController::class, 'createExit'])->name('inventario.exits.create');
    Route::post('/inventario/salidas', [InventoryController::class, 'storeExit'])->name('inventario.exits.store');
});

// Punto de venta (cajeros y administradores)
Route::middleware(['auth', 'role:cashier'])->group(function () {
    Route::get('/ventas', [SaleController::class, 'index'])->name('ventas.index');
    Route::get('/ventas/nueva', [SaleController::class, 'create'])->name('ventas.create');
    Route::post('/ventas', [SaleController::class, 'store'])->name('ventas.store');
    Route::get('/ventas/{sale}', [SaleController::class, 'show'])->name('ventas.show');
});

// Anulación de ventas (solo administración)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('/ventas/{sale}', [SaleController::class, 'destroy'])->name('ventas.destroy');
});

// Perfil
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
