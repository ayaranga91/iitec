<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CartCouponController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Store\BlogController;
use App\Http\Controllers\Store\BrandController;
use App\Http\Controllers\Store\CatalogController;
use App\Http\Controllers\Store\OfferController;
use App\Http\Controllers\Store\PageController;
use App\Http\Controllers\Store\ProductQuestionController;
use App\Http\Controllers\Store\ProductReviewController;
use App\Http\Controllers\Store\ProductTagController;
use App\Http\Controllers\Store\SearchController;
use App\Http\Controllers\Store\WishlistController;
use App\Services\SitemapService;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/catalogo', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/categoria/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/producto/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::post('/producto/{product:slug}/opiniones', [ProductReviewController::class, 'store'])->middleware('auth')->name('products.reviews.store');
Route::post('/producto/{product:slug}/preguntas', [ProductQuestionController::class, 'store'])->name('products.questions.store');
Route::get('/marca/{brand:slug}', [BrandController::class, 'show'])->name('brands.show');
Route::get('/tag/{productTag:slug}', [ProductTagController::class, 'show'])->name('tags.show');
Route::get('/marcas', [BrandController::class, 'index'])->name('brands.index');
Route::get('/ofertas', [OfferController::class, 'index'])->name('offers.index');
Route::get('/buscar', [SearchController::class, 'index'])->name('search.index');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/categoria/{blogCategory:slug}', [BlogController::class, 'category'])->name('blog.category');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/contacto', [PageController::class, 'contact'])->name('pages.contact');
Route::get('/nosotros', [PageController::class, 'about'])->name('pages.about');
Route::get('/politicas/{page}', [PageController::class, 'policy'])->name('pages.policy');
Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
Route::post('/carrito/agregar/{product}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/carrito/item/{item}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/carrito/item/{item}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::delete('/carrito', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/carrito/cupon', [CartCouponController::class, 'store'])->name('cart.coupon.store');
Route::delete('/carrito/cupon', [CartCouponController::class, 'destroy'])->name('cart.coupon.destroy');
Route::get('/comparar', [CompareController::class, 'index'])->name('compare.index');
Route::post('/comparar/{product}', [CompareController::class, 'store'])->name('compare.store');
Route::delete('/comparar/{product}', [CompareController::class, 'destroy'])->name('compare.destroy');
Route::delete('/comparar', [CompareController::class, 'clear'])->name('compare.clear');
Route::get('/favoritos', [WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/favoritos/{product}', [WishlistController::class, 'store'])->name('wishlist.store');
Route::delete('/favoritos/{product}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('auth')->name('checkout.store');
Route::get('/checkout/confirmado/{order:number}', [CheckoutController::class, 'success'])->name('checkout.success');

Route::get('/sitemap.xml', function (SitemapService $sitemapService) {
    return response()
        ->view('seo.sitemap', $sitemapService->build())
        ->header('Content-Type', 'application/xml');
})->name('sitemap');
