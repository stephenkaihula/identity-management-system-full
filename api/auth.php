<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/bootstrap.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true) ?: [];

switch ($action) {
    case 'login':
        $user = Auth::login((string)($input['email'] ?? ''), (string)($input['password'] ?? ''));
        echo json_encode(['success' => (bool)$user, 'user' => $user ?: null]);
        break;

    case 'register':
        $ok = Auth::register($input);
        echo json_encode(['success' => $ok]);
        break;

    case 'logout':
        Auth::logout();
        echo json_encode(['success' => true]);
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid action']);
}
