<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Transaction;

class ReportController extends Controller
{
    private Transaction $transactionModel;

    public function __construct()
    {
        $this->transactionModel = new Transaction();
    }

    public function index(Request $request): void
    {
        $startDate = $request->input('start_date', date('Y-m-01'));
        $endDate = $request->input('end_date', date('Y-m-d'));

        // Query ringkasan laporan
        $summarySql = "SELECT
                        COUNT(id) AS total_orders,
                        COALESCE(SUM(subtotal), 0) AS total_subtotal,
                        COALESCE(SUM(discount_total), 0) AS total_discount,
                        COALESCE(SUM(taxable_amount), 0) AS total_taxable,
                        COALESCE(SUM(tax_amount), 0) AS total_tax,
                        COALESCE(SUM(grand_total), 0) AS total_grand
                       FROM transactions
                       WHERE status = 'completed'
                       AND DATE(created_at) BETWEEN :sdate AND :edate";
        $summary = $this->transactionModel->fetchOne($summarySql, [
            'sdate' => $startDate,
            'edate' => $endDate,
        ]);

        // Produk Terlaris (Top Selling Watches)
        $topProductsSql = "SELECT
                            ti.product_id, ti.product_code, ti.product_name,
                            SUM(ti.quantity) AS total_qty_sold,
                            SUM(ti.subtotal) AS total_sales,
                            SUM((ti.price - ti.cost_price) * ti.quantity) AS estimated_profit
                           FROM transaction_items ti
                           JOIN transactions t ON ti.transaction_id = t.id
                           WHERE t.status = 'completed'
                           AND DATE(t.created_at) BETWEEN :sdate AND :edate
                           GROUP BY ti.product_id, ti.product_code, ti.product_name
                           ORDER BY total_qty_sold DESC
                           LIMIT 10";
        $topProducts = $this->transactionModel->fetchAll($topProductsSql, [
            'sdate' => $startDate,
            'edate' => $endDate,
        ]);

        // Transaksi per metode pembayaran
        $paymentMethodsSql = "SELECT payment_method, COUNT(*) AS count, SUM(grand_total) AS total
                              FROM transactions
                              WHERE status = 'completed'
                              AND DATE(created_at) BETWEEN :sdate AND :edate
                              GROUP BY payment_method";
        $paymentMethods = $this->transactionModel->fetchAll($paymentMethodsSql, [
            'sdate' => $startDate,
            'edate' => $endDate,
        ]);

        // Daftar transaksi terperinci
        $transactionsSql = "SELECT t.*, u.username as cashier_name, c.name as customer_name
                            FROM transactions t
                            JOIN users u ON t.user_id = u.id
                            LEFT JOIN customers c ON t.customer_id = c.id
                            WHERE t.status = 'completed'
                            AND DATE(t.created_at) BETWEEN :sdate AND :edate
                            ORDER BY t.id DESC";
        $transactions = $this->transactionModel->fetchAll($transactionsSql, [
            'sdate' => $startDate,
            'edate' => $endDate,
        ]);

        $this->render('reports/index', [
            'title' => 'Laporan Penjualan & Analitik Jam Tangan',
            'active_tab' => 'reports',
            'summary' => $summary,
            'topProducts' => $topProducts,
            'paymentMethods' => $paymentMethods,
            'transactions' => $transactions,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }
}
