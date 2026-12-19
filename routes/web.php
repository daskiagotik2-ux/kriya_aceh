<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\Admin\AdminActivityLogController;
use App\Http\Controllers\Admin\ArtisanStoryController as AdminArtisanStoryController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\HomepageBannerController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductModerationController;
use App\Http\Controllers\Admin\PromoCampaignController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReviewModerationController;
use App\Http\Controllers\Admin\SellerVerificationController;
use App\Http\Controllers\Admin\ShippingRateController;
use App\Http\Controllers\Admin\SiteSettingsController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ArtisanStoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IntroController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PreferenceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductHistoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboardController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\Seller\ProductController as SellerProductController;
use App\Http\Controllers\Seller\ReportController as SellerReportController;
use App\Http\Controllers\Seller\ReviewController as SellerReviewController;
use App\Http\Controllers\Seller\ShippingLabelController;
use App\Http\Controllers\SellerProfileController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\ThemePreferenceController;
use App\Http\Controllers\WishlistController;
use App\Services\SiteSettingsService;
use Illuminate\Support\Facades\Route;

Route::get('/', [IntroController::class, 'show'])->name('landing');
Route::get('/beranda', HomeController::class)->name('home');
Route::get('/media/background-music', function (SiteSettingsService $settings) {
    $path = $settings->backgroundMusicPath();
    $filePath = $path ? realpath(public_path($path)) : false;
    $audioDirectory = realpath(public_path('audio'));

    abort_unless(
        $filePath
        && $audioDirectory
        && str_starts_with($filePath, $audioDirectory.DIRECTORY_SEPARATOR)
        && is_file($filePath),
        404
    );

    return response()->file($filePath, ['Content-Type' => 'audio/mpeg']);
})->name('media.background-music');
Route::post('/preferences', [PreferenceController::class, 'update'])->name('preferences.update');
Route::get('/sitemap.xml', SitemapController::class)->name('seo.sitemap');
Route::get('/robots.txt', function () {
    return response("User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /seller/\nDisallow: /dashboard\nDisallow: /pengaturan-akun\nDisallow: /keranjang\nDisallow: /checkout\nDisallow: /pesanan\nDisallow: /favorit\nDisallow: /alamat\nDisallow: /riwayat-dilihat\nSitemap: ".route('seo.sitemap')."\n")
        ->header('Content-Type', 'text/plain; charset=UTF-8');
})->name('seo.robots');
Route::post('/intro/enter', [IntroController::class, 'enter'])->name('intro.enter');
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/saran', [ProductController::class, 'suggest'])->middleware('throttle:30,1')->name('products.suggest');
Route::get('/produk/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/kategori/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/pengrajin', [SellerProfileController::class, 'index'])->name('sellers.index');
Route::get('/pengrajin/{seller:slug}', [SellerProfileController::class, 'show'])->name('sellers.show');
Route::get('/cerita', [ArtisanStoryController::class, 'index'])->name('stories.index');
Route::get('/cerita/{story:slug}', [ArtisanStoryController::class, 'show'])->name('stories.show');
Route::get('/lacak-pesanan', [OrderController::class, 'trackForm'])->name('orders.track');
Route::post('/lacak-pesanan', [OrderController::class, 'track'])->name('orders.track.search');
Route::patch('/pesanan/{order}/batalkan', [OrderController::class, 'cancel'])->name('orders.cancel');
Route::post('/pesanan/{order}/bukti-pembayaran', [OrderController::class, 'replacePayment'])->name('orders.payment.replace');
Route::get('/pesanan/{order}/bukti-pembayaran', [OrderController::class, 'paymentProof'])->name('orders.payment-proof');
Route::view('/tentang', 'pages.about')->name('pages.about');
Route::view('/cara-belanja', 'pages.how-to-shop')->name('pages.how-to-shop');
Route::view('/cara-jualan', 'pages.how-to-sell')->name('pages.how-to-sell');
Route::view('/faq', 'pages.faq')->name('pages.faq');
Route::view('/kebijakan', 'pages.policies')->name('pages.policies');
Route::view('/kontak', 'pages.contact')->name('pages.contact');
Route::post('/kontak', [ContactController::class, 'send'])->name('pages.contact.send');

Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/{product}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/keranjang/item/{item}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/item/{item}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::delete('/keranjang/item', [CartController::class, 'destroySelected'])->name('cart.items.destroy');
Route::delete('/keranjang', [CartController::class, 'clear'])->name('cart.clear');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/sukses/{order}', [CheckoutController::class, 'success'])->name('checkout.success');

