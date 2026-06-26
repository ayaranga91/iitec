<?php

use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\BlogArticleController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DashboardExportController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\GeneralSettingsController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\InventoryMovementController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentProofController;
use App\Http\Controllers\Admin\PaymentSettingsController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\QueueJobController;
use App\Http\Controllers\Admin\SeoPageController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('/dashboard', DashboardController::class)->name('admin.dashboard');
    Route::get('/dashboard/export/csv', DashboardExportController::class)->name('admin.dashboard.export.csv');
    Route::get('/dashboard/export/pdf', DashboardExportController::class)->name('admin.dashboard.export.pdf');

    Route::middleware('permission:gestionar productos')->group(function () {
        Route::patch('/productos/{product}/toggle', [ProductController::class, 'toggle'])->name('admin.products.toggle');
        Route::patch('/productos/{product}/feature', [ProductController::class, 'feature'])->name('admin.products.feature');
        Route::resource('/productos', ProductController::class)
            ->except('show')
            ->names('admin.products')
            ->parameters([
                'productos' => 'product',
            ]);
    });

    Route::middleware('permission:gestionar categorias')->group(function () {
        Route::patch('/categorias/{category}/toggle', [CategoryController::class, 'toggle'])->name('admin.categories.toggle');
        Route::resource('/categorias', CategoryController::class)
            ->except('show')
            ->names('admin.categories')
            ->parameters([
                'categorias' => 'category',
            ]);
    });

    Route::middleware('permission:gestionar marcas')->group(function () {
        Route::patch('/marcas/{brand}/toggle', [BrandController::class, 'toggle'])->name('admin.brands.toggle');
        Route::resource('/marcas', BrandController::class)
            ->except('show')
            ->names('admin.brands')
            ->parameters([
                'marcas' => 'brand',
            ]);
    });

    Route::middleware('permission:gestionar inventario')->group(function () {
        Route::get('/inventario', [InventoryController::class, 'index'])->name('admin.inventory.index');
        Route::get('/inventario/movimientos', [InventoryMovementController::class, 'index'])->name('admin.inventory.movements.index');
        Route::get('/inventario/movimientos/crear', [InventoryMovementController::class, 'create'])->name('admin.inventory.movements.create');
        Route::post('/inventario/movimientos', [InventoryMovementController::class, 'store'])->name('admin.inventory.movements.store');
        Route::get('/inventario/kardex/{product}', [InventoryController::class, 'show'])->name('admin.inventory.show');
    });

    Route::middleware('permission:gestionar pedidos')->group(function () {
        Route::get('/pedidos', [OrderController::class, 'index'])->name('admin.orders.index');
        Route::get('/pedidos/{order:number}', [OrderController::class, 'show'])->name('admin.orders.show');
        Route::patch('/pedidos/{order:number}', [OrderController::class, 'update'])->name('admin.orders.update');
        Route::patch('/pedidos/{order:number}/cancelar', [OrderController::class, 'cancel'])->name('admin.orders.cancel');
        Route::get('/cupones', [ModuleController::class, 'coupons'])->name('admin.coupons.index');
    });

    Route::middleware('role_or_permission:gestionar pedidos|gestionar pagos')->group(function () {
        Route::get('/pagos', [PaymentProofController::class, 'index'])->name('admin.payments.index');
        Route::get('/pagos/{paymentProof}', [PaymentProofController::class, 'show'])->name('admin.payments.show');
        Route::patch('/pagos/{paymentProof}', [PaymentProofController::class, 'review'])->name('admin.payments.review');
    });

    Route::middleware('permission:gestionar clientes')->group(function () {
        Route::get('/clientes', [ModuleController::class, 'customers'])->name('admin.customers.index');
    });

    Route::middleware('permission:gestionar banners')->group(function () {
        Route::get('/banners', [ModuleController::class, 'banners'])->name('admin.banners.index');
    });

    Route::middleware('permission:gestionar blog')->group(function () {
        Route::resource('/blog/categorias', BlogCategoryController::class)
            ->except('show')
            ->names('admin.blog-categories')
            ->parameters(['categorias' => 'blogCategory']);
        Route::resource('/blog', BlogArticleController::class)
            ->except('show')
            ->names('admin.blog')
            ->parameters(['blog' => 'article']);
    });

    Route::middleware('permission:gestionar seo')->group(function () {
        Route::resource('/seo/faqs', FaqController::class)
            ->except('show')
            ->names('admin.faqs');
        Route::resource('/seo/paginas', SeoPageController::class)
            ->except('show')
            ->names('admin.seo-pages')
            ->parameters(['paginas' => 'seoPage']);
        Route::get('/seo', [SeoPageController::class, 'index'])->name('admin.seo.index');
    });

    Route::middleware('permission:gestionar configuracion')->group(function () {
        Route::get('/configuracion', [GeneralSettingsController::class, 'edit'])->name('admin.settings.index');
        Route::put('/configuracion', [GeneralSettingsController::class, 'update'])->name('admin.settings.update');
    });

    Route::middleware('permission:gestionar configuracion')->group(function () {
        Route::get('/configuracion/pagos', [PaymentSettingsController::class, 'edit'])->name('admin.payment-settings.edit');
        Route::put('/configuracion/pagos', [PaymentSettingsController::class, 'update'])->name('admin.payment-settings.update');
    });

    Route::middleware('role:super_admin')->group(function () {
        Route::get('/usuarios-y-roles', [UserController::class, 'index'])->name('admin.users.index');
        Route::get('/usuarios-y-roles/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
        Route::put('/usuarios-y-roles/{user}', [UserController::class, 'update'])->name('admin.users.update');
    });

    Route::middleware('role:super_admin|admin')->group(function () {
        Route::get('/colas', [QueueJobController::class, 'index'])->name('admin.queues.index');
        Route::get('/colas/fallidos/{uuid}', [QueueJobController::class, 'show'])->name('admin.queues.show');
        Route::post('/colas/fallidos/{uuid}/retry', [QueueJobController::class, 'retry'])->name('admin.queues.retry');
        Route::delete('/colas/fallidos/{uuid}', [QueueJobController::class, 'destroy'])->name('admin.queues.destroy');
    });
});
