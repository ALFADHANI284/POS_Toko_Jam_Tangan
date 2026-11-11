<?php

namespace App\Models;

use App\Core\Model;

class TransactionItem extends Model
{
    protected string $table = 'transaction_items';

    public function getByTransactionId(int $transactionId): array
    {
        $sql = "SELECT ti.*, p.case_diameter, p.movement_type, p.strap_material
                FROM transaction_items ti
                LEFT JOIN products p ON ti.product_id = p.id
                WHERE ti.transaction_id = :tx_id
                ORDER BY ti.id ASC";
        return $this->fetchAll($sql, ['tx_id' => $transactionId]);
    }
}
