<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_set_cookie_params(['lifetime' => SESSION_LIFETIME, 'httponly' => true, 'samesite' => 'Strict']);
    session_start();
}

class Auth {
    public static function register(array $data): array {
        $pdo = db();
        // Check duplicate email
        $chk = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $chk->execute([$data['email']]);
        if ($chk->fetch()) return ['success' => false, 'message' => 'Email already registered.'];

        $hash = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);
        $stmt = $pdo->prepare('INSERT INTO users (full_name, email, phone, password_hash, blood_group, city) VALUES (?,?,?,?,?,?)');
        $stmt->execute([$data['full_name'], $data['email'], $data['phone'], $hash, $data['blood_group'] ?? null, $data['city'] ?? null]);
        return ['success' => true, 'user_id' => $pdo->lastInsertId()];
    }

    public static function login(string $email, string $password): array {
        $stmt = db()->prepare('SELECT * FROM users WHERE email = ? AND is_active = 1 LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return ['success' => false, 'message' => 'Invalid email or password.'];
        }
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_phone']= $user['phone'];
        return ['success' => true, 'user' => $user];
    }

    public static function logout(): void {
        session_destroy();
        header('Location: ' . SITE_URL . '/index.php');
        exit;
    }

    public static function check(): bool {
        return isset($_SESSION['user_id']);
    }

    public static function requireLogin(): void {
        if (!self::check()) {
            header('Location: ' . SITE_URL . '/pages/login.php');
            exit;
        }
    }

    public static function currentUser(): ?array {
        if (!self::check()) return null;
        $stmt = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch() ?: null;
    }
}
