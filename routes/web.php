<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageManagementController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CodeController;
use App\Http\Controllers\PackageController;

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\PaymentController;
// existing
Route::get('/', [PageManagementController::class, 'getIndexView']);
Route::get('/template', [PageManagementController::class, 'getTemplateView']);
Route::get('/contact', [PageManagementController::class, 'getContactView']);
Route::get('/preview', [PageManagementController::class, 'getPreviewView']);
Route::get('/customize', [PageManagementController::class, 'getCustomizeViewNew']);
Route::post('/downloadPdf', [PageManagementController::class, 'generateNewPdf'])->name('download.pdf');
// Route::match(['get','post'], '/downloadPdf', [PageManagementController::class, 'generateNewPdf']);



Route::get('/download/check', [PageManagementController::class, 'checkDownload'])->name('download.check');
Route::get('/check-code-session', [PageManagementController::class, 'checkDownload'])
    ->name('download.check');


    Route::post('/validate-redeem-code', [PackageController::class, 'validateRedeemCode']);
// Real download route
Route::get('/download/pdf', [PageManagementController::class, 'generateNewPdf'])->name('download.pdf');


Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');

Route::prefix('checkout')->group(function(){
    Route::post('/stripe', [CheckoutController::class, 'stripeCheckout'])->name('checkout.stripe');
    Route::post('/paypal', [CheckoutController::class, 'paypalCreate'])->name('checkout.paypal.create');
    Route::post('/paypal/capture', [CheckoutController::class, 'paypalCapture'])->name('checkout.paypal.capture');
});

Route::get('/order/success', [CheckoutController::class, 'success'])->name('order.success');
// cart & codes & packages
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/apply-code', [CartController::class, 'applyCode'])->name('cart.applyCode');
Route::post('/cart/apply-coupon', [CartController::class, 'applyCoupon'])->name('cart.applyCoupon');

Route::get('/packages', [CartController::class, 'packages'])->name('packages.index');
Route::post('/packages/buy', [PackageController::class, 'buy'])->name('packages.buy');


// Buy page
Route::get('/packages/{id}/buy', [PackageController::class, 'buy'])->name('packages.buy');

// Stripe checkout
Route::post('/packages/{id}/pay-stripe', [PaymentController::class, 'payWithStripe'])->name('packages.pay.stripe');

// Stripe webhook
Route::post('/stripe/webhook', [PaymentController::class, 'stripeWebhook'])->withoutMiddleware(['verify_csrf_token']);

// PayPal checkout
Route::post('/packages/{id}/pay-paypal', [PaymentController::class, 'payWithPaypal'])->name('packages.pay.paypal');


// code redeem API
Route::post('/code/redeem', [CodeController::class, 'redeem'])->name('code.redeem');
Route::get('/code/status/{code}', [CodeController::class, 'status'])->name('code.status');

// checkout



// Admin (protect with middleware as appropriate)
Route::prefix('admin')->middleware(['auth','can:admin'])->group(function(){
    Route::get('orders', [AdminOrderController::class,'index'])->name('admin.orders.index');
    Route::get('orders/{order}', [AdminOrderController::class,'show'])->name('admin.orders.show');
});

Route::get('/db-test', function() {
    try {
        $tables = DB::select('SHOW TABLES');
        return $tables;
    } catch (\Exception $e) {
        return $e->getMessage();
    }
});
