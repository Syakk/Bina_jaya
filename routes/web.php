<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\CustomerAccessController;
use App\Http\Controllers\CustomerDeliveryLocationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeAccessController;
use App\Http\Controllers\EmployeeOrderController;
use App\Http\Controllers\OwnerDeliveryPricingController;
use App\Http\Controllers\OwnerPaymentMethodController;
use App\Http\Controllers\SalesReportController;
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\TransaksiController;
use App\Http\Middleware\EnsureEmployee;
use App\Http\Middleware\EnsureEmployeeRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'home'])->name('store.home');
Route::get('/pegawai/masuk', [EmployeeAccessController::class, 'show'])->name('employee.login');
Route::post('/pegawai/masuk', [EmployeeAccessController::class, 'store'])->middleware('throttle:6,1')->name('employee.access');
Route::middleware(EnsureEmployee::class)->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pegawai/pesanan-online', [EmployeeOrderController::class, 'index'])
        ->middleware(EnsureEmployeeRole::class.':employee')
        ->name('employee.orders');
    Route::get('/owner/pesanan-online', [EmployeeOrderController::class, 'index'])
        ->middleware(EnsureEmployeeRole::class.':owner')
        ->name('owner.orders');
    Route::get('/owner/pembayaran', [OwnerPaymentMethodController::class, 'index'])
        ->middleware(EnsureEmployeeRole::class.':owner')
        ->name('owner.payment-methods.index');
    Route::post('/owner/pembayaran', [OwnerPaymentMethodController::class, 'store'])
        ->middleware(EnsureEmployeeRole::class.':owner')
        ->name('owner.payment-methods.store');
    Route::put('/owner/pembayaran/{paymentMethod}', [OwnerPaymentMethodController::class, 'update'])
        ->middleware(EnsureEmployeeRole::class.':owner')
        ->name('owner.payment-methods.update');
    Route::delete('/owner/pembayaran/{paymentMethod}', [OwnerPaymentMethodController::class, 'destroy'])
        ->middleware(EnsureEmployeeRole::class.':owner')
        ->name('owner.payment-methods.destroy');
    Route::get('/owner/pengaturan-ongkir', [OwnerDeliveryPricingController::class, 'index'])
        ->middleware(EnsureEmployeeRole::class.':owner')
        ->name('owner.delivery-pricing.index');
    Route::put('/owner/pengaturan-ongkir', [OwnerDeliveryPricingController::class, 'update'])
        ->middleware(EnsureEmployeeRole::class.':owner')
        ->name('owner.delivery-pricing.update');
    Route::patch('/pesanan-online/{order}', [EmployeeOrderController::class, 'update'])->name('employee.orders.update');
    Route::get('/pesanan-online/{order}/bukti-pembayaran', [EmployeeOrderController::class, 'paymentProof'])->name('employee.orders.payment-proof');
    Route::get('/laporan', [SalesReportController::class, 'index'])->name('reports.sales');
    Route::get('/laporan/pratinjau', [SalesReportController::class, 'preview'])->name('reports.preview');
    Route::get('/laporan/ekspor', [SalesReportController::class, 'export'])->name('reports.export');
    Route::get('/pegawai/barang', [BarangController::class, 'index'])
        ->middleware(EnsureEmployeeRole::class.':employee')
        ->name('employee.barang.index');
    Route::get('/owner/barang', [BarangController::class, 'index'])
        ->middleware(EnsureEmployeeRole::class.':owner')
        ->name('owner.barang.index');
    Route::middleware(EnsureEmployeeRole::class.':owner')->group(function (): void {
        Route::resource('barang', BarangController::class)->except(['show', 'index']);
        Route::patch('barang/{barang}/stok', [BarangController::class, 'updateStok'])->name('barang.update-stok');
    });
    Route::get('/pegawai/transaksi', [TransaksiController::class, 'index'])
        ->middleware(EnsureEmployeeRole::class.':employee')
        ->name('employee.transaksi.index');
    Route::get('/owner/transaksi', [TransaksiController::class, 'index'])
        ->middleware(EnsureEmployeeRole::class.':owner')
        ->name('owner.transaksi.index');
    Route::get('/pegawai/kasir', [TransaksiController::class, 'create'])
        ->middleware(EnsureEmployeeRole::class.':employee')
        ->name('employee.transaksi.create');
    Route::post('/pegawai/kasir', [TransaksiController::class, 'store'])
        ->middleware(EnsureEmployeeRole::class.':employee')
        ->name('employee.transaksi.store');
    Route::get('/owner/kasir', [TransaksiController::class, 'create'])
        ->middleware(EnsureEmployeeRole::class.':owner')
        ->name('owner.transaksi.create');
    Route::post('/owner/kasir', [TransaksiController::class, 'store'])
        ->middleware(EnsureEmployeeRole::class.':owner')
        ->name('owner.transaksi.store');
});
Route::get('/katalog', [StorefrontController::class, 'catalog'])->name('store.catalog');
Route::get('/produk/{product}', [StorefrontController::class, 'product'])->name('store.product');
Route::post('/bandingkan/{product}', [StorefrontController::class, 'toggleCompare'])->name('store.compare.toggle');
Route::get('/bandingkan', [StorefrontController::class, 'compare'])->name('store.compare');
Route::get('/keranjang', [StorefrontController::class, 'cart'])->name('store.cart');
Route::post('/keranjang/{product}', [StorefrontController::class, 'addCart'])->name('store.cart.add');
Route::patch('/keranjang/{product}', [StorefrontController::class, 'updateCart'])->name('store.cart.update');
Route::get('/checkout', [StorefrontController::class, 'checkout'])->middleware('auth')->name('store.checkout');
Route::post('/checkout', [StorefrontController::class, 'placeOrder'])->middleware('auth')->name('store.order.store');
Route::get('/pesanan/{order}', [StorefrontController::class, 'status'])->middleware('auth')->name('store.status');
Route::get('/pesanan/{order}/bukti', [StorefrontController::class, 'receipt'])->middleware('auth')->name('store.receipt');
Route::post('/pesanan/{order}/bukti-pembayaran', [StorefrontController::class, 'uploadProof'])->middleware('auth')->name('store.payment-proof');
Route::get('/akun/masuk', [CustomerAccessController::class, 'showLogin'])->name('login');
Route::get('/akun/daftar', [CustomerAccessController::class, 'showRegister'])->name('store.register.show');
Route::get('/akun', [StorefrontController::class, 'account'])->name('store.account');
Route::post('/akun/masuk', [CustomerAccessController::class, 'login'])->middleware('throttle:6,1')->name('store.login');
Route::post('/akun/daftar', [CustomerAccessController::class, 'register'])->middleware('throttle:6,1')->name('store.register');
Route::post('/akun/keluar', [CustomerAccessController::class, 'logout'])->middleware('auth')->name('store.logout');
Route::put('/akun', [StorefrontController::class, 'saveAccount'])->middleware('auth')->name('store.account.update');
Route::post('/akun/lokasi-pengiriman', [CustomerDeliveryLocationController::class, 'store'])->middleware('auth')->name('store.delivery-locations.store');
Route::put('/akun/lokasi-pengiriman/{deliveryLocation}', [CustomerDeliveryLocationController::class, 'update'])->middleware('auth')->name('store.delivery-locations.update');
Route::delete('/akun/lokasi-pengiriman/{deliveryLocation}', [CustomerDeliveryLocationController::class, 'destroy'])->middleware('auth')->name('store.delivery-locations.destroy');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
})->name('logout');
