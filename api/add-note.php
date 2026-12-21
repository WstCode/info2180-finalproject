
<?php

// Load session, database connection and CSRF setup
require_once __DIR__ . '/../config/bootstrap.php';

// Return JSON responses
header('Content-Type: application/json');

// Check whether the user is logged in
if (!isset($_SESSION['user_id'])) {

    http_response_code(401);

    echo json_encode([
        'success' => false,
        'message' => 'Please log in first.'
    ]);

    exit;
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]);

    exit;
}

try {

    // Read the JSON data sent by JavaScript
    $input = json_decode(
        file_get_contents('php://input'),
        true
    );

    // Validate the JSON input
    if (!is_array($input)) {

        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Invalid request data.'
        ]);

        exit;
    }

    // Validate the CSRF token
    $token = $input['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {

        http_response_code(403);

        echo json_encode([
            'success' => false,
            'message' => 'Invalid security token. Please refresh the page.'
        ]);

        exit;
    }

    // Get and validate the contact ID
    $contactId = filter_var(
        $input['contact_id'] ?? null,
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

    // Get and validate the note comment
    $comment = $input['comment'] ?? '';

    if (!is_string($comment)) {

        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Invalid note.'
        ]);

        exit;
    }

    $comment = trim($comment);

    // Prevent empty notes
    if ($comment === '') {

        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Please enter a note.'
        ]);

        exit;
    }

    // Limit notes to 5000 characters
    $commentLength = function_exists('mb_strlen')
        ? mb_strlen($comment, 'UTF-8')
        : strlen($comment);

    if ($commentLength > 5000) {

        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Note must not exceed 5000 characters.'
        ]);

        exit;
    }

    // Get the logged-in user's ID
    $userId = filter_var(
        $_SESSION['user_id'],
        FILTER_VALIDATE_INT
    );

    if (!$userId || $userId < 1) {

        http_response_code(401);

        echo json_encode([
            'success' => false,
            'message' => 'Invalid user session.'
        ]);

        exit;
    }

    // Confirm that the contact exists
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

    // Start database transaction
    $pdo->beginTransaction();

    // Insert the new note
    $sql = "
        INSERT INTO notes (
            contact_id,
            comment,
            created_by,
            created_at
        )
        VALUES (?, ?, ?, NOW())
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $contactId,
        $comment,
        $userId
    ]);

    // Get the ID of the newly inserted note
    $noteId = $pdo->lastInsertId();

    // Update the contact's last modified timestamp
    $update = $pdo->prepare(
        "UPDATE contacts SET updated_at = NOW() WHERE id = ?"
    );

    $update->execute([$contactId]);

    // Retrieve the saved note with the author's name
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

    $note = $getNote->fetch();

    // Retrieve the updated contact timestamp
    $getUpdatedAt = $pdo->prepare(
        "SELECT updated_at FROM contacts WHERE id = ?"
    );

    $getUpdatedAt->execute([$contactId]);

    $updatedAt = $getUpdatedAt->fetchColumn();

    // Save the database changes
    $pdo->commit();

    // Return success response
    echo json_encode([
        'success' => true,
        'message' => 'Note added successfully.',
        'note' => $note,
        'updated_at' => $updatedAt
    ]);

} catch (Throwable $e) {

    // Undo database changes if an error occurs
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // Log the actual error
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to save note. Please try again.'
    ]);

}
