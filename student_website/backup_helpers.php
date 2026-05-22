<?php

require_once __DIR__ . '/db.php';

function backup_directory(): string {
    $dir = __DIR__ . '/backups';
    if (!is_dir($dir)) {
        mkdir($dir, 0750, true);
    }
    return $dir;
}

function backup_safe_filename(string $name): bool {
    return (bool) preg_match('/^student_portal_[0-9]{8}_[0-9]{6}\.(sql|sqlite)$/', $name);
}

function backup_list_files(): array {
    $files = [];
    $paths = array_merge(
        glob(backup_directory() . '/student_portal_*.sql') ?: [],
        glob(backup_directory() . '/student_portal_*.sqlite') ?: []
    );
    foreach ($paths as $path) {
        $files[] = [
            'name' => basename($path),
            'size' => filesize($path),
            'created' => filemtime($path),
        ];
    }
    usort($files, fn($a, $b) => $b['created'] <=> $a['created']);
    return $files;
}

function backup_export_sql($conn): string {
    $output = "-- Student Portal Database Backup\n";
    $output .= '-- Generated: ' . date('c') . "\n\n";
    $output .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

    if ($conn instanceof mysqli) {
        $tablesResult = mysqli_query($conn, 'SHOW TABLES');
        while ($tableRow = mysqli_fetch_array($tablesResult)) {
            $table = $tableRow[0];
            $output .= backup_dump_table_mysqli($conn, $table);
        }
    } else {
        $tables = $conn->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")
            ->fetchAll(PDO::FETCH_COLUMN);
        foreach ($tables as $table) {
            $output .= backup_dump_table_pdo($conn, $table);
        }
    }

    $output .= "\nSET FOREIGN_KEY_CHECKS=1;\n";
    return $output;
}

function backup_dump_table_mysqli(mysqli $conn, string $table): string {
    $sql = '';
    $createResult = mysqli_query($conn, "SHOW CREATE TABLE `$table`");
    $createRow = mysqli_fetch_array($createResult);
    $sql .= "DROP TABLE IF EXISTS `$table`;\n";
    $sql .= $createRow[1] . ";\n\n";

    $rows = mysqli_query($conn, "SELECT * FROM `$table`");
    while ($row = mysqli_fetch_assoc($rows)) {
        $columns = array_map(fn($c) => "`$c`", array_keys($row));
        $values = [];
        foreach ($row as $value) {
            if ($value === null) {
                $values[] = 'NULL';
            } else {
                $values[] = "'" . mysqli_real_escape_string($conn, (string) $value) . "'";
            }
        }
        $sql .= 'INSERT INTO `' . $table . '` (' . implode(', ', $columns) . ') VALUES (' . implode(', ', $values) . ");\n";
    }
    $sql .= "\n";
    return $sql;
}

function backup_dump_table_pdo(PDO $conn, string $table): string {
    $sql = '';
    $create = $conn->query("SELECT sql FROM sqlite_master WHERE type='table' AND name=" . $conn->quote($table))
        ->fetchColumn();
    $sql .= "DROP TABLE IF EXISTS `$table`;\n";
    $sql .= $create . ";\n\n";

    $rows = $conn->query("SELECT * FROM `$table`")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $row) {
        $columns = array_map(fn($c) => "`$c`", array_keys($row));
        $values = [];
        foreach ($row as $value) {
            if ($value === null) {
                $values[] = 'NULL';
            } else {
                $values[] = $conn->quote((string) $value);
            }
        }
        $sql .= 'INSERT INTO `' . $table . '` (' . implode(', ', $columns) . ') VALUES (' . implode(', ', $values) . ");\n";
    }
    $sql .= "\n";
    return $sql;
}

function backup_create(): array {
    global $conn;

    if (!$conn) {
        return ['success' => false, 'message' => 'Database not connected'];
    }

    $timestamp = date('Ymd_His');

    if ($conn instanceof mysqli) {
        $filename = 'student_portal_' . $timestamp . '.sql';
        $path = backup_directory() . '/' . $filename;
        $content = backup_export_sql($conn);
        if (file_put_contents($path, $content) === false) {
            return ['success' => false, 'message' => 'Failed to write backup file'];
        }
        return [
            'success' => true,
            'message' => 'SQL backup created successfully',
            'filename' => $filename,
            'size' => filesize($path),
            'type' => 'mysql',
        ];
    }

    $sqliteSource = __DIR__ . '/data/student_portal.sqlite';
    if (is_file($sqliteSource)) {
        $filename = 'student_portal_' . $timestamp . '.sqlite';
        $path = backup_directory() . '/' . $filename;
        if (!copy($sqliteSource, $path)) {
            return ['success' => false, 'message' => 'Failed to copy SQLite database'];
        }
        return [
            'success' => true,
            'message' => 'SQLite backup created successfully',
            'filename' => $filename,
            'size' => filesize($path),
            'type' => 'sqlite',
        ];
    }

    $filename = 'student_portal_' . $timestamp . '.sql';
    $path = backup_directory() . '/' . $filename;
    $content = backup_export_sql($conn);
    if (file_put_contents($path, $content) === false) {
        return ['success' => false, 'message' => 'Failed to write backup file'];
    }

    return [
        'success' => true,
        'message' => 'SQL backup created successfully',
        'filename' => $filename,
        'size' => filesize($path),
        'type' => 'sql',
    ];
}

?>
