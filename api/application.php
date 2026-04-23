<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/bootstrap.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true) ?: [];

switch ($action) {
    case 'create':
        $tracking = Application::create($input);
        echo json_encode(['success' => true, 'tracking' => $tracking]);
        break;

    case 'lookup':
        $tracking = (string)($_GET['tracking'] ?? '');
        $application = Application::find($tracking);
        echo json_encode(['success' => (bool)$application, 'application' => $application ?: null]);
        break;

    case 'list':
        Auth::requireLogin();
        echo json_encode(['success' => true, 'applications' => Application::all()]);
        break;

    case 'status':
        Auth::requireRole('staff');
        $ok = Application::updateStatus((int)($input['id'] ?? 0), (string)($input['status'] ?? 'pending'));
        echo json_encode(['success' => $ok]);
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid action']);
}
