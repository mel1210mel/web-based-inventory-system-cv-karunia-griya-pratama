<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    HomeController,
    AuthController,
    DashboardController,
    DashboardExportController,
    ItemController,
    SupplierController,
    StockInController,
    StockOutController,
    ProductReturnController,
    ReportController,
    AdminApprovalController,
    SupplierStockInController,
    CustomerController,
    PurchaseOrderController,
    SupplierPOController
};

/* ========= PUBLIC ========= */
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/login',  [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/* ========= DASHBOARD (admin + owner) ========= */
Route::middleware(['auth', 'checkrole:admin,owner'])->group(function () {
    Route::get('/dashboard',              [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/reports',                [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/print',          [ReportController::class, 'print'])->name('reports.print');
    Route::get('/dashboard/export-pdf',   [DashboardExportController::class, 'exportPDF'])->name('dashboard.export.pdf');
    Route::get('/dashboard/export-excel', [DashboardExportController::class, 'exportExcel'])->name('dashboard.export.excel');
});

/* ========= ADMIN ONLY ========= */
Route::middleware(['auth', 'checkrole:admin'])->group(function () {
    Route::resource('items',     ItemController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('stock-in',  StockInController::class);
    Route::resource('stock-out', StockOutController::class);
    Route::resource('returns',   ProductReturnController::class)->parameters(['returns' => 'productReturn']);

    // Admin - Purchase Order (PO)
    Route::resource('purchase-orders', PurchaseOrderController::class)->names([
        'index'  => 'purchase-orders.index',
        'create' => 'purchase-orders.create',
        'store'  => 'purchase-orders.store',
        'show'   => 'purchase-orders.show',
    ]);

    // Approval stok
    Route::prefix('admin/approvals')->group(function () {
        Route::get('/',                   [AdminApprovalController::class, 'index'])->name('admin.approvals.index');
        Route::post('/approve-in/{id}',  [AdminApprovalController::class, 'approveStockIn'])->name('admin.approvals.approve-in');
        Route::post('/approve-out/{id}', [AdminApprovalController::class, 'approveStockOut'])->name('admin.approvals.approve-out');
    });

    Route::put('/stock-in/{id}/approve',  [StockInController::class, 'approve'])->name('stock-in.approve');
    Route::put('/stock-out/{id}/approve', [StockOutController::class, 'approve'])->name('stock-out.approve');
});

/* ========= CUSTOMER ONLY ========= */
Route::middleware(['auth', 'checkrole:customer'])->prefix('customer')->group(function () {
    Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('customer.dashboard');
    Route::get('/stock-out/create', [StockOutController::class, 'create'])->name('customer.stock-out.create');
    Route::post('/stock-out',       [StockOutController::class, 'store'])->name('customer.stock-out.store');
});

/* ========= ADMIN + CUSTOMER ========= */
Route::middleware(['auth', 'checkrole:admin,customer'])->group(function () {
    Route::get('/stock-out/create', [StockOutController::class, 'create'])->name('stock-out.create');
    Route::post('/stock-out',       [StockOutController::class, 'store'])->name('stock-out.store');
});

/* ========= SUPPLIER ========= */
Route::middleware(['auth', 'checkrole:supplier'])->prefix('supplier')->group(function () {
    Route::get('/dashboard',          [SupplierStockInController::class, 'dashboard'])->name('supplier.dashboard');
    Route::get('/input-barang',       [SupplierStockInController::class, 'create'])->name('supplier.stockin.create');
    Route::post('/input-barang',      [SupplierStockInController::class, 'store'])->name('supplier.stockin.store');

    // ✅ Perbaikan route agar menggunakan SupplierPOController dan mengirimkan $purchaseOrders
    Route::get('/po',                 [SupplierPOController::class, 'index'])->name('supplier.po.index');
    Route::get('/po/{id}/respond',    [SupplierPOController::class, 'respond'])->name('supplier.po.respond');
    Route::post('/po/{id}/respond',   [SupplierPOController::class, 'store'])->name('supplier.po.store');

    // Import multiple stock-in dari file
    Route::post('/stock-in/multiple', [StockInController::class, 'storeMultiple'])->name('stock-in.storeMultiple');

    // Retur barang dari admin ke supplier
    Route::get('/retur-barang', [ProductReturnController::class, 'supplierReturns'])->name('supplier.returns');
});


/* ========= CUSTOMER + SUPPLIER ========= */
Route::middleware(['auth', 'checkrole:customer,supplier'])->group(function () {
    Route::get('/returns/customer/create', [ProductReturnController::class, 'createByCustomer'])->name('returns.customer.create');
    Route::post('/returns/customer/store', [ProductReturnController::class, 'storeByCustomer'])->name('returns.customer.store');
});
