<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

class Application {

    public static function create(array $data): string {
        $db = Database::connect();

        $tracking = 'RNC-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

        $stmt = $db->prepare("
            INSERT INTO applications
            (tracking, name, email, country, region, state_province, city, street_address, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')
        ");

        $stmt->execute([
            $tracking,
            trim((string)($data['name'] ?? '')),
            trim((string)($data['email'] ?? '')),
            trim((string)($data['country'] ?? '')),
            trim((string)($data['region'] ?? '')),
            trim((string)($data['state_province'] ?? '')),
            trim((string)($data['city'] ?? '')),
            trim((string)($data['street_address'] ?? '')),
        ]);

        return $tracking;
    }

    public static function find(string $tracking): array|false {
        $db = Database::connect();
        $stmt = $db->prepare("SELECT * FROM applications WHERE tracking = ? LIMIT 1");
        $stmt->execute([$tracking]);
        return $stmt->fetch();
    }

    public static function updateStatus(int $id, string $status): bool {
        $db = Database::connect();
        $stmt = $db->prepare("UPDATE applications SET status = ?, updated_at = NOW() WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public static function all(int $limit = 25): array {
        $db = Database::connect();
        $stmt = $db->prepare("SELECT * FROM applications ORDER BY created_at DESC LIMIT ?");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
