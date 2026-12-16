<?php
/**
 * Command-line check that the database matches the assignment.
 *
 *     php verify_database.php
 *
 * Confirms the tables and columns (names, order), the admin account and
 * that its password hash accepts "password123". Exit code 0 = all good.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/db_config.php';

$expected = [
    'Users'    => ['id', 'firstname', 'lastname', 'password', 'email', 'Role', 'created_at'],
    'Contacts' => ['id', 'title', 'firstname', 'lastname', 'email', 'telephone', 'company', 'type', 'assigned_to', 'created_by', 'created_at', 'updated_at'],
    'Notes'    => ['id', 'contact_id', 'comment', 'created_by', 'created_at'],
];

$failures = 0;
$check = function (bool $ok, string $label) use (&$failures): void {
    echo ($ok ? '[PASS] ' : '[FAIL] ') . $label . PHP_EOL;
    if (!$ok) { $failures++; }
};

try {
    $pdo = dolphin_pdo();
} catch (RuntimeException $e) {
    fwrite(STDERR, '[FAIL] ' . $e->getMessage() . " Check db_config.php and that schema.sql was imported.\n");
    exit(1);
}
$check(true, 'Connected to database ' . DOLPHIN_DB_NAME);

$cols = $pdo->prepare(
    'SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS
      WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? ORDER BY ORDINAL_POSITION'
);
foreach ($expected as $table => $names) {
    $cols->execute([DOLPHIN_DB_NAME, $table]);
    $actual = $cols->fetchAll(PDO::FETCH_COLUMN);
    $check(
        array_map('strtolower', $actual) === array_map('strtolower', $names),
        "Table $table has columns: " . implode(', ', $names)
    );
}

$admin = $pdo->prepare('SELECT password, Role FROM Users WHERE email = ?');
$admin->execute(['admin@project2.com']);
$row = $admin->fetch();
$check($row !== false, 'Admin user admin@project2.com exists');
if ($row !== false) {
    $check($row['Role'] === 'Admin', "Admin user's Role is 'Admin'");
    $check($row['password'] !== 'password123' && strlen($row['password']) >= 60, 'Admin password is stored hashed');
    $check(password_verify('password123', $row['password']), "password_verify('password123', hash) succeeds");
}

echo PHP_EOL . ($failures === 0 ? 'All checks passed.' : "$failures check(s) failed.") . PHP_EOL;
exit($failures === 0 ? 0 : 1);