<?php

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected string $table = 'users';

    public function findByUsernameOrEmail(string $identifier): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE username = :id1 OR email = :id2 LIMIT 1";
        return $this->fetchOne($sql, ['id1' => $identifier, 'id2' => $identifier]);
    }

    public function findWithProfile(int $id): ?array
    {
        $sql = "SELECT u.id, u.username, u.email, u.role, u.is_active, u.created_at,
                       p.full_name, p.phone, p.address, p.avatar
                FROM users u
                LEFT JOIN user_profiles p ON u.id = p.user_id
                WHERE u.id = :id
                LIMIT 1";
        return $this->fetchOne($sql, ['id' => $id]);
    }

    public function getAllWithProfiles(): array
    {
        $sql = "SELECT u.id, u.username, u.email, u.role, u.is_active, u.created_at,
                       p.full_name, p.phone, p.address
                FROM users u
                LEFT JOIN user_profiles p ON u.id = p.user_id
                ORDER BY u.id ASC";
        return $this->fetchAll($sql);
    }
}
