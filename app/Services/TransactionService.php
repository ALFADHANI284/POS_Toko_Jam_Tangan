<?php

namespace App\Services;

use App\Core\Database;
use App\Models\Customer;
use App\Models\Discount;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDiscount;
use App\Models\TransactionItem;
use Exception;
use InvalidArgumentException;
use RuntimeException;

class TransactionService
{
    private PricingCalculator $calculator;
    private Product $productModel;
    private Transaction $transactionModel;
    private TransactionItem $itemModel;
    private TransactionDiscount $discountModel;
    private Discount $discountMasterModel;
    private Customer $customerModel;

    public function __construct(?PricingCalculator $calculator = null)
    {
        $this->calculator = $calculator ?? new PricingCalculator();
        $this->productModel = new Product();
        $this->transactionModel = new Transaction();
        $this->itemModel = new TransactionItem();
        $this->discountModel = new TransactionDiscount();
        $this->discountMasterModel = new Discount();
        $this->customerModel = new Customer();
    }

    /**
     * Membuat transaksi penjualan kasir baru.
     *
     * @param array $payload [
     *     'user_id' => int,
     *     'customer_id' => ?int,
     *     'items' => [['product_id' => int, 'quantity' => int], ...],
     *     'discounts' => [['name' => string, 'type' => 'percentage'|'fixed', 'value' => float, 'discount_id' => ?int], ...],
     *     'payment_method' => 'cash'|'transfer'|'qris'|'debit',
     *     'cash_received' => float,
     *     'notes' => ?string
     * ]
     * @return array Hasil transaksi termasuk invoice_no dan id
     */
    public function createTransaction(array $payload): array
    {
        $userId = (int)($payload['user_id'] ?? 0);
        if ($userId <= 0) {
            throw new InvalidArgumentException("User ID kasir wajib disertakan.");
        }

        $itemsInput = $payload['items'] ?? [];
        if (empty($itemsInput)) {
            throw new InvalidArgumentException("Keranjang belanja tidak boleh kosong.");
        }

        $discountsInput = $payload['discounts'] ?? [];
        $paymentMethod = $payload['payment_method'] ?? 'cash';
        $cashReceived = (float)($payload['cash_received'] ?? 0);
        $notes = $payload['notes'] ?? null;
        $customerId = !empty($payload['customer_id']) ? (int)$payload['customer_id'] : null;
        $customerName = trim((string)($payload['customer_name'] ?? ''));
        if ($customerId) {
            $cust = $this->customerModel->find($customerId);
            if ($cust) {
                $customerName = $cust['name'];
            }
        }
        if (empty($customerName)) {
            $customerName = 'Umum';
        }

        // 1. Ambil & Validasi Data Produk dari Database
        $resolvedItems = [];
        foreach ($itemsInput as $item) {
            $productId = (int)($item['product_id'] ?? 0);
            $qty = (int)($item['quantity'] ?? 0);

            if ($productId <= 0 || $qty <= 0) {
                throw new InvalidArgumentException("Produk ID atau jumlah item tidak valid.");
            }

            $product = $this->productModel->find($productId);
            if (!$product) {
                throw new RuntimeException("Produk dengan ID {$productId} tidak ditemukan.");
            }

            if ((int)$product['stock'] < $qty) {
                throw new RuntimeException("Stok produk '{$product['name']}' tidak mencukupi. Tersedia: {$product['stock']}, Dibeli: {$qty}.");
            }

            $price = (float)$product['selling_price'];
            $costPrice = (float)$product['cost_price'];
            $subtotal = round($price * $qty, 2);

            $resolvedItems[] = [
                'product_id' => $product['id'],
                'product_code' => $product['code'],
                'product_name' => $product['name'],
                'price' => $price,
                'cost_price' => $costPrice,
                'quantity' => $qty,
                'subtotal' => $subtotal,
            ];
        }

        // 2. Validasi Syarat Minimal Pembelian untuk Setiap Diskon
        $rawSubtotal = 0.0;
        foreach ($resolvedItems as $rItem) {
            $rawSubtotal += $rItem['subtotal'];
        }

        foreach ($discountsInput as $disc) {
            $discountId = isset($disc['discount_id']) && $disc['discount_id'] !== '' ? (int)$disc['discount_id'] : null;
            if ($discountId) {
                $discountRecord = $this->discountMasterModel->find($discountId);
                if ($discountRecord) {
                    $minPurchase = (float)$discountRecord['min_purchase'];
                    if ($minPurchase > 0 && $rawSubtotal < $minPurchase) {
                        throw new InvalidArgumentException(
                            sprintf(
                                "Diskon '%s' tidak dapat digunakan karena minimal pembelian adalah Rp %s (Subtotal belanja saat ini: Rp %s).",
                                $discountRecord['name'],
                                number_format($minPurchase, 0, ',', '.'),
                                number_format($rawSubtotal, 0, ',', '.')
                            )
                        );
                    }
                }
            }
        }

        // 3. Hitung Rincian Finansial (Subtotal, Diskon Bertingkat, Pajak 10%, Grand Total, Kembalian)
        $computed = $this->calculator->computeFullTransaction($resolvedItems, $discountsInput, $cashReceived);

        if ($paymentMethod === 'cash' && $cashReceived < $computed['grand_total']) {
            throw new InvalidArgumentException(
                sprintf("Uang tunai yang diterima (Rp %s) kurang dari total tagihan (Rp %s).",
                    number_format($cashReceived, 0, ',', '.'),
                    number_format($computed['grand_total'], 0, ',', '.')
                )
            );
        }

        // Jika non-tunai, nominal bayar dianggap pas jika tidak diisi lebih
        if ($paymentMethod !== 'cash' && $cashReceived <= 0) {
            $cashReceived = $computed['grand_total'];
            $computed['cash_received'] = $cashReceived;
            $computed['change_amount'] = 0.0;
        }

        // 3. Generate Nomor Invoice Unik
        $invoiceNo = $this->generateInvoiceNumber();

        // 4. Eksekusi DB Transaction
        Database::beginTransaction();
        try {
            // A. Simpan ke tabel transactions
            $transactionId = $this->transactionModel->create([
                'invoice_no' => $invoiceNo,
                'user_id' => $userId,
                'customer_id' => $customerId,
                'customer_name' => $customerName,
                'subtotal' => $computed['subtotal'],
                'discount_total' => $computed['total_discount'],
                'taxable_amount' => $computed['taxable_base'],
                'tax_percent' => $computed['tax_percent'],
                'tax_amount' => $computed['tax_amount'],
                'grand_total' => $computed['grand_total'],
                'payment_method' => $paymentMethod,
                'cash_received' => $cashReceived,
                'change_amount' => max(0.0, $computed['change_amount']),
                'status' => 'completed',
                'notes' => $notes,
            ]);

            // B. Simpan ke tabel transaction_items & kurangi stok produk
            foreach ($resolvedItems as $item) {
                $this->itemModel->create([
                    'transaction_id' => $transactionId,
                    'product_id' => $item['product_id'],
                    'product_code' => $item['product_code'],
                    'product_name' => $item['product_name'],
                    'cost_price' => $item['cost_price'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);

                // Kurangi stok di database
                $this->productModel->decrementStock($item['product_id'], $item['quantity']);
            }

            // C. Simpan ke tabel transaction_discounts (rincian diskon bertingkat)
            foreach ($computed['discounts'] as $discount) {
                $this->discountModel->create([
                    'transaction_id' => $transactionId,
                    'discount_id' => $discount['discount_id'],
                    'discount_name' => $discount['name'],
                    'discount_type' => $discount['type'],
                    'rate_or_value' => $discount['value'],
                    'calculated_amount' => $discount['amount'],
                    'step_order' => $discount['step_order'],
                ]);
            }

            // D. Update akumulasi total belanja pelanggan jika ada
            if ($customerId) {
                $customer = $this->customerModel->find($customerId);
                if ($customer) {
                    $newSpent = (float)$customer['total_spent'] + $computed['grand_total'];
                    $this->customerModel->update($customerId, [
                        'total_spent' => $newSpent
                    ]);
                }
            }

            Database::commit();

            return [
                'id' => $transactionId,
                'invoice_no' => $invoiceNo,
                'details' => $this->transactionModel->findWithDetails($transactionId),
            ];
        } catch (Exception $e) {
            Database::rollBack();
            throw new RuntimeException("Gagal memproses transaksi: " . $e->getMessage(), 0, $e);
        }
    }

    private function generateInvoiceNumber(): string
    {
        $datePrefix = date('Ymd');
        $randomSuffix = strtoupper(bin2hex(random_bytes(2)));
        $countToday = $this->transactionModel->count();
        $sequence = str_pad((string)($countToday + 1), 3, '0', STR_PAD_LEFT);

        return "INV-{$datePrefix}-{$sequence}{$randomSuffix}";
    }
}
