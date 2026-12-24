
<?php
require_once __DIR__ . '/../session.php';
require_once __DIR__ . '/../db_config.php';

header('Content-Type: application/json');
header('Cache-Control: no-store');

requireLogin();

try {
    $pdo = dolphin_pdo();

    $filter = $_GET['filter'] ?? 'all';

    $sql = "
        SELECT
            Contacts.id,
            Contacts.title,
            Contacts.firstname,
            Contacts.lastname,
            Contacts.email,
            Contacts.company,
            Contacts.type
        FROM Contacts
        WHERE 1 = 1
    ";

    $params = [];

    if ($filter === 'Sales Lead') {
        $sql .= " AND Contacts.type = ?";
        $params[] = 'Sales Lead';
    } elseif ($filter === 'Support') {
        $sql .= " AND Contacts.type = ?";
        $params[] = 'Support';
    } elseif ($filter === 'mine') {
        $sql .= " AND Contacts.assigned_to = ?";
        $params[] = $_SESSION['user_id'];
    } elseif ($filter !== 'all') {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid contact filter.'
        ]);
        exit;
    }

    $sql .= " ORDER BY Contacts.firstname ASC, Contacts.lastname ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $contacts = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'contacts' => $contacts
    ]);

} catch (Throwable $e) {
    error_log('[dolphin_crm] Get contacts failed: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to retrieve contacts.'
    ]);
}