Route::middleware('auth')->group(function () {
    Route::patch('/pengaturan/tema', [ThemePreferenceController::class, 'update'])
        ->middleware('throttle:20,1')
        ->name('theme.update');
    Route::get('/pengaturan-akun', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/pengaturan-akun', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/pengaturan-akun', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:buyer,seller'])->group(function () {
    Route::get('/favorit', [WishlistController::class, 'index'])->name('wishlists.index');
    Route::post('/favorit/{product:slug}', [WishlistController::class, 'store'])->name('wishlists.store');
    Route::delete('/favorit/{product:slug}', [WishlistController::class, 'destroy'])->name('wishlists.destroy');
    Route::get('/alamat', [AddressController::class, 'index'])->name('addresses.index');
    Route::post('/alamat', [AddressController::class, 'store'])->name('addresses.store');
    Route::patch('/alamat/{address}', [AddressController::class, 'update'])->name('addresses.update');
    Route::delete('/alamat/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');
    Route::get('/riwayat-dilihat', [ProductHistoryController::class, 'index'])->name('products.history');
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/pesanan/{order}/invoice', [InvoiceController::class, 'show'])->name('orders.invoice');
    Route::get('/pesanan/{order}/invoice/pdf', [InvoiceController::class, 'download'])->name('orders.invoice.pdf');
    Route::patch('/pesanan/{order}/selesai', [OrderController::class, 'complete'])->name('orders.complete');
    Route::post('/pesanan/{order}/produk/{product}/ulasan', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/daftar-toko', [SellerDashboardController::class, 'applyForm'])->name('seller.apply');
    Route::post('/daftar-toko', [SellerDashboardController::class, 'apply'])->name('seller.apply.store');
});

Route::prefix('seller')->name('seller.')->middleware(['auth', 'role:buyer,seller'])->group(function () {
    Route::get('/products', [SellerProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [SellerProductController::class, 'create'])->name('products.create');
});

Route::prefix('seller')->name('seller.')->middleware(['auth', 'role:seller'])->group(function () {
    Route::get('/', [SellerDashboardController::class, 'index'])->name('dashboard');
    Route::patch('/products/stock', [SellerProductController::class, 'bulkUpdateStock'])->name('products.bulk-stock');
    Route::post('/products/{product}/images', [SellerProductController::class, 'storeImage'])->name('products.images.store');
    Route::resource('products', SellerProductController::class)->except(['show', 'index', 'create']);
    Route::get('/reviews', [SellerReviewController::class, 'index'])->name('reviews.index');
    Route::put('/reviews/{review}/reply', [SellerReviewController::class, 'reply'])->name('reviews.reply');
    Route::get('/reports', [SellerReportController::class, 'index'])->name('reports.index');
    Route::get('/orders', [SellerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [SellerOrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/label.pdf', [ShippingLabelController::class, 'download'])->name('orders.label');
    Route::patch('/orders/{order}', [SellerOrderController::class, 'update'])->name('orders.update');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/sellers', [SellerVerificationController::class, 'index'])->name('sellers.index');
    Route::get('/sellers/{seller}', [SellerVerificationController::class, 'show'])->name('sellers.show');
    Route::patch('/sellers/{seller}', [SellerVerificationController::class, 'update'])->name('sellers.update');
    Route::resource('categories', AdminCategoryController::class)->except('show');
    Route::resource('stories', AdminArtisanStoryController::class)->except('show');
    Route::resource('shipping-rates', ShippingRateController::class)->except('show');
    Route::get('/products', [ProductModerationController::class, 'index'])->name('products.index');
    Route::patch('/products/{product}/moderation', [ProductModerationController::class, 'update'])->name('products.moderation');
    Route::get('/reviews', [ReviewModerationController::class, 'index'])->name('reviews.index');
    Route::patch('/reviews/{review}/moderation', [ReviewModerationController::class, 'update'])->name('reviews.moderation');
    Route::resource('promotions', PromoCampaignController::class)->except(['show', 'destroy']);
    Route::resource('banners', HomepageBannerController::class)->except('show');
    Route::get('/settings', [SiteSettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SiteSettingsController::class, 'update'])->name('settings.update');
    Route::get('/activity-logs', [AdminActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}/payment-proof', [AdminOrderController::class, 'paymentProof'])->name('orders.payment-proof');
    Route::patch('/orders/{order}/verify-payment', [AdminOrderController::class, 'verifyPayment'])->name('orders.verify-payment');
    Route::patch('/orders/{order}/reject-payment', [AdminOrderController::class, 'rejectPayment'])->name('orders.reject-payment');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/orders.csv', [ReportController::class, 'exportOrders'])->name('reports.orders.export');
});

Route::view('/dashboard', 'dashboard')->middleware('auth')->name('dashboard');

require __DIR__.'/auth.php';
