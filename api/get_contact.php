
<?php
require_once __DIR__ . '/../session.php';
require_once __DIR__ . '/../db_config.php';

header('Content-Type: application/json');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    exit(json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]));
}

requireLogin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    http_response_code(400);
    exit(json_encode([
        'success' => false,
        'message' => 'Invalid contact ID.'
    ]));
}

try {
    $pdo = dolphin_pdo();

    $stmt = $pdo->prepare("
        SELECT
            c.*,
            assigned.firstname AS assigned_firstname,
            assigned.lastname AS assigned_lastname,
            creator.firstname AS creator_firstname,
            creator.lastname AS creator_lastname
        FROM Contacts c
        LEFT JOIN Users assigned ON c.assigned_to = assigned.id
        LEFT JOIN Users creator ON c.created_by = creator.id
        WHERE c.id = ?
    ");

    $stmt->execute([$id]);

    $contact = $stmt->fetch();

    if (!$contact) {
        http_response_code(404);
        exit(json_encode([
            'success' => false,
            'message' => 'Contact not found.'
        ]));
    }

    echo json_encode([
        'success' => true,
        'contact' => $contact
    ]);

} catch (Throwable $e) {
    error_log('[dolphin_crm] Get contact failed: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to retrieve contact.'
    ]);
}
