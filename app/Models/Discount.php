<?php

namespace App\Models;

use App\Core\Model;

class Discount extends Model
{
    protected string $table = 'discounts';

    public function getActiveDiscounts(): array
    {
        return $this->where(['is_active' => 1], 'id ASC');
    }

    public function findActiveByCode(string $code): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE code = :code AND is_active = 1 LIMIT 1";
        return $this->fetchOne($sql, ['code' => $code]);
    }
}
