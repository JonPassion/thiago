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
    <title>Reports Management</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#f4f7fc;
            display:flex;
        }

        /* Sidebar */

        .sidebar{
            width:250px;
            height:100vh;
            background:linear-gradient(to bottom,#081b4b,#02102e);
            color:white;
            position:fixed;
            left:0;
            top:0;
            padding:20px;
        }

        .logo{
            font-size:28px;
            font-weight:bold;
            margin-bottom:40px;
            display:flex;
            align-items:center;
            gap:10px;
        }

        .sidebar ul{
            list-style:none;
        }

        .sidebar ul li{
            margin:18px 0;
        }

        .sidebar ul li a{
            text-decoration:none;
            color:white;
            display:flex;
            align-items:center;
            gap:15px;
            padding:14px;
            border-radius:10px;
            transition:0.3s;
            font-size:17px;
        }

        .sidebar ul li a:hover,
        .sidebar ul li a.active{
            background:#1d5cff;
        }

        /* Main Content */

        .main{
            margin-left:250px;
            width:calc(100% - 250px);
            padding:20px;
        }

        /* Topbar */

        .topbar{
            background:white;
            padding:18px 25px;
            border-radius:12px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
            margin-bottom:25px;
        }

        .topbar h2{
            color:#081b4b;
        }

        .admin-profile{
            display:flex;
            align-items:center;
            gap:10px;
            font-size:18px;
        }


        /* Report Form */

        .report-box{
            background:white;
            padding:30px;
            border-radius:15px;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
            margin-bottom:30px;
        }

        .report-box h2{
            margin-bottom:25px;
            color:#081b4b;
        }

        .form-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:20px;
            margin-bottom:25px;
        }

        .form-group{
            display:flex;
            flex-direction:column;
        }

        .form-group label{
            margin-bottom:8px;
            font-weight:bold;
            color:#333;
        }

        .form-group input,
        .form-group select{
            padding:14px;
            border:1px solid #ccc;
            border-radius:10px;
            font-size:16px;
            outline:none;
        }

        .form-group input:focus,
        .form-group select:focus{
            border-color:#1d5cff;
        }

        /* Buttons */

        .buttons{
            display:flex;
            gap:15px;
            flex-wrap:wrap;
        }

        .btn{
            border:none;
            padding:14px 24px;
            border-radius:10px;
            color:white;
            font-size:16px;
            cursor:pointer;
            transition:0.3s;
            font-weight:bold;
        }

        .btn:hover{
            opacity:0.9;
        }

        .blue{
            background:#1d5cff;
        }

        .green{
            background:#17b857;
        }

        .orange{
            background:#ff9800;
        }

        .purple{
            background:#8a3ffc;
        }

        /* Report Table */

        .table-box{
            background:white;
            padding:25px;
            border-radius:15px;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
        }

        .table-box h2{
            margin-bottom:20px;
            color:#081b4b;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th{
            background:#1d5cff;
            color:white;
            padding:15px;
            text-align:left;
        }

        table td{
            padding:15px;
            border-bottom:1px solid #ddd;
        }

        .action-btn{
            border:none;
            padding:8px 14px;
            color:white;
            border-radius:6px;
            cursor:pointer;
            margin-right:5px;
        }

        .view{
            background:#1d5cff;
        }

        .download{
            background:#17b857;
        }

        .print{
            background:#ff9800;
        }

        /* Responsive */

        @media(max-width:900px){

            .sidebar{
                width:80px;
            }

            .sidebar .logo span,
            .sidebar ul li a span{
                display:none;
            }

            .main{
                margin-left:80px;
                width:calc(100% - 80px);
            }

            table{
                font-size:14px;
            }
        }

    </style>

</head>

