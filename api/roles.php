<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/bootstrap.php';

header('Content-Type: application/json');

echo json_encode([
    'success' => true,
    'roles' => ['user', 'staff', 'admin']
]);
