<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\User;
use App\Models\UserProfile;

class UserController extends Controller
{
    private User $userModel;
    private UserProfile $profileModel;

    public function __construct()
    {
        $this->userModel = new User();
        $this->profileModel = new UserProfile();
    }

    public function index(): void
    {
        $users = $this->userModel->getAllWithProfiles();

        $this->render('users/index', [
            'title' => 'Manajemen Pengguna & Kasir',
            'active_tab' => 'account',
            'users' => $users,
        ]);
    }

    public function store(Request $request): void
    {
        $this->validateCsrf($request);

        $username = trim((string)$request->input('username'));
        $email = trim((string)$request->input('email'));
        $password = (string)$request->input('password');
        $role = $request->input('role', 'kasir');
        $fullName = trim((string)$request->input('full_name'));
        $phone = trim((string)$request->input('phone'));
        $address = trim((string)$request->input('address'));

        if (empty($username) || empty($email) || empty($password) || empty($fullName)) {
            $this->flash('error', 'Username, email, password, dan nama lengkap wajib diisi.');
            $this->back();
        }

        // Cek duplikasi
        if ($this->userModel->findBy('username', $username)) {
            $this->flash('error', "Username '{$username}' sudah digunakan.");
            $this->back();
        }

        if ($this->userModel->findBy('email', $email)) {
            $this->flash('error', "Email '{$email}' sudah terdaftar.");
            $this->back();
        }

        $userId = $this->userModel->create([
            'username' => $username,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'role' => $role,
            'is_active' => 1,
        ]);

        $this->profileModel->create([
            'user_id' => $userId,
            'full_name' => $fullName,
            'phone' => $phone,
            'address' => $address,
            'avatar' => 'default_avatar.png',
        ]);

        $this->flash('success', "Akun '{$username}' ({$role}) berhasil dibuat.");
        $this->redirect('/users');
    }

    public function update(Request $request, int $id): void
    {
        $this->validateCsrf($request);

        $user = $this->userModel->find($id);
        if (!$user) {
            $this->flash('error', 'Pengguna tidak ditemukan.');
            $this->redirect('/users');
        }

        $email = trim((string)$request->input('email'));
        $role = $request->input('role', $user['role']);
        $fullName = trim((string)$request->input('full_name'));
        $phone = trim((string)$request->input('phone'));
        $address = trim((string)$request->input('address'));
        $isActive = (int)$request->input('is_active', 1);
        $newPassword = $request->input('password');

        $userData = [
            'email' => $email,
            'role' => $role,
            'is_active' => $isActive,
        ];

        if (!empty($newPassword)) {
            $userData['password'] = password_hash($newPassword, PASSWORD_BCRYPT);
        }

        $this->userModel->update($id, $userData);

        $profile = $this->profileModel->findBy('user_id', $id);
        if ($profile) {
            $this->profileModel->update($profile['id'], [
                'full_name' => $fullName,
                'phone' => $phone,
                'address' => $address,
            ]);
        } else {
            $this->profileModel->create([
                'user_id' => $id,
                'full_name' => $fullName,
                'phone' => $phone,
                'address' => $address,
            ]);
        }

        $this->flash('success', "Data pengguna '{$user['username']}' berhasil diperbarui.");
        $this->redirect('/users');
    }

    public function delete(Request $request, int $id): void
    {
        $this->validateCsrf($request);

        // Jangan izinkan hapus diri sendiri jika sedang login
        if ($id === 1) {
            $this->flash('error', 'Akun Administrator utama tidak boleh dihapus.');
            $this->redirect('/users');
        }

        $this->userModel->delete($id);
        $this->flash('success', 'Pengguna berhasil dihapus.');
        $this->redirect('/users');
    }
}
