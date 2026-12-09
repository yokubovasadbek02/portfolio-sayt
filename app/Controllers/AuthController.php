<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirect('/');
        }

        $this->view('auth/login', [], null);
    }

    public function login(): void
    {
        if (Auth::check()) {
            $this->redirect('/');
        }

        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            $this->view('auth/login', [
                'error' => 'Email va parolni kiriting.',
                'old'   => ['email' => $email],
            ], null);
            return;
        }

        $user = User::findByEmail($email);
        if ($user === null || !password_verify($password, (string) ($user['password_hash'] ?? ''))) {
            $this->view('auth/login', [
                'error' => 'Email yoki parol noto‘g‘ri.',
                'old'   => ['email' => $email],
            ], null);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['full_name'] = (string) $user['full_name'];
        $_SESSION['role'] = (string) ($user['role'] ?? Auth::ROLE_USER);

        $this->redirect('/');
    }

    public function showRegister(): void
    {
        if (Auth::check()) {
            $this->redirect('/');
        }

        $this->view('auth/register', [], null);
    }

    public function register(): void
    {
        if (Auth::check()) {
            $this->redirect('/');
        }

        $fullName = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $old = [
            'full_name' => $fullName,
            'email'     => $email,
            'phone'     => $phone,
        ];

        if ($fullName === '' || $email === '' || $password === '') {
            $this->view('auth/register', [
                'error' => 'Barcha majburiy maydonlarni to‘ldiring.',
                'old'   => $old,
            ], null);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->view('auth/register', [
                'error' => 'Email manzili noto‘g‘ri formatda.',
                'old'   => $old,
            ], null);
            return;
        }

        if (strlen($password) < 6) {
            $this->view('auth/register', [
                'error' => 'Parol kamida 6 ta belgidan iborat bo‘lishi kerak.',
                'old'   => $old,
            ], null);
            return;
        }

        if (User::findByEmail($email) !== null) {
            $this->view('auth/register', [
                'error' => 'Bu email allaqachon ro‘yxatdan o‘tgan.',
                'old'   => $old,
            ], null);
            return;
        }

        $userId = User::create($fullName, $email, $password, Auth::ROLE_USER, $phone !== '' ? $phone : null);

        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
        $_SESSION['full_name'] = $fullName;
        $_SESSION['role'] = Auth::ROLE_USER;

        $this->redirect('/');
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
        $this->redirect('/login');
    }
}
