<?php

namespace App\Models;

use App\Core\Model;

class Brand extends Model
{
    protected string $table = 'brands';

    public function getAllWithProductCount(): array
    {
        $sql = "SELECT b.*, COUNT(p.id) AS product_count
                FROM brands b
                LEFT JOIN products p ON b.id = p.brand_id
                GROUP BY b.id
                ORDER BY b.name ASC";
        return $this->fetchAll($sql);
    }
}