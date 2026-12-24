
<?php

require_once __DIR__ . '/../config/bootstrap.php';

header('Content-Type: application/json');

try {

    $contactId = filter_input(
        INPUT_GET,
        'contact_id',
        FILTER_VALIDATE_INT
    );

    if (!$contactId || $contactId < 1) {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Invalid contact ID.'
        ]);

        exit;
    }

    // Confirm contact exists
    $check = $pdo->prepare(
        "SELECT id FROM contacts WHERE id = ?"
    );

    $check->execute([$contactId]);

    if (!$check->fetch()) {
        http_response_code(404);

        echo json_encode([
            'success' => false,
            'message' => 'Contact not found.'
        ]);

        exit;
    }

    // Retrieve notes and the author's name
    $sql = "
        SELECT
            notes.id,
            notes.comment,
            notes.created_at,
            users.firstname,
            users.lastname

        FROM notes

        INNER JOIN users
            ON notes.created_by = users.id

        WHERE notes.contact_id = ?

        ORDER BY notes.created_at DESC, notes.id DESC
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$contactId]);

    $notes = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'notes' => $notes
    ]);

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to retrieve notes.'
    ]);
}
