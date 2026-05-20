<?php
/**
 * One-time migration: hash plaintext passwords for students, teachers, and admins.
 * Safe to re-run — already-hashed passwords are skipped.
 *
 * CLI:  php migrate_passwords.php
 * Web:  http://localhost/student_website/migrate_passwords.php?key=YOUR_SECRET
 */

declare(strict_types=1);

$isCli = PHP_SAPI === 'cli';

function log_line(string $message): void {
    echo $message . PHP_EOL;
}

define('DB_MIGRATION_MODE', true);
require_once __DIR__ . '/db.php';

if (!$conn) {
    log_line('ERROR: Could not connect to the database.');
    log_line('');
    log_line('Start MariaDB/MySQL first, then run this script again.');
    log_line('  Docker:  docker start <your-mariadb-container>');
    log_line('  Local:   sudo systemctl start mariadb   (or mysql)');
    log_line('');
    log_line('Expected connection (from db.php):');
    log_line('  Host: 127.0.0.1  Port: 3307  DB: student_portal  User: student_user');
    log_line('  Fallback: localhost with the same credentials');
    log_line('');
    log_line('CLI test: php -r \'var_dump(@mysqli_connect("127.0.0.1","student_user","student_pass123","student_portal",3307));\'');
    exit(1);
}

if (!$isCli) {
    $expectedKey = getenv('MIGRATE_PASSWORDS_KEY') ?: 'migrate-once-change-me';
    $providedKey = $_GET['key'] ?? '';
    if (!hash_equals($expectedKey, $providedKey)) {
        http_response_code(403);
        die('Forbidden. Run from CLI or pass ?key= matching MIGRATE_PASSWORDS_KEY.');
    }
    header('Content-Type: text/plain; charset=utf-8');
}

function is_already_hashed(string $password): bool {
    return str_starts_with($password, '$2y$')
        || str_starts_with($password, '$2a$')
        || str_starts_with($password, '$argon');
}

function migrate_table($conn, string $table, string $idColumn, string $passwordColumn): array {
    $rows = db_fetch_all($conn, "SELECT $idColumn, $passwordColumn FROM $table");
    $migrated = 0;
    $skipped = 0;

    foreach ($rows as $row) {
        $id = $row[$idColumn];
        $stored = (string)($row[$passwordColumn] ?? '');

        if ($stored === '') {
            $skipped++;
            continue;
        }

        if (is_already_hashed($stored)) {
            $skipped++;
            continue;
        }

        $hashed = db_hash_password($stored);
        $ok = db_execute(
            $conn,
            "UPDATE $table SET $passwordColumn = ? WHERE $idColumn = ?",
            'si',
            [$hashed, $id]
        );

        if ($ok) {
            $migrated++;
            log_line("  [ok] $table id=$id");
        } else {
            log_line("  [FAIL] $table id=$id");
        }
    }

    return ['migrated' => $migrated, 'skipped' => $skipped, 'total' => count($rows)];
}

log_line('=== Password migration started ===');
log_line('Driver: ' . (db_is_mysqli($conn) ? 'MySQL/MariaDB (mysqli)' : 'SQLite (PDO)'));
log_line('');

$summary = [];

log_line('Students:');
$summary['students'] = migrate_table($conn, 'students', 'id', 'password');

log_line('');
log_line('Teachers:');
$summary['teachers'] = migrate_table($conn, 'teachers', 'id', 'password');

log_line('');
log_line('Admins:');
$summary['admins'] = migrate_table($conn, 'admins', 'id', 'password');

log_line('');
log_line('=== Summary ===');

$totalMigrated = 0;
$totalSkipped = 0;

foreach ($summary as $table => $stats) {
    log_line(sprintf(
        '%s: %d migrated, %d skipped (already hashed or empty), %d rows scanned',
        $table,
        $stats['migrated'],
        $stats['skipped'],
        $stats['total']
    ));
    $totalMigrated += $stats['migrated'];
    $totalSkipped += $stats['skipped'];
}

log_line('');
log_line("Done. Total migrated: $totalMigrated");

if ($totalMigrated === 0) {
    log_line('Nothing to migrate — all passwords are already hashed or empty.');
} else {
    log_line('Users can still log in with the same passwords; only storage format changed.');
}

if (!$isCli) {
    log_line('');
    log_line('Delete or restrict access to this file after migration.');
}
