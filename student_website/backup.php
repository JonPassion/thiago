<?php
session_start();
include 'auth.php';
requireRole('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Backup - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:Arial,Helvetica,sans-serif;}
        body{background:#f4f7fc;display:flex;}
        .sidebar{width:250px;height:100vh;background:linear-gradient(to bottom,#081b4b,#02102e);color:white;position:fixed;left:0;top:0;padding:20px;}
        .logo{font-size:28px;font-weight:bold;margin-bottom:40px;display:flex;align-items:center;gap:10px;}
        .sidebar ul{list-style:none;}
        .sidebar ul li{margin:18px 0;}
        .sidebar ul li a{text-decoration:none;color:white;display:flex;align-items:center;gap:15px;padding:14px;border-radius:10px;transition:0.3s;font-size:17px;}
        .sidebar ul li a:hover,.sidebar ul li a.active{background:#1d5cff;}
        .main{margin-left:250px;width:calc(100% - 250px);padding:20px;}
        .topbar{background:white;padding:18px 25px;border-radius:12px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 8px rgba(0,0,0,0.1);margin-bottom:25px;}
        .topbar h2{color:#081b4b;}
        .admin-profile{display:flex;align-items:center;gap:10px;font-size:18px;}
        .backup-panel{background:white;padding:30px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.1);margin-bottom:25px;}
        .backup-panel h3{color:#081b4b;margin-bottom:12px;display:flex;align-items:center;gap:10px;}
        .backup-panel p{color:#666;line-height:1.6;margin-bottom:20px;}
        .backup-actions{display:flex;flex-wrap:wrap;gap:12px;margin-bottom:25px;}
        .btn{padding:12px 22px;border:none;border-radius:8px;font-size:15px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:8px;}
        .btn-primary{background:#1d5cff;color:white;}
        .btn-primary:hover{background:#1548cc;}
        .btn-primary:disabled{opacity:0.6;cursor:not-allowed;}
        .btn-secondary{background:#e9ecef;color:#333;}
        .backup-msg{padding:12px 16px;border-radius:8px;margin-bottom:16px;display:none;}
        .backup-msg.success{display:block;background:#d4edda;color:#155724;}
        .backup-msg.error{display:block;background:#f8d7da;color:#721c24;}
        .backup-table{width:100%;border-collapse:collapse;}
        .backup-table th,.backup-table td{padding:14px;text-align:left;border-bottom:1px solid #eee;}
        .backup-table th{background:#f8f9fa;color:#081b4b;font-size:13px;text-transform:uppercase;}
        .backup-table a{color:#1d5cff;font-weight:600;text-decoration:none;}
        .backup-empty{text-align:center;color:#888;padding:30px;}
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">
            <i class="fa-solid fa-graduation-cap"></i>
            <span>Student Portal</span>
        </div>
        <ul>
            <li><a href="admin.php"><i class="fa-solid fa-house"></i><span>Dashboard</span></a></li>
            <li><a href="students.php"><i class="fa-solid fa-user-graduate"></i><span>Students</span></a></li>
            <li><a href="teachers.php"><i class="fa-solid fa-chalkboard-user"></i><span>Teachers</span></a></li>
            <li><a href="fee_management.php"><i class="fa-solid fa-dollar-sign"></i><span>Fee Management</span></a></li>
            <li><a href="results_management.php"><i class="fa-solid fa-chart-line"></i><span>Results</span></a></li>
            <li><a href="classes.php"><i class="fa-solid fa-book-open"></i><span>Classes</span></a></li>
            <li><a href="subjects.php"><i class="fa-solid fa-book"></i><span>Subjects</span></a></li>
            <li><a href="permissions.php"><i class="fa-solid fa-shield-halved"></i><span>Permissions</span></a></li>
            <li><a href="reports.php"><i class="fa-solid fa-chart-column"></i><span>Reports</span></a></li>
            <li><a href="backup.php" class="active"><i class="fa-solid fa-database"></i><span>Backup</span></a></li>
            <li><a href="settings.php"><i class="fa-solid fa-gear"></i><span>Settings</span></a></li>
            <li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a></li>
        </ul>
    </div>

    <div class="main">
        <div class="topbar">
            <h2>Database Backup</h2>
            <div class="admin-profile">
                <span class="profile-avatar" aria-hidden="true"></span>
                <span>Admin</span>
            </div>
        </div>

        <div class="backup-panel">
            <h3><i class="fa-solid fa-cloud-arrow-down"></i> Create &amp; Download Backup</h3>
            <p>
                Export a full copy of the student portal database (students, teachers, fees, results, permissions).
                Store backups safely off-server. Creating a new backup does not delete older files.
            </p>
            <div id="backupMessage" class="backup-msg"></div>
            <div class="backup-actions">
                <button type="button" class="btn btn-primary" id="createBackupBtn" onclick="createBackup()">
                    <i class="fa-solid fa-plus"></i> Create New Backup
                </button>
                <button type="button" class="btn btn-secondary" onclick="loadBackups()">
                    <i class="fa-solid fa-rotate"></i> Refresh List
                </button>
            </div>

            <table class="backup-table">
                <thead>
                    <tr>
                        <th>File</th>
                        <th>Size</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="backupTableBody">
                    <tr><td colspan="4" class="backup-empty">Loading backups…</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function showMessage(text, type) {
            const el = document.getElementById('backupMessage');
            el.textContent = text;
            el.className = 'backup-msg ' + type;
        }

        function createBackup() {
            const btn = document.getElementById('createBackupBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Creating…';

            fetch('backup_create.php', { method: 'POST' })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        showMessage(data.message + ' (' + data.filename + ')', 'success');
                        loadBackups();
                    } else {
                        showMessage(data.message || 'Backup failed', 'error');
                    }
                })
                .catch(() => showMessage('Network error while creating backup', 'error'))
                .finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa-solid fa-plus"></i> Create New Backup';
                });
        }

        function loadBackups() {
            fetch('backup_list.php')
                .then(r => r.json())
                .then(data => {
                    const tbody = document.getElementById('backupTableBody');
                    if (!data.backups || data.backups.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="4" class="backup-empty">No backups yet. Click "Create New Backup".</td></tr>';
                        return;
                    }
                    tbody.innerHTML = '';
                    data.backups.forEach(b => {
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td>${b.name}</td>
                            <td>${b.size_human}</td>
                            <td>${b.created_human}</td>
                            <td><a href="backup_download.php?file=${encodeURIComponent(b.name)}"><i class="fa-solid fa-download"></i> Download</a></td>
                        `;
                        tbody.appendChild(tr);
                    });
                })
                .catch(() => {
                    document.getElementById('backupTableBody').innerHTML =
                        '<tr><td colspan="4" class="backup-empty">Could not load backup list</td></tr>';
                });
        }

        loadBackups();
    </script>
    <script src="assets/theme.js"></script>
</body>
</html>
