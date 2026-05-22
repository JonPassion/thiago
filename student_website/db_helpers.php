<?php

function db_is_mysqli($conn): bool {
    return $conn instanceof mysqli;
}

function db_hash_password(string $password): string {
    return password_hash($password, PASSWORD_DEFAULT);
}

/** Truncate hash for safe display in admin tables. */
function db_format_password_hash(?string $stored): string {
    if ($stored === null || $stored === '') {
        return '—';
    }
    if (strlen($stored) <= 32) {
        return $stored;
    }
    return substr($stored, 0, 28) . '…';
}

/** Verify password; supports legacy plaintext hashes during migration. */
function db_verify_password(string $password, string $stored): bool {
    if ($stored === '') {
        return false;
    }
    if (str_starts_with($stored, '$2y$') || str_starts_with($stored, '$2a$') || str_starts_with($stored, '$argon')) {
        return password_verify($password, $stored);
    }
    return hash_equals($stored, $password);
}

function db_fetch_all($conn, string $sql, string $types = '', array $params = []): array {
    if (db_is_mysqli($conn)) {
        if ($types === '' && $params === []) {
            $result = mysqli_query($conn, $sql);
            if (!$result) {
                return [];
            }
            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            return $rows;
        }
        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) {
            return [];
        }
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if (!$result) {
            mysqli_stmt_close($stmt);
            return [];
        }
        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        mysqli_stmt_close($stmt);
        return $rows;
    }

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return [];
    }
}

function db_fetch_one($conn, string $sql, string $types = '', array $params = []): ?array {
    $rows = db_fetch_all($conn, $sql, $types, $params);
    return $rows[0] ?? null;
}

function db_execute($conn, string $sql, string $types = '', array $params = []): bool {
    if (db_is_mysqli($conn)) {
        if ($types === '' && $params === []) {
            return mysqli_query($conn, $sql) !== false;
        }
        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }

    try {
        $stmt = $conn->prepare($sql);
        return $stmt->execute($params);
    } catch (Exception $e) {
        return false;
    }
}

function db_upsert_permission($conn, string $role, string $permission_name, int $can_view): bool {
    if (db_is_mysqli($conn)) {
        $sql = "INSERT INTO permissions (role, permission_name, can_view)
                VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE can_view = VALUES(can_view)";
        return db_execute($conn, $sql, 'ssi', [$role, $permission_name, $can_view]);
    }

    $existing = db_fetch_one(
        $conn,
        "SELECT id FROM permissions WHERE role = ? AND permission_name = ?",
        'ss',
        [$role, $permission_name]
    );
    if ($existing) {
        return db_execute(
            $conn,
            "UPDATE permissions SET can_view = ? WHERE role = ? AND permission_name = ?",
            'iss',
            [$can_view, $role, $permission_name]
        );
    }
    return db_execute(
        $conn,
        "INSERT INTO permissions (role, permission_name, can_view) VALUES (?, ?, ?)",
        'ssi',
        [$role, $permission_name, $can_view]
    );
}

