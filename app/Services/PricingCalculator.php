<?php

namespace App\Services;

use App\Core\Env;
use InvalidArgumentException;

class PricingCalculator
{
    private float $taxRatePercent;

    public function __construct(?float $taxRatePercent = null)
    {
        $this->taxRatePercent = $taxRatePercent ?? (float)Env::get('TAX_PERCENTAGE', 10.0);
    }

    /**
     * Hitung subtotal dari baris produk di keranjang belanja.
     *
     * @param array $items Array item: [['price' => float, 'quantity' => int], ...]
     * @return float
     */
    public function calculateSubtotal(array $items): float
    {
        $subtotal = 0.0;
        foreach ($items as $item) {
            $price = (float)($item['price'] ?? 0);
            $qty = (int)($item['quantity'] ?? 0);

            if ($price < 0 || $qty < 0) {
                throw new InvalidArgumentException("Harga dan kuantitas produk tidak boleh negatif.");
            }

            $subtotal += ($price * $qty);
        }

        return round($subtotal, 2);
    }

    /**
     * Hitung diskon bertingkat (multi-tier stackable discounts).
     * Masing-masing diskon dapat berupa persentase (%) atau potongan nominal tetap (Rp).
     * Dihitung secara berjenjang (cascading) dari sisa dasar pengenaan diskon.
     *
     * @param float $subtotal
     * @param array $discounts Array diskon: [['name' => string, 'type' => 'percentage'|'fixed', 'value' => float, 'discount_id' => ?int], ...]
     * @return array ['total_discount' => float, 'tiers' => array, 'taxable_base' => float]
     */
    public function calculateTieredDiscounts(float $subtotal, array $discounts): array
    {
        if ($subtotal <= 0) {
            return [
                'total_discount' => 0.0,
                'tiers' => [],
                'taxable_base' => 0.0,
            ];
        }

        $currentBase = $subtotal;
        $totalDiscount = 0.0;
        $calculatedTiers = [];

        foreach ($discounts as $index => $discount) {
            if ($currentBase <= 0) {
                break;
            }

            $name = trim((string)($discount['name'] ?? ('Diskon ' . ($index + 1))));
            $type = strtolower((string)($discount['type'] ?? 'percentage'));
            $value = (float)($discount['value'] ?? 0);
            $discountId = isset($discount['discount_id']) && $discount['discount_id'] !== '' ? (int)$discount['discount_id'] : null;

            if ($value <= 0) {
                continue;
            }

            $discountAmount = 0.0;
            if ($type === 'percentage') {
                // Batasi persentase maksimal 100%
                $percentage = min(100.0, max(0.0, $value));
                $discountAmount = ($currentBase * ($percentage / 100));
            } elseif ($type === 'fixed') {
                $discountAmount = min($currentBase, $value);
            }

            // Batasi diskon agar tidak melebihi sisa basis saat ini
            $discountAmount = min($discountAmount, $currentBase);
            $discountAmount = round($discountAmount, 2);

            $currentBase -= $discountAmount;
            $totalDiscount += $discountAmount;

            $calculatedTiers[] = [
                'step_order' => $index + 1,
                'discount_id' => $discountId,
                'name' => $name,
                'type' => $type,
                'value' => $value,
                'amount' => $discountAmount,
                'remaining_base' => round($currentBase, 2),
            ];
        }

        return [
            'total_discount' => round($totalDiscount, 2),
            'tiers' => $calculatedTiers,
            'taxable_base' => round(max(0.0, $subtotal - $totalDiscount), 2),
        ];
    }

    /**
     * Hitung pajak PPN (10% atau sesuai konfigurasi) dari Dasar Pengenaan Pajak (Taxable Base).
     *
     * @param float $taxableBase
     * @return float
     */
    public function calculateTax(float $taxableBase): float
    {
        if ($taxableBase <= 0 || $this->taxRatePercent <= 0) {
            return 0.0;
        }

        return round($taxableBase * ($this->taxRatePercent / 100), 2);
    }

    /**
     * Hitung total transaksi lengkap (Subtotal, Diskon Bertingkat, Pajak 10%, Grand Total, Kembalian).
     *
     * @param array $items
     * @param array $discounts
     * @param float $cashReceived
     * @return array
     */
    public function computeFullTransaction(array $items, array $discounts = [], float $cashReceived = 0.0): array
    {
        $subtotal = $this->calculateSubtotal($items);
        $discountResult = $this->calculateTieredDiscounts($subtotal, $discounts);
        $taxableBase = $discountResult['taxable_base'];
        $taxAmount = $this->calculateTax($taxableBase);
        $grandTotal = round($taxableBase + $taxAmount, 2);
        $changeAmount = round($cashReceived - $grandTotal, 2);

        return [
            'subtotal' => $subtotal,
            'discounts' => $discountResult['tiers'],
            'total_discount' => $discountResult['total_discount'],
            'taxable_base' => $taxableBase,
            'tax_percent' => $this->taxRatePercent,
            'tax_amount' => $taxAmount,
            'grand_total' => $grandTotal,
            'cash_received' => $cashReceived,
            'change_amount' => $changeAmount,
            'is_paid_in_full' => $cashReceived >= $grandTotal,
        ];
    }

    public function getTaxRatePercent(): float
    {
        return $this->taxRatePercent;
    }
}
