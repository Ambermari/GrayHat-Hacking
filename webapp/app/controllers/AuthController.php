<?php
declare(strict_types=1);

class AuthController {
    public static function showLogin(): void {
        render('auth/login');
    }

    public static function login(): void {
        verify_csrf();
        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        if ($email === '' || $password === '') {
            set_flash('danger', 'Email and password are required');
            redirect('/login');
        }
        $pdo = get_pdo();
        $stmt = $pdo->prepare('SELECT id, email, password_hash FROM users WHERE email = :email');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, (string)$user['password_hash'])) {
            set_flash('danger', 'Invalid credentials');
            redirect('/login');
        }
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_email'] = (string)$user['email'];
        set_flash('success', 'Welcome back!');
        redirect('/tasks');
    }

    public static function showRegister(): void {
        render('auth/register');
    }

    public static function register(): void {
        verify_csrf();
        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        if ($name === '' || $email === '' || $password === '') {
            set_flash('danger', 'All fields are required');
            redirect('/register');
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $pdo = get_pdo();
        try {
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :hash)');
            $stmt->execute([':name' => $name, ':email' => $email, ':hash' => $hash]);
        } catch (PDOException $e) {
            if (str_contains($e->getMessage(), 'UNIQUE')) {
                set_flash('danger', 'Email already registered');
                redirect('/register');
            }
            throw $e;
        }
        set_flash('success', 'Account created. Please log in.');
        redirect('/login');
    }

    public static function logout(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool)$params['secure'], (bool)$params['httponly']);
        }
        session_destroy();
        set_flash('success', 'You have been logged out');
        redirect('/login');
    }
}
