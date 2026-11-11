<?php

namespace App\Models;

use App\Core\Model;

class Customer extends Model
{
    protected string $table = 'customers';

    public function search(string $keyword): array
    {
        $keyword = '%' . $keyword . '%';
        $sql = "SELECT * FROM {$this->table}
                WHERE name LIKE :kw1 OR code LIKE :kw2 OR phone LIKE :kw3
                ORDER BY name ASC";
        return $this->fetchAll($sql, [
            'kw1' => $keyword,
            'kw2' => $keyword,
            'kw3' => $keyword,
        ]);
    }
}
