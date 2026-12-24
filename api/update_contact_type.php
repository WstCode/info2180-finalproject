
<?php
require_once __DIR__ . '/../session.php';
require_once __DIR__ . '/../db_config.php';

header('Content-Type: application/json');
header('Cache-Control: no-store');

function respond($status, $data) {
    http_response_code($status);
    exit(json_encode($data));
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['success' => false, 'message' => 'Invalid request method.']);
}

requireLogin();

if (!validCsrfToken($_POST['csrf_token'] ?? '')) {
    respond(403, ['success' => false, 'message' => 'Invalid security token.']);
}

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
$type = $_POST['type'] ?? '';

if (!$id || $id <= 0) {
    respond(400, ['success' => false, 'message' => 'Invalid contact ID.']);
}

if (!in_array($type, ['Sales Lead', 'Support'], true)) {
    respond(422, ['success' => false, 'message' => 'Invalid contact type.']);
}

try {
    $pdo = dolphin_pdo();

    $stmt = $pdo->prepare('UPDATE Contacts SET type = ? WHERE id = ?');
    $stmt->execute([$type, $id]);

    if ($stmt->rowCount() === 0) {
        $check = $pdo->prepare('SELECT id FROM Contacts WHERE id = ?');
        $check->execute([$id]);

        if (!$check->fetch()) {
            respond(404, ['success' => false, 'message' => 'Contact not found.']);
        }
    }

    respond(200, ['success' => true, 'message' => 'Contact type updated successfully.']);

} catch (Throwable $e) {
    error_log('[dolphin_crm] Update contact type failed: ' . $e->getMessage());
    respond(500, ['success' => false, 'message' => 'Unable to update contact type.']);
}