function sqlite_migrate_schema(PDO $sqlite): void {
    $addColumn = function (string $table, string $column, string $definition) use ($sqlite) {
        try {
            $sqlite->exec("ALTER TABLE $table ADD COLUMN $column $definition");
        } catch (Exception $e) {
            // column already exists
        }
    };

    $addColumn('students', 'gender', 'TEXT');
    $addColumn('students', 'class_name', 'TEXT');
    $addColumn('students', 'parent_contact', 'TEXT');
    $addColumn('teachers', 'gender', 'TEXT');
    $addColumn('teachers', 'subject', 'TEXT');
    $addColumn('teachers', 'phone', 'TEXT');
    $addColumn('subjects', 'description', 'TEXT');
    $addColumn('subjects', 'credits', 'INTEGER DEFAULT 0');
    $addColumn('subjects', 'teacher_id', 'INTEGER');
    $addColumn('subjects', 'subject_code', 'TEXT');
    $addColumn('subjects', 'class_name', 'TEXT');
    $addColumn('subjects', 'department', 'TEXT');
    $addColumn('results', 'created_at', 'DATETIME DEFAULT CURRENT_TIMESTAMP');
    $addColumn('fee_payments', 'payment_date', 'DATETIME DEFAULT CURRENT_TIMESTAMP');

    $sqlite->exec("CREATE TABLE IF NOT EXISTS admins (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE,
        password TEXT
    )");

    $addColumn('classes', 'teacher_id', 'INTEGER');
    $addColumn('classes', 'class_teacher', 'TEXT');
    $addColumn('classes', 'capacity', 'INTEGER DEFAULT 40');

    $sqlite->exec("CREATE TABLE IF NOT EXISTS attendance (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        student_id TEXT NOT NULL,
        class_name TEXT,
        attendance_date TEXT NOT NULL,
        status TEXT DEFAULT 'present',
        marked_by INTEGER,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        UNIQUE(student_id, attendance_date)
    )");

    $sqlite->exec("CREATE TABLE IF NOT EXISTS portal_settings (
        setting_key TEXT PRIMARY KEY,
        setting_value TEXT
    )");

    $admin = db_fetch_one($sqlite, "SELECT id FROM admins WHERE username = ?", 's', ['admin']);
    if (!$admin) {
        db_execute($sqlite, "INSERT INTO admins (username, password) VALUES (?, ?)", 'ss', [
            'admin',
            db_hash_password('admin123'),
        ]);
    }
}

function db_ensure_schema($conn): void {
    if (db_is_mysqli($conn)) {
        $addColumn = function (string $table, string $column, string $definition) use ($conn) {
            $check = mysqli_query($conn, "SHOW COLUMNS FROM `$table` LIKE '$column'");
            if ($check && mysqli_num_rows($check) === 0) {
                mysqli_query($conn, "ALTER TABLE `$table` ADD COLUMN `$column` $definition");
            }
        };
        $addColumn('classes', 'teacher_id', 'INT DEFAULT NULL');
        $addColumn('subjects', 'teacher_id', 'INT DEFAULT NULL');
        $addColumn('subjects', 'subject_code', 'VARCHAR(20) DEFAULT NULL');
        $addColumn('subjects', 'class_name', 'VARCHAR(50) DEFAULT NULL');
        $addColumn('subjects', 'department', 'VARCHAR(50) DEFAULT NULL');
        mysqli_query($conn, "CREATE TABLE IF NOT EXISTS attendance (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id VARCHAR(50) NOT NULL,
            class_name VARCHAR(50) DEFAULT NULL,
            attendance_date DATE NOT NULL,
            status VARCHAR(20) DEFAULT 'present',
            marked_by INT DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_daily (student_id, attendance_date)
        )");
        mysqli_query($conn, "CREATE TABLE IF NOT EXISTS portal_settings (
            setting_key VARCHAR(100) NOT NULL PRIMARY KEY,
            setting_value TEXT
        )");

        $unlinked = db_fetch_all(
            $conn,
            "SELECT c.id, c.class_teacher FROM classes c
             WHERE (c.teacher_id IS NULL OR c.teacher_id = 0)
             AND c.class_teacher IS NOT NULL AND c.class_teacher != ''"
        );
        foreach ($unlinked as $row) {
            $teacher = db_fetch_one(
                $conn,
                'SELECT id FROM teachers WHERE teacher_name = ? LIMIT 1',
                's',
                [$row['class_teacher']]
            );
            if ($teacher) {
                db_execute(
                    $conn,
                    'UPDATE classes SET teacher_id = ? WHERE id = ?',
                    'ii',
                    [(int)$teacher['id'], (int)$row['id']]
                );
            }
        }
        return;
    }

    sqlite_migrate_schema($conn);
}
