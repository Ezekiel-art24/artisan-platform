<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Repositories\UserRepository;
use PDOException;

final class AuthController
{
    public function registerForm(array $errors = [], array $old = []): void
    {
        View::render('auth/register', ['title' => 'Register', 'errors' => $errors, 'old' => $old]);
    }

    public function register(): void
    {
        $name = $this->input('name');
        $email = strtolower($this->input('email'));
        $phone = $this->input('phone');
        $role = $this->input('role');
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

        $errors = [];
        if ($name === '' || mb_strlen($name) > 100) {
            $errors[] = 'Enter your name (100 characters at most).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
            $errors[] = 'Enter a valid email address.';
        }
        if (mb_strlen($phone) > 30) {
            $errors[] = 'The phone number is too long.';
        }
        // Only these two roles: an administrator can never be registered here
        if (!in_array($role, ['customer', 'artisan'], true)) {
            $errors[] = 'Choose customer or artisan.';
        }
        if (strlen($password) < 8 || strlen($password) > 72) {
            $errors[] = 'The password needs 8 to 72 characters.';
        }
        if (empty($_POST['consent'])) {
            $errors[] = 'Accept the privacy notice to create an account.';
        }

        if ($errors === []) {
            try {
                $id = (new UserRepository())->create($name, $email, $password, $role, $phone ?: null);
                Auth::login($id);
                header('Location: ' . Auth::homePath($role));
                return;
            } catch (PDOException $e) {
                if (($e->errorInfo[1] ?? 0) !== 1062) {
                    throw $e;
                }
                $errors[] = 'This email already has an account.';
            }
        }
        $this->registerForm($errors, compact('name', 'email', 'phone', 'role'));
    }

    public function loginForm(?string $error = null, string $email = ''): void
    {
        View::render('auth/login', ['title' => 'Log in', 'error' => $error, 'email' => $email]);
    }

    public function login(): void
    {
        $email = strtolower($this->input('email'));
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $users = new UserRepository();

        if ($users->recentFailures($email, $ip) >= 5) {
            http_response_code(429);
            $this->loginForm('Too many attempts. Wait 15 minutes, then try again.', $email);
            return;
        }

        $user = $users->findByEmail($email);
        if ($user === null || !password_verify($password, $user['password_hash']) || !$user['is_active']) {
            $users->recordFailure(substr($email, 0, 190), $ip);
            $this->loginForm('Email or password is incorrect, or the account is suspended.', $email);
            return;
        }

        $users->clearFailures($email, $ip);
        Auth::login((int) $user['id']);
        header('Location: ' . Auth::homePath($user['role']));
    }

    public function logout(): void
    {
        Auth::logout();
        header('Location: /');
    }

    private function input(string $key): string
    {
        return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
    }
}
