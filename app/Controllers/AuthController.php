<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirect('/dashboard');
        }

        $this->render('auth/login', [
            'title' => 'Login - ChronoCraft POS',
        ], 'auth');
    }

    public function login(Request $request): void
    {
        $this->validateCsrf($request);

        $username = $request->input('username');
        $password = $request->input('password');

        if (empty($username) || empty($password)) {
            $this->flash('error', 'Username / email dan password wajib diisi.');
            $this->back();
        }

        if (Auth::attempt($username, $password)) {
            $this->flash('success', 'Selamat datang kembali di ChronoCraft Watch POS!');
            $this->redirect('/dashboard');
        }

        $this->flash('error', 'Kombinasi username/email dan password tidak sesuai.');
        $this->back();
    }

    public function logout(): void
    {
        Auth::logout();
        $this->flash('success', 'Anda telah berhasil keluar.');
        $this->redirect('/login');
    }
}
