<?php

namespace Tests\Unit;

use App\Services\PricingCalculator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class PricingCalculatorTest extends TestCase
{
    private PricingCalculator $calculator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calculator = new PricingCalculator(10.0); // 10% Tax (PPN)
    }

    public function testCalculateSubtotalWithValidItems(): void
    {
        $items = [
            ['name' => 'Seiko 5 Sports', 'price' => 3250000.0, 'quantity' => 1],
            ['name' => 'Casio G-Shock', 'price' => 1690000.0, 'quantity' => 2],
        ];

        // 3.250.000 + (1.690.000 * 2 = 3.380.000) = 6.630.000
        $subtotal = $this->calculator->calculateSubtotal($items);
        $this->assertEquals(6630000.0, $subtotal);
    }

    public function testCalculateSubtotalThrowsExceptionOnNegativeValues(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $items = [
            ['name' => 'Rolex', 'price' => -1000.0, 'quantity' => 1],
        ];
        $this->calculator->calculateSubtotal($items);
    }

    public function testTieredDiscountsCascading(): void
    {
        // Subtotal: 1.000.000
        // Tier 1: 10% -> 100.000 (sisa 900.000)
        // Tier 2: 5%  -> 45.000 (sisa 855.000)
        // Total diskon: 145.000
        $subtotal = 1000000.0;
        $discounts = [
            ['name' => 'Diskon Promo Event 10%', 'type' => 'percentage', 'value' => 10],
            ['name' => 'Diskon Member 5%', 'type' => 'percentage', 'value' => 5],
        ];

        $result = $this->calculator->calculateTieredDiscounts($subtotal, $discounts);

        $this->assertEquals(145000.0, $result['total_discount']);
        $this->assertEquals(855000.0, $result['taxable_base']);
        $this->assertCount(2, $result['tiers']);

        $this->assertEquals(100000.0, $result['tiers'][0]['amount']);
        $this->assertEquals(900000.0, $result['tiers'][0]['remaining_base']);

        $this->assertEquals(45000.0, $result['tiers'][1]['amount']);
        $this->assertEquals(855000.0, $result['tiers'][1]['remaining_base']);
    }

    public function testTieredDiscountsWithFixedAndPercentageCombination(): void
    {
        // Subtotal: 2.000.000
        // Tier 1: Fixed Rp 100.000 -> Potong 100.000 (sisa 1.900.000)
        // Tier 2: Persentase 10% -> 10% dari 1.900.000 = 190.000 (sisa 1.710.000)
        $subtotal = 2000000.0;
        $discounts = [
            ['name' => 'Voucher Belanja', 'type' => 'fixed', 'value' => 100000],
            ['name' => 'Diskon VIP', 'type' => 'percentage', 'value' => 10],
        ];

        $result = $this->calculator->calculateTieredDiscounts($subtotal, $discounts);

        $this->assertEquals(290000.0, $result['total_discount']);
        $this->assertEquals(1710000.0, $result['taxable_base']);
    }

    public function testTieredDiscountsCappedAtSubtotal(): void
    {
        $subtotal = 500000.0;
        $discounts = [
            ['name' => 'Voucher 1', 'type' => 'fixed', 'value' => 400000],
            ['name' => 'Voucher 2', 'type' => 'fixed', 'value' => 300000], // Melebihi sisa 100.000
        ];

        $result = $this->calculator->calculateTieredDiscounts($subtotal, $discounts);

        $this->assertEquals(500000.0, $result['total_discount']);
        $this->assertEquals(0.0, $result['taxable_base']);
        $this->assertEquals(100000.0, $result['tiers'][1]['amount']);
    }

    public function testCalculateTaxAt10Percent(): void
    {
        // PPN 10% dari 855.000 = 85.500
        $tax = $this->calculator->calculateTax(855000.0);
        $this->assertEquals(85500.0, $tax);

        // Jika DPP 0
        $zeroTax = $this->calculator->calculateTax(0.0);
        $this->assertEquals(0.0, $zeroTax);
    }

    public function testComputeFullTransactionFlow(): void
    {
        // Seiko 5 Sports: 1 x 3.250.000 = 3.250.000
        // Diskon 1 (Promo 10%): 325.000 (sisa 2.925.000)
        // Diskon 2 (Member 5%): 146.250 (sisa 2.778.750)
        // Taxable Base: 2.778.750
        // Pajak (10%): 277.875
        // Grand Total: 2.778.750 + 277.875 = 3.056.625
        // Uang Dibayar: 3.100.000
        // Kembalian: 3.100.000 - 3.056.625 = 43.375
        $items = [
            ['name' => 'Seiko 5 Sports', 'price' => 3250000.0, 'quantity' => 1]
        ];

        $discounts = [
            ['name' => 'Promo 10%', 'type' => 'percentage', 'value' => 10],
            ['name' => 'Member 5%', 'type' => 'percentage', 'value' => 5],
        ];

        $full = $this->calculator->computeFullTransaction($items, $discounts, 3100000.0);

        $this->assertEquals(3250000.0, $full['subtotal']);
        $this->assertEquals(471250.0, $full['total_discount']);
        $this->assertEquals(2778750.0, $full['taxable_base']);
        $this->assertEquals(10.0, $full['tax_percent']);
        $this->assertEquals(277875.0, $full['tax_amount']);
        $this->assertEquals(3056625.0, $full['grand_total']);
        $this->assertEquals(3100000.0, $full['cash_received']);
        $this->assertEquals(43375.0, $full['change_amount']);
        $this->assertTrue($full['is_paid_in_full']);
    }
}
