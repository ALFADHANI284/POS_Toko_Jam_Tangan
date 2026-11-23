<?php

namespace Tests\Unit;

use App\Core\Env;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\PricingCalculator;
use App\Services\TransactionService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class TransactionServiceTest extends TestCase
{
    private TransactionService $transactionService;
    private Product $productModel;
    private Transaction $transactionModel;

    protected function setUp(): void
    {
        parent::setUp();
        // Pastikan konfigurasi env ter-load
        Env::load(dirname(__DIR__, 2) . '/.env');

        $this->transactionService = new TransactionService(new PricingCalculator(10.0));
        $this->productModel = new Product();
        $this->transactionModel = new Transaction();

        // Pastikan stok produk uji coba selalu tersedia agar test idempotent
        $this->productModel->update(1, ['stock' => 20]);
    }

    public function testInsufficientStockThrowsException(): void
    {
        $this->expectException(RuntimeException::class);

        // WAT-ROL-006 hanya ada stok 2, pesan 99
        $payload = [
            'user_id' => 1,
            'items' => [
                ['product_id' => 6, 'quantity' => 99],
            ],
            'payment_method' => 'cash',
            'cash_received' => 500000000.0,
        ];

        $this->transactionService->createTransaction($payload);
    }

    public function testSuccessfulTransactionCreationAndStockDeduction(): void
    {
        // Ambil produk jam tangan Seiko 5 (ID 1)
        $productBefore = $this->productModel->find(1);
        $initialStock = (int)$productBefore['stock'];

        $payload = [
            'user_id' => 1,
            'customer_id' => 1,
            'items' => [
                ['product_id' => 1, 'quantity' => 1],
            ],
            'discounts' => [
                ['name' => 'Promo Diskon 10%', 'type' => 'percentage', 'value' => 10, 'discount_id' => 1],
                ['name' => 'Potongan Kupon', 'type' => 'fixed', 'value' => 25000, 'discount_id' => null],
            ],
            'payment_method' => 'cash',
            'cash_received' => 4000000.0,
            'notes' => 'Unit test transaction',
        ];

        $result = $this->transactionService->createTransaction($payload);

        $this->assertArrayHasKey('id', $result);
        $this->assertArrayHasKey('invoice_no', $result);
        $this->assertStringStartsWith('INV-', $result['invoice_no']);

        // Verifikasi stok berkurang 1
        $productAfter = $this->productModel->find(1);
        $this->assertEquals($initialStock - 1, (int)$productAfter['stock']);

        // Verifikasi rincian transaksi tersimpan dengan benar
        $details = $result['details'];
        $this->assertCount(1, $details['items']);
        $this->assertCount(2, $details['discounts']);
        $this->assertEquals(10.0, (float)$details['tax_percent']);
        $this->assertGreaterThan(0, (float)$details['tax_amount']);
    }

    public function testWalkInCustomerCustomNameIsPreserved(): void
    {
        $payload = [
            'user_id' => 1,
            'customer_id' => null,
            'customer_name' => 'Budi Santoso (Tamu)',
            'items' => [
                ['product_id' => 1, 'quantity' => 1],
            ],
            'payment_method' => 'cash',
            'cash_received' => 4000000.0,
        ];

        $result = $this->transactionService->createTransaction($payload);
        $tx = $this->transactionModel->findWithDetails((int)$result['id']);

        $this->assertNotNull($tx);
        $this->assertEquals('Budi Santoso (Tamu)', $tx['customer_name']);
    }

    public function testDiscountWithMinPurchaseThrowsExceptionIfSubtotalInsufficient(): void
    {
        $this->expectException(InvalidArgumentException::class);

        // Diskon VIP 15% (ID 4) punya minimal belanja Rp 5.000.000
        // Produk 3 harganya Rp 1.690.000 (subtotal < 5.000.000)
        $payload = [
            'user_id' => 1,
            'items' => [
                ['product_id' => 3, 'quantity' => 1],
            ],
            'discounts' => [
                ['name' => 'Diskon VIP 15%', 'type' => 'percentage', 'value' => 15, 'discount_id' => 4],
            ],
            'payment_method' => 'cash',
            'cash_received' => 2000000.0,
        ];

        $this->transactionService->createTransaction($payload);
    }
}
