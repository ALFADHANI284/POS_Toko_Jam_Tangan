<?php

namespace App\Models;

use App\Core\Model;

class Transaction extends Model
{
    protected string $table = 'transactions';

    public function getRecentTransactions(int $limit = 10, ?string $search = null, ?string $status = null): array
    {
        $sql = "SELECT t.*, u.username AS cashier_name, up.full_name AS cashier_fullname,
                       COALESCE(t.customer_name, c.name, 'Umum') AS customer_name, c.member_tier,
                       (SELECT GROUP_CONCAT(ti.product_name SEPARATOR ', ')
                        FROM transaction_items ti WHERE ti.transaction_id = t.id) AS item_names,
                       (SELECT COUNT(*) FROM transaction_items ti WHERE ti.transaction_id = t.id) AS total_items
                FROM transactions t
                JOIN users u ON t.user_id = u.id
                LEFT JOIN user_profiles up ON u.id = up.user_id
                LEFT JOIN customers c ON t.customer_id = c.id
                WHERE 1=1";

        $params = [];

        if (!empty($search)) {
            $sql .= " AND (t.invoice_no LIKE :search1 OR c.name LIKE :search2 OR u.username LIKE :search3)";
            $params['search1'] = "%{$search}%";
            $params['search2'] = "%{$search}%";
            $params['search3'] = "%{$search}%";
        }

        if (!empty($status)) {
            $sql .= " AND t.status = :status";
            $params['status'] = $status;
        }

        $sql .= " ORDER BY t.id DESC LIMIT {$limit}";

        return $this->fetchAll($sql, $params);
    }

    public function findWithDetails(int $id): ?array
    {
        $sql = "SELECT t.*, u.username AS cashier_username, up.full_name AS cashier_name,
                       COALESCE(t.customer_name, c.name, 'Umum') AS customer_name, c.phone AS customer_phone, c.member_tier, c.code AS customer_code
                FROM transactions t
                JOIN users u ON t.user_id = u.id
                LEFT JOIN user_profiles up ON u.id = up.user_id
                LEFT JOIN customers c ON t.customer_id = c.id
                WHERE t.id = :id
                LIMIT 1";

        $transaction = $this->fetchOne($sql, ['id' => $id]);
        if (!$transaction) {
            return null;
        }

        $itemModel = new TransactionItem();
        $transaction['items'] = $itemModel->getByTransactionId($id);

        $discModel = new TransactionDiscount();
        $transaction['discounts'] = $discModel->getByTransactionId($id);

        return $transaction;
    }

    public function findByInvoice(string $invoiceNo): ?array
    {
        $tx = $this->findBy('invoice_no', $invoiceNo);
        if (!$tx) {
            return null;
        }
        return $this->findWithDetails((int)$tx['id']);
    }

    public function getDashboardMetrics(): array
    {
        // 1. Total Penjualan & Transaksi
        $salesSql = "SELECT
                        COUNT(id) AS total_orders,
                        COALESCE(SUM(grand_total), 0) AS total_revenue,
                        COALESCE(SUM(discount_total), 0) AS total_discount,
                        COALESCE(SUM(tax_amount), 0) AS total_tax,
                        COALESCE(AVG(grand_total), 0) AS avg_order_value
                     FROM transactions
                     WHERE status = 'completed'";
        $salesMetrics = $this->fetchOne($salesSql) ?: [
            'total_orders' => 0,
            'total_revenue' => 0,
            'total_discount' => 0,
            'total_tax' => 0,
            'avg_order_value' => 0,
        ];

        // 2. Penjualan Bulan Ini vs Bulan Lalu
        $monthlySql = "SELECT
                        COALESCE(SUM(CASE WHEN MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE()) THEN grand_total ELSE 0 END), 0) AS current_month_revenue,
                        COALESCE(SUM(CASE WHEN MONTH(created_at) = MONTH(CURRENT_DATE() - INTERVAL 1 MONTH) AND YEAR(created_at) = YEAR(CURRENT_DATE() - INTERVAL 1 MONTH) THEN grand_total ELSE 0 END), 0) AS last_month_revenue
                       FROM transactions WHERE status = 'completed'";
        $monthlyRevenue = $this->fetchOne($monthlySql) ?: ['current_month_revenue' => 0, 'last_month_revenue' => 0];

        $curMonth = (float)$monthlyRevenue['current_month_revenue'];
        $lastMonth = (float)$monthlyRevenue['last_month_revenue'];
        $growthPercent = $lastMonth > 0 ? round((($curMonth - $lastMonth) / $lastMonth) * 100, 1) : ($curMonth > 0 ? 100.0 : 0.0);

        // 3. Ringkasan Produk & Inventaris
        $productSql = "SELECT
                        COUNT(id) AS total_products,
                        COALESCE(SUM(stock), 0) AS total_stock,
                        COUNT(CASE WHEN stock <= min_stock THEN 1 END) AS low_stock_count
                       FROM products WHERE is_active = 1";
        $productMetrics = $this->fetchOne($productSql) ?: ['total_products' => 0, 'total_stock' => 0, 'low_stock_count' => 0];

        // 4. Total Pelanggan & Kategori
        $customerCount = (int)($this->fetchOne("SELECT COUNT(*) as total FROM customers")['total'] ?? 0);
        $categoryCount = (int)($this->fetchOne("SELECT COUNT(*) as total FROM categories")['total'] ?? 0);

        // 5. Data Grafik Penjualan Bulanan (Untuk Chart mirip refrensi.png)
        $chartSql = "SELECT
                        DATE_FORMAT(created_at, '%b') AS month_label,
                        MONTH(created_at) AS month_num,
                        COALESCE(SUM(grand_total), 0) AS revenue,
                        COALESCE(SUM(tax_amount + discount_total), 0) AS cost_and_tax
                     FROM transactions
                     WHERE status = 'completed' AND created_at >= DATE_SUB(CURRENT_DATE(), INTERVAL 6 MONTH)
                     GROUP BY month_label, month_num
                     ORDER BY month_num ASC";
        $chartData = $this->fetchAll($chartSql);

        // 6. Metode Pembayaran
        $paymentSql = "SELECT payment_method, COUNT(*) AS count, COALESCE(SUM(grand_total), 0) AS total
                       FROM transactions WHERE status = 'completed'
                       GROUP BY payment_method";
        $paymentBreakdown = $this->fetchAll($paymentSql);

        return [
            'total_revenue' => (float)$salesMetrics['total_revenue'],
            'total_orders' => (int)$salesMetrics['total_orders'],
            'total_discount' => (float)$salesMetrics['total_discount'],
            'total_tax' => (float)$salesMetrics['total_tax'],
            'avg_order_value' => (float)$salesMetrics['avg_order_value'],
            'current_month_revenue' => $curMonth,
            'last_month_revenue' => $lastMonth,
            'growth_percent' => $growthPercent,
            'total_products' => (int)$productMetrics['total_products'],
            'total_stock' => (int)$productMetrics['total_stock'],
            'low_stock_count' => (int)$productMetrics['low_stock_count'],
            'customer_count' => $customerCount,
            'category_count' => $categoryCount,
            'chart_data' => $chartData,
            'payment_breakdown' => $paymentBreakdown,
        ];
    }
}
