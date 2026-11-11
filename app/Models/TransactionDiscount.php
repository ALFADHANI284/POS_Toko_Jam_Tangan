<?php

namespace App\Models;

use App\Core\Model;

class TransactionDiscount extends Model
{
    protected string $table = 'transaction_discounts';

    public function getByTransactionId(int $transactionId): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE transaction_id = :tx_id ORDER BY step_order ASC";
        return $this->fetchAll($sql, ['tx_id' => $transactionId]);
    }
}
