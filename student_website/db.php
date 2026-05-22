<?php

require_once __DIR__ . '/db_helpers.php';

$mysqlHost = "127.0.0.1";
$mysqlPort = 3307;
$mysqlUser = "student_user";
$mysqlPass = "student_pass123";
$mysqlDb = "student_portal";

try {
    $conn = mysqli_connect($mysqlHost, $mysqlUser, $mysqlPass, $mysqlDb, $mysqlPort);
} catch (Exception $e) {
    $conn = false;
}

if (!$conn) {
    try {
        $conn = mysqli_connect("localhost", $mysqlUser, $mysqlPass, $mysqlDb);
    } catch (Exception $e) {
        $conn = false;
    }
}

if ($conn instanceof mysqli) {
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL
    )");
    $adminCheck = mysqli_query($conn, "SELECT id FROM admins WHERE username = 'admin' LIMIT 1");
    if ($adminCheck && mysqli_num_rows($adminCheck) === 0) {
        $hash = db_hash_password('admin123');
        $stmt = mysqli_prepare($conn, "INSERT INTO admins (username, password) VALUES ('admin', ?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 's', $hash);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }
}

if (!$conn) {
    try {
        $dataDir = __DIR__ . '/data';
        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0755, true);
        }
        $sqliteFile = $dataDir . '/student_portal.sqlite';
        $sqlite = new PDO('sqlite:' . $sqliteFile);
        $sqlite->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sqlite->exec("CREATE TABLE IF NOT EXISTS students (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            student_id TEXT UNIQUE,
            student_name TEXT,
            password TEXT,
            gender TEXT,
            class_name TEXT,
            parent_contact TEXT,
            fee_status TEXT DEFAULT 'unpaid',
            total_fees REAL DEFAULT 0,
            fees_paid REAL DEFAULT 0
        )");

        $sqlite->exec("CREATE TABLE IF NOT EXISTS teachers (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            teacher_name TEXT,
            username TEXT UNIQUE,
            password TEXT,
            gender TEXT,
            subject TEXT,
            phone TEXT
        )");

        $sqlite->exec("CREATE TABLE IF NOT EXISTS classes (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            class_name TEXT UNIQUE,
            class_teacher TEXT,
            teacher_id INTEGER,
            capacity INTEGER DEFAULT 40,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");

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

        $sqlite->exec("CREATE TABLE IF NOT EXISTS subjects (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            subject_name TEXT,
            subject_code TEXT,
            teacher_id INTEGER,
            class_name TEXT,
            department TEXT,
            description TEXT,
            credits INTEGER DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");

        $sqlite->exec("CREATE TABLE IF NOT EXISTS results (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            student_id TEXT,
            subject TEXT,
            term TEXT,
            marks REAL,
            grade TEXT,
            comments TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");

        $sqlite->exec("CREATE TABLE IF NOT EXISTS permissions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            role TEXT,
            permission_name TEXT,
            can_view INTEGER DEFAULT 0,
            UNIQUE(role, permission_name)
        )");

        $sqlite->exec("CREATE TABLE IF NOT EXISTS fee_payments (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            student_id TEXT,
            amount REAL,
            payment_method TEXT,
            term TEXT,
            payment_date DATETIME DEFAULT CURRENT_TIMESTAMP,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");

        sqlite_migrate_schema($sqlite);

        $conn = $sqlite;

        function mysqli_query($conn, $sql) {
            global $sqlite;
            try {
                $trim = ltrim($sql);
                if (stripos($trim, 'select') === 0) {
                    $stmt = $sqlite->query($sql);
                    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    $res = new stdClass();
                    $res->rows = $rows;
                    $res->pos = 0;
                    return $res;
                }
                $ret = $sqlite->exec($sql);
                return $ret !== false;
            } catch (Exception $e) {
                return false;
            }
        }

        function mysqli_num_rows($result) {
            if (!$result) {
                return 0;
            }
            return count($result->rows);
        }

        function mysqli_fetch_assoc($result) {
            if (!$result) {
                return null;
            }
            if ($result->pos < count($result->rows)) {
                return $result->rows[$result->pos++];
            }
            return null;
        }

        function mysqli_prepare($conn, $sql) {
            global $sqlite;
            return $sqlite->prepare($sql);
        }

        function mysqli_stmt_bind_param($stmt, $types, &...$params) {
            foreach ($params as $i => $value) {
                $stmt->bindValue($i + 1, $value);
            }
        }

        function mysqli_stmt_execute($stmt) {
            return $stmt->execute();
        }

        function mysqli_stmt_get_result($stmt) {
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $res = new stdClass();
            $res->rows = $rows;
            $res->pos = 0;
            return $res;
        }

        function mysqli_stmt_close($stmt) {
            $stmt = null;
        }

        function mysqli_connect_error() {
            return '';
        }

        function mysqli_error($conn) {
            return '';
        }
    } catch (Exception $e) {
        if (defined('DB_MIGRATION_MODE')) {
            $conn = null;
        } else {
            die("SQLite fallback failed: " . $e->getMessage());
        }
    }
}

if ($conn) {
    db_ensure_schema($conn);
}

?>
