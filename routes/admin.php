<?php

use App\Http\Controllers\Admin\AdminNotificationController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\BlogArticleController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DashboardExportController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\GeneralSettingsController;
use App\Http\Controllers\Admin\HomeSectionController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\InventoryMovementController;
use App\Http\Controllers\Admin\MasterProductImportController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentProofController;
use App\Http\Controllers\Admin\PaymentSettingsController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductPriceController;
use App\Http\Controllers\Admin\ProductAttributeGroupController;
use App\Http\Controllers\Admin\ProductOptionGroupController;
use App\Http\Controllers\Admin\ProductQuestionController;
use App\Http\Controllers\Admin\ProductReviewController;
use App\Http\Controllers\Admin\ProductTagController;
use App\Http\Controllers\Admin\PricingRuleController;
use App\Http\Controllers\Admin\QueueJobController;
use App\Http\Controllers\Admin\ReturnRequestController;
use App\Http\Controllers\Admin\SeoPageController;
use App\Http\Controllers\Admin\ShippingMethodController;
use App\Http\Controllers\Admin\ShippingZoneController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('/dashboard', DashboardController::class)->name('admin.dashboard');
    Route::get('/dashboard/export/csv', DashboardExportController::class)->name('admin.dashboard.export.csv');
    Route::get('/dashboard/export/pdf', DashboardExportController::class)->name('admin.dashboard.export.pdf');
    Route::get('/notificaciones', [AdminNotificationController::class, 'index'])->name('admin.notifications.index');
    Route::patch('/notificaciones/read-all', [AdminNotificationController::class, 'readAll'])->name('admin.notifications.read-all');
    Route::patch('/notificaciones/{adminNotification}/read', [AdminNotificationController::class, 'read'])->name('admin.notifications.read');
    Route::delete('/notificaciones/{adminNotification}', [AdminNotificationController::class, 'destroy'])->name('admin.notifications.destroy');

    Route::middleware('permission:gestionar productos')->group(function () {
        Route::patch('/productos/{product}/toggle', [ProductController::class, 'toggle'])->name('admin.products.toggle');
        Route::patch('/productos/{product}/feature', [ProductController::class, 'feature'])->name('admin.products.feature');
        Route::post('/productos/precios/preview', [ProductPriceController::class, 'preview'])->name('admin.products.pricing.preview');
        Route::post('/productos/precios/apply', [ProductPriceController::class, 'apply'])->name('admin.products.pricing.apply');
        Route::get('/productos/importar-exportar', [ProductPriceController::class, 'importExport'])->name('admin.products.import-export');
        Route::get('/productos/exportar', [ProductPriceController::class, 'export'])->name('admin.products.import-export.export');
        Route::post('/productos/importar', [ProductPriceController::class, 'import'])->name('admin.products.import-export.import');
        Route::get('/importador-maestro', [MasterProductImportController::class, 'index'])->name('admin.master-import.index');
        Route::get('/importador-maestro/plantilla', [MasterProductImportController::class, 'template'])->name('admin.master-import.template');
        Route::get('/importador-maestro/plantilla-ejemplo', [MasterProductImportController::class, 'template'])->defaults('example', true)->name('admin.master-import.template.example');
        Route::post('/importador-maestro/preview', [MasterProductImportController::class, 'preview'])->name('admin.master-import.preview');
        Route::post('/importador-maestro/aplicar', [MasterProductImportController::class, 'apply'])->name('admin.master-import.apply');
        Route::patch('/reglas-precios/{pricingRule}/toggle', [PricingRuleController::class, 'toggle'])->name('admin.pricing-rules.toggle');
        Route::resource('/reglas-precios', PricingRuleController::class)
            ->except('show')
            ->names('admin.pricing-rules')
            ->parameters([
                'reglas-precios' => 'pricingRule',
            ]);
        Route::get('/opiniones', [ProductReviewController::class, 'index'])->name('admin.product-reviews.index');
        Route::patch('/opiniones/{productReview}', [ProductReviewController::class, 'update'])->name('admin.product-reviews.update');
        Route::delete('/opiniones/{productReview}', [ProductReviewController::class, 'destroy'])->name('admin.product-reviews.destroy');
        Route::get('/preguntas-producto', [ProductQuestionController::class, 'index'])->name('admin.product-questions.index');
        Route::patch('/preguntas-producto/{productQuestion}', [ProductQuestionController::class, 'update'])->name('admin.product-questions.update');
        Route::delete('/preguntas-producto/{productQuestion}', [ProductQuestionController::class, 'destroy'])->name('admin.product-questions.destroy');
        Route::resource('/productos', ProductController::class)
            ->except('show')
            ->names('admin.products')
            ->parameters([
                'productos' => 'product',
            ]);

        Route::patch('/variantes/opciones/{productOptionGroup}/toggle', [ProductOptionGroupController::class, 'toggle'])->name('admin.product-option-groups.toggle');
        Route::post('/variantes/opciones/{productOptionGroup}/valores', [ProductOptionGroupController::class, 'storeValue'])->name('admin.product-option-groups.values.store');
        Route::patch('/variantes/opciones/{productOptionGroup}/valores/{productOptionValue}', [ProductOptionGroupController::class, 'updateValue'])->name('admin.product-option-groups.values.update');
        Route::delete('/variantes/opciones/{productOptionGroup}/valores/{productOptionValue}', [ProductOptionGroupController::class, 'destroyValue'])->name('admin.product-option-groups.values.destroy');
        Route::resource('/variantes/opciones', ProductOptionGroupController::class)
            ->except('show')
            ->names('admin.product-option-groups')
            ->parameters([
                'opciones' => 'productOptionGroup',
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

    Route::middleware('permission:gestionar etiquetas')->group(function () {
        Route::patch('/etiquetas/{productTag}/toggle', [ProductTagController::class, 'toggle'])->name('admin.product-tags.toggle');
        Route::resource('/etiquetas', ProductTagController::class)
            ->except('show')
            ->names('admin.product-tags')
            ->parameters([
                'etiquetas' => 'productTag',
            ]);
    });

    Route::middleware('permission:gestionar atributos')->group(function () {
        Route::patch('/atributos-tecnicos/{productAttributeGroup}/toggle', [ProductAttributeGroupController::class, 'toggle'])->name('admin.product-attribute-groups.toggle');
        Route::post('/atributos-tecnicos/{productAttributeGroup}/atributos', [ProductAttributeGroupController::class, 'storeAttribute'])->name('admin.product-attribute-groups.attributes.store');
        Route::patch('/atributos-tecnicos/{productAttributeGroup}/atributos/{attribute}', [ProductAttributeGroupController::class, 'updateAttribute'])->name('admin.product-attribute-groups.attributes.update');
        Route::delete('/atributos-tecnicos/{productAttributeGroup}/atributos/{attribute}', [ProductAttributeGroupController::class, 'destroyAttribute'])->name('admin.product-attribute-groups.attributes.destroy');
        Route::patch('/atributos-tecnicos/{productAttributeGroup}/atributos/{attribute}/toggle', [ProductAttributeGroupController::class, 'toggleAttribute'])->name('admin.product-attribute-groups.attributes.toggle');
        Route::resource('/atributos-tecnicos', ProductAttributeGroupController::class)
            ->except('show')
            ->names('admin.product-attribute-groups')
            ->parameters([
                'atributos-tecnicos' => 'productAttributeGroup',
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
        Route::get('/pedidos/{order:number}/imprimir', [OrderController::class, 'printable'])->name('admin.orders.print');
        Route::get('/pedidos/{order:number}/pdf', [OrderController::class, 'pdf'])->name('admin.orders.pdf');
        Route::patch('/pedidos/{order:number}', [OrderController::class, 'update'])->name('admin.orders.update');
        Route::patch('/pedidos/{order:number}/cancelar', [OrderController::class, 'cancel'])->name('admin.orders.cancel');
        Route::get('/devoluciones', [ReturnRequestController::class, 'index'])->name('admin.returns.index');
        Route::get('/devoluciones/{returnRequest}', [ReturnRequestController::class, 'show'])->name('admin.returns.show');
        Route::patch('/devoluciones/{returnRequest}', [ReturnRequestController::class, 'update'])->name('admin.returns.update');
        Route::patch('/cupones/{coupon}/toggle', [CouponController::class, 'toggle'])->name('admin.coupons.toggle');
        Route::resource('/cupones', CouponController::class)
            ->except('show')
            ->names('admin.coupons')
            ->parameters([
                'cupones' => 'coupon',
            ]);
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
        Route::patch('/banners/{banner}/toggle', [BannerController::class, 'toggle'])->name('admin.banners.toggle');
        Route::resource('/banners', BannerController::class)
            ->except('show')
            ->names('admin.banners');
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
        Route::patch('/home-builder/reorder', [HomeSectionController::class, 'reorder'])->name('admin.home-builder.reorder');
        Route::patch('/home-builder/{homeSection}/toggle', [HomeSectionController::class, 'toggle'])->name('admin.home-builder.toggle');
        Route::post('/home-builder/{homeSection}/duplicate', [HomeSectionController::class, 'duplicate'])->name('admin.home-builder.duplicate');
        Route::patch('/home-builder/{homeSection}/move/{direction}', [HomeSectionController::class, 'move'])->name('admin.home-builder.move');
        Route::get('/home-builder/{homeSection}/preview', [HomeSectionController::class, 'preview'])->name('admin.home-builder.preview');
        Route::resource('/home-builder', HomeSectionController::class)
            ->except('show')
            ->names('admin.home-builder')
            ->parameters([
                'home-builder' => 'homeSection',
            ]);
        Route::patch('/envios/metodos/{shippingMethod}/toggle', [ShippingMethodController::class, 'toggle'])->name('admin.shipping-methods.toggle');
        Route::resource('/envios/metodos', ShippingMethodController::class)
            ->except('show')
            ->names('admin.shipping-methods')
            ->parameters([
                'metodos' => 'shippingMethod',
            ]);
        Route::patch('/envios/zonas/{shippingZone}/toggle', [ShippingZoneController::class, 'toggle'])->name('admin.shipping-zones.toggle');
        Route::resource('/envios/zonas', ShippingZoneController::class)
            ->except('show')
            ->names('admin.shipping-zones')
            ->parameters([
                'zonas' => 'shippingZone',
            ]);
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
