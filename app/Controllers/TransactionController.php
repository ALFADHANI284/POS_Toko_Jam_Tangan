<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Discount;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\PricingCalculator;
use App\Services\TransactionService;
use Exception;

class TransactionController extends Controller
{
    private Product $productModel;
    private Category $categoryModel;
    private Brand $brandModel;
    private Customer $customerModel;
    private Discount $discountModel;
    private Transaction $transactionModel;
    private TransactionService $transactionService;
    private PricingCalculator $calculator;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
        $this->brandModel = new Brand();
        $this->customerModel = new Customer();
        $this->discountModel = new Discount();
        $this->transactionModel = new Transaction();
        $this->calculator = new PricingCalculator(10.0);
        $this->transactionService = new TransactionService($this->calculator);
    }

    /**
     * Tampilan Layar Kasir POS (Point of Sale) Toko Jam Tangan.
     */
    public function pos(Request $request): void
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id') ? (int)$request->input('category_id') : null;

        $products = $this->productModel->getAllWithRelations($search, $categoryId);
        $categories = $this->categoryModel->all('name ASC');
        $brands = $this->brandModel->all('name ASC');
        $customers = $this->customerModel->all('name ASC');
        $activeDiscounts = $this->discountModel->getActiveDiscounts();

        $this->render('transactions/pos', [
            'title' => 'Mesin Kasir POS - Toko Jam Tangan',
            'active_tab' => 'activity',
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
            'customers' => $customers,
            'activeDiscounts' => $activeDiscounts,
            'search' => $search,
            'categoryId' => $categoryId,
            'taxRate' => $this->calculator->getTaxRatePercent(),
        ]);
    }

    /**
     * Endpoint API AJAX untuk kalkulasi real-time (Subtotal, Diskon Bertingkat, Pajak 10%, Grand Total, Kembalian).
     */
    public function calculate(Request $request): void
    {
        try {
            $data = $request->json();
            if (empty($data)) {
                $data = $request->all();
            }

            $items = $data['items'] ?? [];
            $discounts = $data['discounts'] ?? [];
            $cashReceived = (float)($data['cash_received'] ?? 0);

            $result = $this->calculator->computeFullTransaction($items, $discounts, $cashReceived);

            $this->json([
                'success' => true,
                'data' => $result,
            ]);
        } catch (Exception $e) {
            $this->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Memproses checkout transaksi kasir.
     */
    public function checkout(Request $request): void
    {
        try {
            $data = $request->json();
            if (empty($data)) {
                $data = $request->all();
            }

            $payload = [
                'user_id' => Auth::id() ?? 1,
                'customer_id' => !empty($data['customer_id']) ? (int)$data['customer_id'] : null,
                'customer_name' => !empty($data['customer_name']) ? trim((string)$data['customer_name']) : null,
                'items' => $data['items'] ?? [],
                'discounts' => $data['discounts'] ?? [],
                'payment_method' => $data['payment_method'] ?? 'cash',
                'cash_received' => (float)($data['cash_received'] ?? 0),
                'notes' => $data['notes'] ?? null,
            ];

            $result = $this->transactionService->createTransaction($payload);

            if ($request->isAjax()) {
                $this->json([
                    'success' => true,
                    'message' => 'Transaksi berhasil diproses!',
                    'data' => [
                        'transaction_id' => $result['id'],
                        'invoice_no' => $result['invoice_no'],
                        'redirect_url' => url('/transactions/receipt/' . $result['id']),
                        'receipt' => $result['details'],
                    ],
                ]);
            } else {
                $this->flash('success', "Transaksi {$result['invoice_no']} berhasil diselesaikan!");
                $this->redirect(url('/transactions/receipt/' . $result['id']));
            }
        } catch (Exception $e) {
            if ($request->isAjax()) {
                $this->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 422);
            } else {
                $this->flash('error', $e->getMessage());
                $this->back();
            }
        }
    }

    /**
     * Riwayat Seluruh Transaksi Penjualan.
     */
    public function index(Request $request): void
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $transactions = $this->transactionModel->getRecentTransactions(50, $search, $status);

        $this->render('transactions/index', [
            'title' => 'Riwayat Transaksi Penjualan',
            'active_tab' => 'activity',
            'transactions' => $transactions,
            'search' => $search,
            'status' => $status,
        ]);
    }

    /**
     * Nota / Struk Kasir & Invoice Penjualan Jam Tangan.
     */
    public function receipt(Request $request, int $id): void
    {
        $transaction = $this->transactionModel->findWithDetails($id);
        if (!$transaction) {
            $this->flash('error', 'Transaksi tidak ditemukan.');
            $this->redirect('/transactions');
        }

        $this->render('transactions/receipt', [
            'title' => 'Struk Penjualan - ' . $transaction['invoice_no'],
            'active_tab' => 'activity',
            'transaction' => $transaction,
        ]);
    }
}
