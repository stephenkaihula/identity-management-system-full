<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

class Auth {

    public static function login(string $email, string $password): array|false {
        $db = Database::connect();

        $stmt = $db->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) {
            return false;
        }

        if (!password_verify($password, (string)$user['password'])) {
            return false;
        }

        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['role'] = (string)$user['role'];
        $_SESSION['user_name'] = (string)$user['name'];
        $_SESSION['user_email'] = (string)$user['email'];

        return $user;
    }

    public static function register(array $data): bool {
        $db = Database::connect();

        $stmt = $db->prepare("
            INSERT INTO users (name, email, password, role)
            VALUES (?, ?, ?, 'user')
        ");

        return $stmt->execute([
            trim((string)$data['name']),
            trim((string)$data['email']),
            password_hash((string)$data['password'], PASSWORD_BCRYPT),
        ]);
    }

    public static function check(): bool {
        return isset($_SESSION['user_id']);
    }

    public static function logout(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();
    }

    public static function requireLogin(): void {
        if (!self::check()) {
            http_response_code(401);
            exit('Authentication required');
        }
    }

    public static function requireRole(string $role): void {
        self::requireLogin();
        if (($_SESSION['role'] ?? '') !== $role) {
            http_response_code(403);
            exit('Access denied');
        }
    }
}
