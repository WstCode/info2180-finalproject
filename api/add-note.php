
<?php

require_once __DIR__ . '/../config/bootstrap.php';

header('Content-Type: application/json');

try {

    // Only accept POST requests
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

        http_response_code(405);

        echo json_encode([
            'success' => false,
            'message' => 'Method not allowed.'
        ]);

        exit;
    }

    // Read JSON data from JavaScript
    $data = json_decode(
        file_get_contents('php://input'),
        true
    );

    if (!is_array($data)) {

        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Invalid request.'
        ]);

        exit;
    }

    // Validate security token
    $token = $data['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {

        http_response_code(403);

        echo json_encode([
            'success' => false,
            'message' => 'Security verification failed.'
        ]);

        exit;
    }

    // Retrieve submitted data
    $contactId = filter_var(
        $data['contact_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    $comment = $data['comment'] ?? '';

    if (!is_string($comment)) {
        $comment = '';
    }

    $comment = trim($comment);

    // Validate contact ID
    if (!$contactId || $contactId < 1) {

        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Invalid contact.'
        ]);

        exit;
    }

    // Validate comment
    if ($comment === '') {

        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Please enter a note.'
        ]);

        exit;
    }

    if (strlen($comment) > 5000) {

        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Note cannot exceed 5000 bytes.'
        ]);

        exit;
    }

    // Get authenticated user
    $userId = $_SESSION['user_id'];

    // Check that contact exists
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

    // Start transaction
    $pdo->beginTransaction();

    // Save note
    $insert = $pdo->prepare("
        INSERT INTO notes
        (contact_id, comment, created_by, created_at)

        VALUES (?, ?, ?, NOW())
    ");

    $insert->execute([
        $contactId,
        $comment,
        $userId
    ]);

    $noteId = $pdo->lastInsertId();

    // Update contact timestamp
    $update = $pdo->prepare("
        UPDATE contacts

        SET updated_at = NOW()

        WHERE id = ?
    ");

    $update->execute([$contactId]);

    // Retrieve saved note with author details
    $getNote = $pdo->prepare("
        SELECT
            notes.id,
            notes.comment,
            notes.created_at,
            users.firstname,
            users.lastname

        FROM notes

        INNER JOIN users
            ON notes.created_by = users.id

        WHERE notes.id = ?
    ");

    $getNote->execute([$noteId]);


     $newNote = $getNote->fetch();

// Retrieve the updated contact timestamp
$getTimestamp = $pdo->prepare("
    SELECT updated_at
    FROM contacts
    WHERE id = ?
");

$getTimestamp->execute([$contactId]);

$updatedAt = $getTimestamp->fetchColumn();

$pdo->commit();

    // Return successful response
    echo  json_encode([
    'success' => true,
    'message' => 'Note added successfully!',
    'note' => $newNote,
    'updated_at' => $updatedAt
]);

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to save note. Please try again.'
    ]);
}
