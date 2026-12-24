<?php
/**
 * Dolphin CRM: shared database connection helper.
 *
 * Teammates can use whichever style they prefer:
 *
 *     require_once __DIR__ . '/db_config.php';
 *     $pdo = dolphin_pdo();          // PDO  (exceptions on, associative arrays)
 *     $db  = dolphin_mysqli();       // mysqli (utf8mb4)
 *
 * Everything is prefixed with "dolphin_" / "DOLPHIN_" and guarded, so it
 * cannot clash with functions or constants you define yourself, and this
 * file can be included more than once. It does not touch global PHP
 * settings (no session, no date_default_timezone_set, no mysqli_report).
 *
 * Change the values below, or set environment variables of the same name
 * (e.g. DOLPHIN_DB_PASS) so nobody has to edit a shared file.
 */

if (!function_exists('dolphin_env')) {
    function dolphin_env(string $key, string $default): string
    {
        $value = getenv($key);
        return ($value === false) ? $default : $value;
    }
}

if (!defined('DOLPHIN_DB_HOST')) { define('DOLPHIN_DB_HOST', dolphin_env('DOLPHIN_DB_HOST', '127.0.0.1')); }
if (!defined('DOLPHIN_DB_PORT')) { define('DOLPHIN_DB_PORT', (int) dolphin_env('DOLPHIN_DB_PORT', '3306')); }  // MAMP often uses 8889
if (!defined('DOLPHIN_DB_NAME')) { define('DOLPHIN_DB_NAME', dolphin_env('DOLPHIN_DB_NAME', 'dolphin_crm')); }
if (!defined('DOLPHIN_DB_USER')) { define('DOLPHIN_DB_USER', dolphin_env('DOLPHIN_DB_USER', 'root')); }
if (!defined('DOLPHIN_DB_PASS')) { define('DOLPHIN_DB_PASS', dolphin_env('DOLPHIN_DB_PASS', '')); }
if (!defined('DOLPHIN_TIMEZONE')) { define('DOLPHIN_TIMEZONE', dolphin_env('DOLPHIN_TIMEZONE', 'America/Jamaica')); }

if (!function_exists('dolphin_session_offset')) {
    /** UTC offset such as "-05:00" for DOLPHIN_TIMEZONE, used to align MySQL's NOW(). */
    function dolphin_session_offset(): string
    {
        return (new DateTime('now', new DateTimeZone(DOLPHIN_TIMEZONE)))->format('P');
    }
}

if (!function_exists('dolphin_pdo')) {
    /**
     * Shared PDO connection: real prepared statements, exceptions on error,
     * associative arrays by default.
     *
     * @throws RuntimeException with a safe message if the database is unreachable
     */
    function dolphin_pdo(): PDO
    {
        static $pdo = null;
        if ($pdo instanceof PDO) {
            return $pdo;
        }
        try {
            $pdo = new PDO(
                sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', DOLPHIN_DB_HOST, DOLPHIN_DB_PORT, DOLPHIN_DB_NAME),
                DOLPHIN_DB_USER,
                DOLPHIN_DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
            $pdo->exec("SET time_zone = '" . dolphin_session_offset() . "'");
        } catch (PDOException $e) {
            error_log('[dolphin_crm] PDO connection failed: ' . $e->getMessage());
            throw new RuntimeException('Could not connect to the database.');
        }
        return $pdo;
    }
}

if (!function_exists('dolphin_mysqli')) {
    /**
     * Shared mysqli connection (utf8mb4).
     *
     * @throws RuntimeException with a safe message if the database is unreachable
     */
    function dolphin_mysqli(): mysqli
    {
        static $conn = null;
        if ($conn instanceof mysqli) {
            return $conn;
        }
        try {
            $candidate = new mysqli(DOLPHIN_DB_HOST, DOLPHIN_DB_USER, DOLPHIN_DB_PASS, DOLPHIN_DB_NAME, DOLPHIN_DB_PORT);
            if ($candidate->connect_errno) {
                throw new RuntimeException($candidate->connect_error);
            }
            $candidate->set_charset('utf8mb4');
            $candidate->query("SET time_zone = '" . dolphin_session_offset() . "'");
            $conn = $candidate;
        } catch (Throwable $e) {
            error_log('[dolphin_crm] mysqli connection failed: ' . $e->getMessage());
            throw new RuntimeException('Could not connect to the database.');
        }
        return $conn;
    }
}