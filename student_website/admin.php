<?php
session_start();
include 'auth.php';
requireRole('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="assets/theme.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — Student Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
            background: #eef2f8;
            display: flex;
            min-height: 100vh;
            color: #1e293b;
        }

        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #0c1e4a 0%, #061228 100%);
            color: #fff;
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            padding: 24px 18px;
            z-index: 100;
            border-right: 1px solid rgba(255,255,255,0.06);
        }

        .logo {
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .logo i {
            font-size: 1.5rem;
            color: #60a5fa;
        }

        .sidebar ul { list-style: none; }
        .sidebar ul li { margin: 6px 0; }

        .sidebar ul li a {
            text-decoration: none;
            color: rgba(255,255,255,0.75);
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: background 0.2s, color 0.2s;
        }

        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            background: rgba(29, 92, 255, 0.35);
            color: #fff;
        }

        .sidebar ul li a i { width: 20px; text-align: center; }

        .main {
            margin-left: 260px;
            width: calc(100% - 260px);
            padding: 28px 32px 40px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .topbar-text h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.02em;
        }

        .topbar-text p {
            color: #64748b;
            font-size: 0.95rem;
            margin-top: 4px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #fff;
            padding: 10px 18px;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(15,23,42,0.06);
            font-weight: 600;
            color: #334155;
        }

        .hero-banner {
            background: linear-gradient(135deg, #0c1e4a 0%, #1d4ed8 55%, #2563eb 100%);
            border-radius: 16px;
            padding: 32px 36px;
            margin-bottom: 28px;
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .hero-banner::after {
            content: '';
            position: absolute;
            right: -40px;
            top: -40px;
            width: 220px;
            height: 220px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
        }

        .hero-banner h2 {
            font-size: 1.35rem;
            font-weight: 700;
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
        }

        .hero-banner p {
            opacity: 0.9;
            font-size: 0.95rem;
            max-width: 520px;
            line-height: 1.5;
            position: relative;
            z-index: 1;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: #fff;
            border-radius: 14px;
            padding: 22px 24px;
            text-decoration: none;
            color: inherit;
            display: block;
            box-shadow: 0 1px 3px rgba(15,23,42,0.05);
            border: 1px solid #e2e8f0;
            transition: transform 0.2s, box-shadow 0.2s;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(15,23,42,0.08);
        }

        .stat-card.students::before { background: #2563eb; }
        .stat-card.teachers::before { background: #059669; }
        .stat-card.classes::before { background: #7c3aed; }
        .stat-card.subjects::before { background: #d97706; }

        .stat-card .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            margin-bottom: 16px;
        }

        .stat-card.students .stat-icon { background: #eff6ff; color: #2563eb; }
        .stat-card.teachers .stat-icon { background: #ecfdf5; color: #059669; }
        .stat-card.classes .stat-icon { background: #f5f3ff; color: #7c3aed; }
        .stat-card.subjects .stat-icon { background: #fffbeb; color: #d97706; }

        .stat-card .label {
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 6px;
        }

        .stat-card .value {
            font-size: 2rem;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.03em;
        }

        .overview-panel {
            background: #fff;
            border-radius: 16px;
            padding: 28px 32px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(15,23,42,0.05);
        }

        .overview-panel h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .overview-panel .subtitle {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 24px;
        }

        .modules-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        .module-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 18px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            text-decoration: none;
            color: #1e293b;
            transition: background 0.2s, border-color 0.2s;
        }

        .module-link:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        .module-link .module-text strong {
            display: block;
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .module-link .module-text span {
            font-size: 0.8rem;
            color: #64748b;
        }

        .module-link i.fa-chevron-right {
            color: #94a3b8;
            font-size: 0.85rem;
        }

        @media (max-width: 1100px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .modules-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 900px) {
            .sidebar { width: 72px; padding: 16px 10px; }
            .sidebar .logo span,
            .sidebar ul li a span { display: none; }
            .main { margin-left: 72px; width: calc(100% - 72px); padding: 20px; }
            .modules-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo">
            <i class="fa-solid fa-graduation-cap"></i>
            <span>Student Portal</span>
        </div>
        <ul>
            <li><a href="admin.php" class="active"><i class="fa-solid fa-house"></i><span>Dashboard</span></a></li>
            <li><a href="students.php"><i class="fa-solid fa-user-graduate"></i><span>Students</span></a></li>
            <li><a href="teachers.php"><i class="fa-solid fa-chalkboard-user"></i><span>Teachers</span></a></li>
            <li><a href="fee_management.php"><i class="fa-solid fa-dollar-sign"></i><span>Fee Management</span></a></li>
            <li><a href="results_management.php"><i class="fa-solid fa-chart-line"></i><span>Results</span></a></li>
            <li><a href="teacher_assignments.php"><i class="fa-solid fa-user-check"></i><span>Assign Teachers</span></a></li>
            <li><a href="classes.php"><i class="fa-solid fa-book-open"></i><span>Classes</span></a></li>
            <li><a href="subjects.php"><i class="fa-solid fa-book"></i><span>Subjects</span></a></li>
            <li><a href="attendance.php"><i class="fa-solid fa-clipboard-user"></i><span>Attendance</span></a></li>
            <li><a href="permissions.php"><i class="fa-solid fa-shield-halved"></i><span>Permissions</span></a></li>
            <li><a href="reports.php"><i class="fa-solid fa-chart-column"></i><span>Reports</span></a></li>
            <li><a href="backup.php"><i class="fa-solid fa-database"></i><span>Backup</span></a></li>
            <li><a href="settings.php"><i class="fa-solid fa-gear"></i><span>Settings</span></a></li>
            <li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a></li>
        </ul>
    </div>

    <div class="main">
        <div class="topbar">
            <div class="topbar-text">
                <h1>Dashboard</h1>
                <p>School administration overview</p>
            </div>
            <div class="admin-profile">
                <span class="profile-avatar" aria-hidden="true"></span>
                <span>Administrator</span>
            </div>
        </div>

        <section class="hero-banner">
            <h2>Welcome to the Admin Portal</h2>
            <p>Manage students, teachers, classes, fees, results, and attendance from one central control panel.</p>
        </section>

        <div class="stats-grid">
            <a href="students.php" class="stat-card students">
                <div class="stat-icon"><i class="fa-solid fa-user-graduate"></i></div>
                <div class="label">Students</div>
                <div class="value" id="totalStudents">—</div>
            </a>
            <a href="teachers.php" class="stat-card teachers">
                <div class="stat-icon"><i class="fa-solid fa-chalkboard-user"></i></div>
                <div class="label">Teachers</div>
                <div class="value" id="totalTeachers">—</div>
            </a>
            <a href="classes.php" class="stat-card classes">
                <div class="stat-icon"><i class="fa-solid fa-book-open"></i></div>
                <div class="label">Classes</div>
                <div class="value" id="totalClasses">—</div>
            </a>
            <a href="subjects.php" class="stat-card subjects">
                <div class="stat-icon"><i class="fa-solid fa-book"></i></div>
                <div class="label">Subjects</div>
                <div class="value" id="totalSubjects">—</div>
            </a>
        </div>

        <section class="overview-panel">
            <h3>Management modules</h3>
            <p class="subtitle">Quick access to core school operations</p>
            <div class="modules-grid">
                <a href="students.php" class="module-link">
                    <div class="module-text">
                        <strong>Students</strong>
                        <span>Enrolment & profiles</span>
                    </div>
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
                <a href="teachers.php" class="module-link">
                    <div class="module-text">
                        <strong>Teachers</strong>
                        <span>Staff accounts</span>
                    </div>
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
                <a href="teacher_assignments.php" class="module-link">
                    <div class="module-text">
                        <strong>Assign teachers</strong>
                        <span>Classes & subjects</span>
                    </div>
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
                <a href="fee_management.php" class="module-link">
                    <div class="module-text">
                        <strong>Fee management</strong>
                        <span>Payments & balances</span>
                    </div>
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
                <a href="results_management.php" class="module-link">
                    <div class="module-text">
                        <strong>Results</strong>
                        <span>Marks & grades</span>
                    </div>
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
                <a href="attendance.php" class="module-link">
                    <div class="module-text">
                        <strong>Attendance</strong>
                        <span>Daily records</span>
                    </div>
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
                <a href="classes.php" class="module-link">
                    <div class="module-text">
                        <strong>Classes</strong>
                        <span>Class structure</span>
                    </div>
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
                <a href="subjects.php" class="module-link">
                    <div class="module-text">
                        <strong>Subjects</strong>
                        <span>Curriculum</span>
                    </div>
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
                <a href="reports.php" class="module-link">
                    <div class="module-text">
                        <strong>Reports</strong>
                        <span>Academic reports</span>
                    </div>
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
            </div>
        </section>
    </div>

    <script>
        fetch('dashboard_counts.php')
            .then(r => r.json())
            .then(data => {
                document.getElementById('totalStudents').textContent = data.students ?? 0;
                document.getElementById('totalTeachers').textContent = data.teachers ?? 0;
                document.getElementById('totalClasses').textContent = data.classes ?? 0;
                document.getElementById('totalSubjects').textContent = data.subjects ?? 0;
            })
            .catch(() => {
                ['totalStudents','totalTeachers','totalClasses','totalSubjects'].forEach(id => {
                    document.getElementById(id).textContent = '—';
                });
            });
    </script>
    <script src="assets/theme.js" defer></script>
</body>
</html>
