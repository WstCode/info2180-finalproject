
<?php
require_once __DIR__ . '/../session.php';
require_once __DIR__ . '/../db_config.php';

header('Content-Type: application/json');
header('Cache-Control: no-store');

function respond(int $status, array $data): void {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

// Only allow POST requests.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, [
        'success' => false,
        'message' => 'Invalid request method.'
    ]);
}

requireLogin();

// Validate CSRF token.
if (!validCsrfToken($_POST['csrf_token'] ?? '')) {
    respond(403, [
        'success' => false,
        'message' => 'Invalid security token. Refresh the page and try again.'
    ]);
}

// Retrieve and clean form values.
$title = trim($_POST['title'] ?? '');
$firstname = trim($_POST['firstname'] ?? '');
$lastname = trim($_POST['lastname'] ?? '');
$email = trim($_POST['email'] ?? '');
$telephone = trim($_POST['telephone'] ?? '');
$company = trim($_POST['company'] ?? '');
$type = trim($_POST['type'] ?? '');

$assignedTo = filter_var(
    $_POST['assigned_to'] ?? '',
    FILTER_VALIDATE_INT
);

$length = function_exists('mb_strlen')
    ? 'mb_strlen'
    : 'strlen';

// Check required fields.
if (
    $title === '' ||
    $firstname === '' ||
    $lastname === '' ||
    $email === '' ||
    $telephone === '' ||
    $type === '' ||
    $assignedTo === false ||
    $assignedTo === null ||
    $assignedTo <= 0
) {
    respond(422, [
        'success' => false,
        'message' => 'Please complete all required fields.'
    ]);
}

// Validate title.
if (!in_array($title, ['Mr', 'Mrs', 'Ms', 'Miss', 'Dr'], true)) {
    respond(422, [
        'success' => false,
        'message' => 'Please select a valid title.'
    ]);
}

// Validate contact type.
if (!in_array($type, ['Sales Lead', 'Support'], true)) {
    respond(422, [
        'success' => false,
        'message' => 'Invalid contact type.'
    ]);
}

// Validate email.
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(422, [
        'success' => false,
        'message' => 'Please enter a valid email address.'
    ]);
}

// Validate telephone format and length.
if (
    !preg_match('/^[0-9+().\s-]{7,30}$/', $telephone) ||
    !preg_match('/[0-9]/', $telephone)
) {
    respond(422, [
        'success' => false,
        'message' => 'Please enter a valid telephone number with at least 7 characters.'
    ]);
}

// Check field lengths.
if (
    $length($firstname) > 100 ||
    $length($lastname) > 100 ||
    $length($email) > 255 ||
    $length($title) > 10 ||
    $length($telephone) > 30 ||
    $length($company) > 255
) {
    respond(422, [
        'success' => false,
        'message' => 'One or more fields exceed the allowed length.'
    ]);
}

try {
    $pdo = dolphin_pdo();

    // Confirm that the selected user exists.
    $checkUser = $pdo->prepare(
        'SELECT id FROM Users WHERE id = ?'
    );

    $checkUser->execute([$assignedTo]);

    if (!$checkUser->fetch()) {
        respond(422, [
            'success' => false,
            'message' => 'Selected user does not exist.'
        ]);
    }

    // Insert the new contact.
    $sql = "
        INSERT INTO Contacts
        (
            title,
            firstname,
            lastname,
            email,
            telephone,
            company,
            type,
            assigned_to,
            created_by
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $title,
        $firstname,
        $lastname,
        $email,
        $telephone,
        $company,
        $type,
        $assignedTo,
        $_SESSION['user_id']
    ]);

    respond(201, [
        'success' => true,
        'message' => 'Contact created successfully!',
        'contact_id' => (int) $pdo->lastInsertId()
    ]);

} catch (Throwable $e) {
    error_log('[dolphin_crm] Create contact failed: ' . $e->getMessage());

    respond(500, [
        'success' => false,
        'message' => 'Unable to save contact. Please try again.'
    ]);
}
