<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/bootstrap.php';

header('Content-Type: application/json');
Auth::requireRole('admin');

$db = Database::connect();
$rows = $db->query("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC")->fetchAll();

echo json_encode(['success' => true, 'users' => $rows]);
