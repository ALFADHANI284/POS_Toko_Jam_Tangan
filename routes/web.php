<?php

use App\Controllers\AuthController;
use App\Controllers\BrandController;
use App\Controllers\CategoryController;
use App\Controllers\CustomerController;
use App\Controllers\DashboardController;
use App\Controllers\DiscountController;
use App\Controllers\ProductController;
use App\Controllers\ReportController;
use App\Controllers\TransactionController;
use App\Controllers\UserController;
use App\Core\Router;

$router = new Router();

// Guest Routes
$router->get('/', [AuthController::class, 'showLogin'], ['guest']);
$router->get('/login', [AuthController::class, 'showLogin'], ['guest']);
$router->post('/login', [AuthController::class, 'login'], ['guest']);
$router->get('/logout', [AuthController::class, 'logout'], ['auth']);

// Dashboard Overview
$router->get('/dashboard', [DashboardController::class, 'index'], ['auth']);

// Tab Activity / POS Kasir & Transaksi
$router->get('/pos', [TransactionController::class, 'pos'], ['auth']);
$router->post('/pos/calculate', [TransactionController::class, 'calculate'], ['auth']);
$router->post('/pos/checkout', [TransactionController::class, 'checkout'], ['auth']);
$router->get('/transactions', [TransactionController::class, 'index'], ['auth']);
$router->get('/transactions/receipt/{id}', [TransactionController::class, 'receipt'], ['auth']);

// Tab Manage (CRUD Produk Jam Tangan, Kategori, Brand, Pelanggan)
$router->get('/manage', function() { header('Location: ' . url('/manage/products')); exit; }, ['auth']);

$router->get('/manage/products', [ProductController::class, 'index'], ['auth']);
$router->get('/manage/products/create', [ProductController::class, 'create'], ['auth']);
$router->post('/manage/products/store', [ProductController::class, 'store'], ['auth']);
$router->get('/manage/products/edit/{id}', [ProductController::class, 'edit'], ['auth']);
$router->post('/manage/products/update/{id}', [ProductController::class, 'update'], ['auth']);
$router->post('/manage/products/delete/{id}', [ProductController::class, 'delete'], ['auth']);

$router->get('/manage/categories', [CategoryController::class, 'index'], ['auth']);
$router->post('/manage/categories/store', [CategoryController::class, 'store'], ['auth']);
$router->post('/manage/categories/update/{id}', [CategoryController::class, 'update'], ['auth']);
$router->post('/manage/categories/delete/{id}', [CategoryController::class, 'delete'], ['auth']);

$router->get('/manage/brands', [BrandController::class, 'index'], ['auth']);
$router->post('/manage/brands/store', [BrandController::class, 'store'], ['auth']);
$router->post('/manage/brands/update/{id}', [BrandController::class, 'update'], ['auth']);
$router->post('/manage/brands/delete/{id}', [BrandController::class, 'delete'], ['auth']);

$router->get('/manage/customers', [CustomerController::class, 'index'], ['auth']);
$router->post('/manage/customers/store', [CustomerController::class, 'store'], ['auth']);
$router->post('/manage/customers/update/{id}', [CustomerController::class, 'update'], ['auth']);
$router->post('/manage/customers/delete/{id}', [CustomerController::class, 'delete'], ['auth']);

// Backward-compatibility aliases
$router->get('/products', [ProductController::class, 'index'], ['auth']);
$router->get('/products/create', [ProductController::class, 'create'], ['auth']);
$router->post('/products/store', [ProductController::class, 'store'], ['auth']);
$router->get('/products/edit/{id}', [ProductController::class, 'edit'], ['auth']);
$router->post('/products/update/{id}', [ProductController::class, 'update'], ['auth']);
$router->post('/products/delete/{id}', [ProductController::class, 'delete'], ['auth']);

$router->get('/categories', [CategoryController::class, 'index'], ['auth']);
$router->post('/categories/store', [CategoryController::class, 'store'], ['auth']);
$router->post('/categories/update/{id}', [CategoryController::class, 'update'], ['auth']);
$router->post('/categories/delete/{id}', [CategoryController::class, 'delete'], ['auth']);

$router->get('/brands', [BrandController::class, 'index'], ['auth']);
$router->post('/brands/store', [BrandController::class, 'store'], ['auth']);
$router->post('/brands/update/{id}', [BrandController::class, 'update'], ['auth']);
$router->post('/brands/delete/{id}', [BrandController::class, 'delete'], ['auth']);

$router->get('/customers', [CustomerController::class, 'index'], ['auth']);
$router->post('/customers/store', [CustomerController::class, 'store'], ['auth']);
$router->post('/customers/update/{id}', [CustomerController::class, 'update'], ['auth']);
$router->post('/customers/delete/{id}', [CustomerController::class, 'delete'], ['auth']);

// Tab Program (Diskon Bertingkat & Promosi)
$router->get('/discounts', [DiscountController::class, 'index'], ['auth']);
$router->post('/discounts/store', [DiscountController::class, 'store'], ['auth']);
$router->post('/discounts/update/{id}', [DiscountController::class, 'update'], ['auth']);
$router->post('/discounts/delete/{id}', [DiscountController::class, 'delete'], ['auth']);
$router->get('/discounts/toggle/{id}', [DiscountController::class, 'toggle'], ['auth']);

// Tab Reports (Laporan Penjualan & Analitik)
$router->get('/reports', [ReportController::class, 'index'], ['auth']);

// Tab Account / Manajemen User (Admin only)
$router->get('/users', [UserController::class, 'index'], ['auth', 'admin']);
$router->post('/users/store', [UserController::class, 'store'], ['auth', 'admin']);
$router->post('/users/update/{id}', [UserController::class, 'update'], ['auth', 'admin']);
$router->post('/users/delete/{id}', [UserController::class, 'delete'], ['auth', 'admin']);

return $router;
