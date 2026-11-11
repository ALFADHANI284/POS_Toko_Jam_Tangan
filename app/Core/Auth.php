<?php

namespace App\Core;

use App\Models\User;

class Auth
{
    private const SESSION_USER_ID = 'auth_user_id';

    public static function check(): bool
    {
        return Session::has(self::SESSION_USER_ID);
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        $userId = Session::get(self::SESSION_USER_ID);
        $userModel = new User();
        return $userModel->findWithProfile($userId);
    }

    public static function id(): ?int
    {
        return Session::get(self::SESSION_USER_ID);
    }

    public static function role(): ?string
    {
        $user = self::user();
        return $user['role'] ?? null;
    }

    public static function isAdmin(): bool
    {
        return self::role() === 'admin';
    }

    public static function isKasir(): bool
    {
        return self::role() === 'kasir';
    }

    public static function attempt(string $usernameOrEmail, string $password): bool
    {
        $userModel = new User();
        $user = $userModel->findByUsernameOrEmail($usernameOrEmail);

        if (!$user) {
            return false;
        }

        if ((int)$user['is_active'] !== 1) {
            return false;
        }

        if (password_verify($password, $user['password'])) {
            Session::set(self::SESSION_USER_ID, (int)$user['id']);
            return true;
        }

        return false;
    }

    public static function logout(): void
    {
        Session::remove(self::SESSION_USER_ID);
        Session::destroy();
    }
}
