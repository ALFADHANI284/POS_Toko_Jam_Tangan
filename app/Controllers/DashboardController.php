<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;

class DashboardController extends Controller
{
    private Transaction $transactionModel;
    private Product $productModel;
    private Category $categoryModel;
    private Brand $brandModel;

    public function __construct()
    {
        $this->transactionModel = new Transaction();
        $this->productModel = new Product();
        $this->categoryModel = new Category();
        $this->brandModel = new Brand();
    }

    public function index(Request $request): void
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $metrics = $this->transactionModel->getDashboardMetrics();
        $recentTransactions = $this->transactionModel->getRecentTransactions(8, $search, $status);
        $lowStockProducts = $this->productModel->getLowStock(4);
        $categories = $this->categoryModel->all('name ASC');
        $brands = $this->brandModel->all('name ASC');
        $user = Auth::user();

        $this->render('dashboard/index', [
            'title' => 'Dashboard Overview - ChronoCraft POS',
            'active_tab' => 'overview',
            'user' => $user,
            'metrics' => $metrics,
            'recentTransactions' => $recentTransactions,
            'lowStockProducts' => $lowStockProducts,
            'categories' => $categories,
            'brands' => $brands,
            'search' => $search,
            'status' => $status,
        ]);
    }
}
