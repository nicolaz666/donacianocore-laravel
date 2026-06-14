<?php

use App\Http\Controllers\AbonoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\BannerImagenController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ColorController;
use App\Http\Controllers\CompraMaterialController;
use App\Http\Controllers\DetalleCompraMaterialController;
use App\Http\Controllers\DetalleVentaController;
use App\Http\Controllers\DireccionController;
use App\Http\Controllers\GrupoImagenesController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ModeloProductoController;
use App\Http\Controllers\NotaController;
use App\Http\Controllers\NotaImagenController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\TipoProductoController;
use App\Http\Controllers\UnidadProductoController;
use App\Http\Controllers\VentaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/ping', function (Request $request) {
    return response()->json(['status' => 'ok']);
})->name('ping');

// Autenticación
Route::post('/auth/register', [AuthController::class, 'register'])->name('register');
Route::post('/auth/login', [AuthController::class, 'login'])->name('login');
Route::post('/auth/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/auth/token/refresh', [AuthController::class, 'refresh'])->name('token_refresh');
Route::middleware('auth:api')->get('/auth/profile', [AuthController::class, 'profile'])->name('profile');

/*
 * Recursos protegidos (IsAuthenticated por defecto, igual que DRF).
 */
Route::middleware('auth:api')->group(function () {
    Route::apiResource('proveedores', ProveedorController::class)->parameters(['proveedores' => 'proveedor']);
    Route::apiResource('categorias', CategoriaController::class)->parameters(['categorias' => 'categoria']);
    Route::apiResource('materiales', MaterialController::class)->parameters(['materiales' => 'material']);
    Route::apiResource('compras', CompraMaterialController::class)->parameters(['compras' => 'compra']);
    Route::apiResource('detalles-compras', DetalleCompraMaterialController::class)->parameters(['detalles-compras' => 'detalleCompra']);
    Route::apiResource('clientes', ClienteController::class)->parameters(['clientes' => 'cliente']);
    Route::apiResource('direcciones', DireccionController::class)->parameters(['direcciones' => 'direccion']);

    Route::patch('unidadproductos/{unidadproducto}/cambiar_estado', [UnidadProductoController::class, 'cambiarEstado'])->name('unidadproductos.cambiar_estado');
    Route::apiResource('unidadproductos', UnidadProductoController::class)->parameters(['unidadproductos' => 'unidadproducto']);

    Route::apiResource('ventas', VentaController::class)->parameters(['ventas' => 'venta']);
    Route::apiResource('abonos', AbonoController::class)->parameters(['abonos' => 'abono']);
    Route::apiResource('detalles-ventas', DetalleVentaController::class)->parameters(['detalles-ventas' => 'detalleVenta']);

    Route::patch('grupo-imagenes/{grupoImagen}/marcar_principal', [GrupoImagenesController::class, 'marcarPrincipal'])->name('grupo-imagenes.marcar_principal');
    Route::apiResource('grupo-imagenes', GrupoImagenesController::class)->parameters(['grupo-imagenes' => 'grupoImagen']);

    Route::apiResource('colores', ColorController::class)->parameters(['colores' => 'color'])->only(['index', 'store', 'show']);
    Route::apiResource('tipos-producto', TipoProductoController::class)->parameters(['tipos-producto' => 'tipoProducto'])->only(['index', 'store', 'show']);
    Route::apiResource('modelos-producto', ModeloProductoController::class)->parameters(['modelos-producto' => 'modeloProducto'])->only(['index', 'store', 'show']);
});

/*
 * Recursos con lectura pública (PublicReadPermissionMixin): list/retrieve/activo
 * en AllowAny, el resto requiere autenticación.
 */
Route::apiResource('productos', ProductoController::class)
    ->parameters(['productos' => 'producto'])
    ->only(['index', 'show']);

Route::get('banners/activo', [BannerController::class, 'activo'])->name('banners.activo');
Route::apiResource('banners', BannerController::class)
    ->parameters(['banners' => 'banner'])
    ->only(['index', 'show']);

Route::apiResource('banner-imagenes', BannerImagenController::class)
    ->parameters(['banner-imagenes' => 'bannerImagen'])
    ->only(['index', 'show']);

Route::apiResource('notas', NotaController::class)
    ->parameters(['notas' => 'nota'])
    ->only(['index', 'show']);

Route::apiResource('nota-imagenes', NotaImagenController::class)
    ->parameters(['nota-imagenes' => 'notaImagen'])
    ->only(['index', 'show']);

Route::middleware('auth:api')->group(function () {
    Route::apiResource('productos', ProductoController::class)
        ->parameters(['productos' => 'producto'])
        ->only(['store', 'update', 'destroy']);

    Route::apiResource('banners', BannerController::class)
        ->parameters(['banners' => 'banner'])
        ->only(['store', 'update', 'destroy']);

    Route::apiResource('banner-imagenes', BannerImagenController::class)
        ->parameters(['banner-imagenes' => 'bannerImagen'])
        ->only(['store', 'update', 'destroy']);

    Route::apiResource('notas', NotaController::class)
        ->parameters(['notas' => 'nota'])
        ->only(['store', 'update', 'destroy']);

    Route::patch('nota-imagenes/{notaImagen}/marcar_principal', [NotaImagenController::class, 'marcarPrincipal'])->name('nota-imagenes.marcar_principal');
    Route::apiResource('nota-imagenes', NotaImagenController::class)
        ->parameters(['nota-imagenes' => 'notaImagen'])
        ->only(['store', 'update', 'destroy']);
});