<body>

    <!-- Sidebar -->

    <div class="sidebar">

        <div class="logo">
            <i class="fa-solid fa-graduation-cap"></i>
            <span>Student Portal</span>
        </div>

        <ul>

            <li>
                <a href="admin.php">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a href="students.php">
                    <i class="fa-solid fa-user-graduate"></i>
                    <span>Students</span>
                </a>
            </li>

            <li>
                <a href="teachers.php">
                    <i class="fa-solid fa-chalkboard-user"></i>
                    <span>Teachers</span>
                </a>
            </li>

            <li>
                <a href="classes.php">
                    <i class="fa-solid fa-book-open"></i>
                    <span>Classes</span>
                </a>
            </li>

            <li>
                <a href="subjects.php">
                    <i class="fa-solid fa-book"></i>
                    <span>Subjects</span>
                </a>
            </li>

            <li>
                <a href="reports.php" class="active">
                    <i class="fa-solid fa-chart-column"></i>
                    <span>Reports</span>
                </a>
            </li>

            <li>
                <a href="settings.php">
                    <i class="fa-solid fa-gear"></i>
                    <span>Settings</span>
                </a>
            </li>

            <li>
                <a href="logout.php">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>
                </a>
            </li>

        </ul>

    </div>

    <!-- Main Content -->

    <div class="main">

        <!-- Topbar -->

        <div class="topbar">

            <h2>Reports Management</h2>

            <div class="admin-profile">
                <span class="profile-avatar" aria-hidden="true"></span>
                <span>Admin</span>
            </div>

        </div>

        <!-- Report Form -->

        <div class="report-box">

            <h2>Generate Student Report</h2>

            <div class="form-grid">

                <div class="form-group">

                    <label>Student Name</label>

                    <select id="studentSelect">
                        <option value="">Select Student</option>
                    </select>

                </div>

                <div class="form-group">

                    <label>Class</label>

                    <select id="classFilter">
                        <option value="">All Classes</option>
                    </select>

                </div>

                <div class="form-group">

                    <label>Term</label>

                    <select id="termSelect">
                        <option value="">All Terms</option>
                        <option>Term 1</option>
                        <option>Term 2</option>
                        <option>Term 3</option>
                    </select>

                </div>

                <div class="form-group">

                    <label>Year</label>

                    <input type="number" id="yearInput" placeholder="Enter year">

                </div>

            </div>

            <!-- Buttons -->

            <div class="buttons">

                <button class="btn blue" type="button" onclick="openReport('preview')">
                    <i class="fa-solid fa-file"></i>
                    Generate Report
                </button>

                <button class="btn green" type="button" onclick="openReport('download')">
                    <i class="fa-solid fa-download"></i>
                    Download PDF
                </button>

                <button class="btn orange" type="button" onclick="openReport('print')">
                    <i class="fa-solid fa-print"></i>
                    Print Report
                </button>

                <button class="btn purple" type="button" onclick="openReport('preview')">
                    <i class="fa-solid fa-eye"></i>
                    Preview
                </button>

            </div>

        </div>

        <!-- Reports Table -->

        <div class="table-box">

            <h2>Generated Reports</h2>

            <table>
                <thead>
                <tr>
                    <th>Report ID</th>
                    <th>Student</th>
                    <th>Class</th>
                    <th>Term</th>
                    <th>Avg Marks</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody id="reportsTableBody">
                <tr><td colspan="6">Loading...</td></tr>
                </tbody>

            </table>

        </div>

    </div>

    <script>
        document.getElementById('yearInput').value = new Date().getFullYear();

        function reportUrl(studentId, term, year) {
            const qs = new URLSearchParams({ student_id: studentId, term: term || '', year: year || '' });
            return 'report_view.php?' + qs.toString();
        }

        function openReport(mode) {
            const studentId = document.getElementById('studentSelect').value;
            const term = document.getElementById('termSelect').value;
            const year = document.getElementById('yearInput').value;
            if (!studentId) {
                alert('Please select a student');
                return;
            }
            const url = reportUrl(studentId, term, year);
            if (mode === 'print') {
                const w = window.open(url, '_blank');
                w.onload = () => w.print();
            } else {
                window.open(url, '_blank');
            }
        }

        function viewReport(studentId, term) {
            const year = document.getElementById('yearInput').value;
            window.open(reportUrl(studentId, term, year), '_blank');
        }

        function loadStudents() {
            fetch('fetch_students.php')
                .then(r => r.json())
                .then(students => {
                    const sel = document.getElementById('studentSelect');
                    const classFilter = document.getElementById('classFilter');
                    const classes = new Set();
                    sel.innerHTML = '<option value="">Select Student</option>';
                    students.forEach(s => {
                        if (s.class_name) classes.add(s.class_name);
                        const opt = document.createElement('option');
                        opt.value = s.student_id;
                        opt.textContent = s.student_name + ' (' + s.student_id + ')';
                        opt.dataset.className = s.class_name || '';
                        sel.appendChild(opt);
                    });
                    classFilter.innerHTML = '<option value="">All Classes</option>';
                    [...classes].sort().forEach(c => {
                        const opt = document.createElement('option');
                        opt.value = c;
                        opt.textContent = c;
                        classFilter.appendChild(opt);
                    });
                });
        }

        function loadReportsList() {
            fetch('get_reports_list.php')
                .then(r => r.json())
                .then(data => {
                    const tbody = document.getElementById('reportsTableBody');
                    const reports = data.reports || [];
                    if (!reports.length) {
                        tbody.innerHTML = '<tr><td colspan="6">No reports yet — add student results first</td></tr>';
                        return;
                    }
                    tbody.innerHTML = reports.map(rep => `<tr>
                        <td>${rep.report_id}</td>
                        <td>${rep.student_name}</td>
                        <td>${rep.class_name || '—'}</td>
                        <td>${rep.term}</td>
                        <td>${rep.average_marks ?? '—'}</td>
                        <td>
                            <button class="action-btn view" onclick="viewReport('${rep.student_id}', '${rep.term}')">View</button>
                            <button class="action-btn download" onclick="viewReport('${rep.student_id}', '${rep.term}')">Download</button>
                            <button class="action-btn print" onclick="viewReport('${rep.student_id}', '${rep.term}')">Print</button>
                        </td>
                    </tr>`).join('');
                });
        }

        document.getElementById('classFilter').addEventListener('change', function() {
            const cls = this.value;
            document.querySelectorAll('#studentSelect option').forEach(opt => {
                if (!opt.value) return;
                opt.hidden = cls && opt.dataset.className !== cls;
            });
        });

        loadStudents();
        loadReportsList();
    </script>
    <script src="assets/theme.js" defer></script>
</body>
</html>