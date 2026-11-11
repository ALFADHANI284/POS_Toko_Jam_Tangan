<?php

namespace App\Models;

use App\Core\Model;
use RuntimeException;

class Product extends Model
{
    protected string $table = 'products';

    public function getAllWithRelations(?string $search = null, ?int $categoryId = null, ?int $brandId = null): array
    {
        $sql = "SELECT p.*, b.name AS brand_name, c.name AS category_name
                FROM products p
                JOIN brands b ON p.brand_id = b.id
                JOIN categories c ON p.category_id = c.id
                WHERE 1=1";

        $params = [];

        if (!empty($search)) {
            $sql .= " AND (p.name LIKE :search1 OR p.code LIKE :search2 OR b.name LIKE :search3)";
            $params['search1'] = "%{$search}%";
            $params['search2'] = "%{$search}%";
            $params['search3'] = "%{$search}%";
        }

        if (!empty($categoryId)) {
            $sql .= " AND p.category_id = :cat_id";
            $params['cat_id'] = $categoryId;
        }

        if (!empty($brandId)) {
            $sql .= " AND p.brand_id = :brand_id";
            $params['brand_id'] = $brandId;
        }

        $sql .= " ORDER BY p.id DESC";

        return $this->fetchAll($sql, $params);
    }

    public function findWithRelations(int $id): ?array
    {
        $sql = "SELECT p.*, b.name AS brand_name, c.name AS category_name
                FROM products p
                JOIN brands b ON p.brand_id = b.id
                JOIN categories c ON p.category_id = c.id
                WHERE p.id = :id
                LIMIT 1";
        return $this->fetchOne($sql, ['id' => $id]);
    }

    public function getLowStock(int $limit = 5): array
    {
        $sql = "SELECT p.*, b.name AS brand_name, c.name AS category_name
                FROM products p
                JOIN brands b ON p.brand_id = b.id
                JOIN categories c ON p.category_id = c.id
                WHERE p.stock <= p.min_stock AND p.is_active = 1
                ORDER BY p.stock ASC
                LIMIT {$limit}";
        return $this->fetchAll($sql);
    }

    public function decrementStock(int $productId, int $qty): bool
    {
        $product = $this->find($productId);
        if (!$product) {
            throw new RuntimeException("Produk ID {$productId} tidak ditemukan.");
        }

        if ($product['stock'] < $qty) {
            throw new RuntimeException("Stok tidak mencukupi untuk produk '{$product['name']}'. Tersisa: {$product['stock']}, diminta: {$qty}.");
        }

        $sql = "UPDATE products SET stock = stock - :qty WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['qty' => $qty, 'id' => $productId]);
    }

    public function incrementStock(int $productId, int $qty): bool
    {
        $sql = "UPDATE products SET stock = stock + :qty WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['qty' => $qty, 'id' => $productId]);
    }
}
