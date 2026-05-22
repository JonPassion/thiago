<?php
session_start();
include 'auth.php';
requireRole(['admin', 'teacher']);
$isTeacher = ($_SESSION['user_role'] ?? '') === 'teacher';
$isAdmin = !$isTeacher;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="assets/theme.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Results Management - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body{
            background:linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display:flex;
            min-height:100vh;
        }
        .sidebar{
            width:260px;
            height:100vh;
            background:linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
            color:white;
            position:fixed;
            left:0;
            top:0;
            padding:25px 20px;
            box-shadow:4px 0 15px rgba(0,0,0,0.1);
        }
        .logo{
            font-size:26px;
            font-weight:bold;
            margin-bottom:45px;
            display:flex;
            align-items:center;
            gap:12px;
            padding-bottom:20px;
            border-bottom:2px solid rgba(255,255,255,0.1);
        }
        .logo i{
            font-size:32px;
            background:linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip:text;
            background-clip:text;
            -webkit-text-fill-color:transparent;
        }
        .sidebar ul{
            list-style:none;
        }
        .sidebar ul li{
            margin:12px 0;
        }
        .sidebar ul li a{
            text-decoration:none;
            color:rgba(255,255,255,0.8);
            display:flex;
            align-items:center;
            gap:15px;
            padding:14px 16px;
            border-radius:12px;
            transition:all 0.3s ease;
            font-size:15px;
            font-weight:500;
        }
        .sidebar ul li a:hover{
            background:linear-gradient(135deg, rgba(102,126,234,0.2), rgba(118,75,162,0.2));
            color:white;
            transform:translateX(5px);
        }
        .sidebar ul li a.active{
            background:linear-gradient(135deg, #667eea, #764ba2);
            color:white;
            box-shadow:0 4px 15px rgba(102,126,234,0.4);
        }
        .main{
            margin-left:260px;
            width:calc(100% - 260px);
            padding:30px;
        }
        .topbar{
            background:rgba(255,255,255,0.95);
            backdrop-filter:blur(10px);
            padding:20px 30px;
            border-radius:16px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 8px 32px rgba(0,0,0,0.1);
            margin-bottom:30px;
        }
        .topbar h2{
            background:linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip:text;
            background-clip:text;
            -webkit-text-fill-color:transparent;
            font-size:28px;
            font-weight:bold;
        }
        .content{
            background:rgba(255,255,255,0.95);
            backdrop-filter:blur(10px);
            padding:35px;
            border-radius:20px;
            box-shadow:0 8px 32px rgba(0,0,0,0.1);
        }
        .form-container{
            background:linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding:30px;
            border-radius:16px;
            margin-bottom:35px;
            box-shadow:0 4px 15px rgba(0,0,0,0.05);
        }
        .form-container h3{
            color:#1a1a2e;
            margin-bottom:25px;
            font-size:22px;
            font-weight:bold;
        }
        .form-row{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
            margin-bottom:20px;
        }
        .form-group{
            margin-bottom:20px;
        }
        .form-group label{
            display:block;
            margin-bottom:10px;
            font-weight:600;
            color:#333;
            font-size:14px;
        }
        .form-group input,
        .form-group select,
        .form-group textarea{
            width:100%;
            padding:14px 16px;
            border:2px solid #e0e0e0;
            border-radius:10px;
            font-size:15px;
            transition:all 0.3s ease;
            background:white;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus{
            outline:none;
            border-color:#667eea;
            box-shadow:0 0 0 3px rgba(102,126,234,0.1);
        }
        .form-group textarea{
            resize:vertical;
            min-height:90px;
        }
        .btn{
            background:linear-gradient(135deg, #667eea, #764ba2);
            color:white;
            border:none;
            padding:14px 30px;
            border-radius:10px;
            cursor:pointer;
            font-size:16px;
            font-weight:600;
            transition:all 0.3s ease;
            box-shadow:0 4px 15px rgba(102,126,234,0.3);
        }
        .btn:hover{
            transform:translateY(-2px);
            box-shadow:0 6px 20px rgba(102,126,234,0.4);
        }
        .results-table{
            width:100%;
            border-collapse:collapse;
            margin-top:25px;
            background:white;
            border-radius:12px;
            overflow:hidden;
            box-shadow:0 4px 15px rgba(0,0,0,0.05);
        }
        .results-table th,
        .results-table td{
            padding:18px;
            text-align:left;
            border-bottom:1px solid #f0f0f0;
        }
        .results-table th{
            background:linear-gradient(135deg, #667eea, #764ba2);
            color:white;
            font-weight:600;
            font-size:14px;
            text-transform:uppercase;
            letter-spacing:0.5px;
        }
        .results-table tr:hover{
            background:#f8f9fa;
        }
        .grade-a{background:linear-gradient(135deg, #00b894, #00cec9); color:white; padding:6px 16px; border-radius:20px; font-weight:bold; font-size:13px;}
        .grade-b{background:linear-gradient(135deg, #0984e3, #74b9ff); color:white; padding:6px 16px; border-radius:20px; font-weight:bold; font-size:13px;}
        .grade-c{background:linear-gradient(135deg, #fdcb6e, #f39c12); color:white; padding:6px 16px; border-radius:20px; font-weight:bold; font-size:13px;}
        .grade-d{background:linear-gradient(135deg, #e17055, #d63031); color:white; padding:6px 16px; border-radius:20px; font-weight:bold; font-size:13px;}
        .grade-f{background:linear-gradient(135deg, #636e72, #2d3436); color:white; padding:6px 16px; border-radius:20px; font-weight:bold; font-size:13px;}
        .delete-btn{
            background:linear-gradient(135deg, #e17055, #d63031);
            color:white;
            border:none;
            padding:8px 16px;
            border-radius:8px;
            cursor:pointer;
            font-size:13px;
            font-weight:600;
            transition:all 0.3s ease;
        }
        .delete-btn:hover{
            transform:translateY(-2px);
            box-shadow:0 4px 12px rgba(214,48,49,0.3);
        }
        .success-notification{
            position:fixed;
            top:20px;
            right:20px;
            background:linear-gradient(135deg, #00b894, #00cec9);
            color:white;
            padding:20px 30px;
            border-radius:12px;
            box-shadow:0 8px 32px rgba(0,184,148,0.3);
            display:none;
            align-items:center;
            gap:15px;
            z-index:10000;
            animation:slideIn 0.5s ease;
        }
        @keyframes slideIn{
            from{transform:translateX(400px); opacity:0;}
            to{transform:translateX(0); opacity:1;}
        }
        .success-notification i{
            font-size:28px;
        }
        .success-notification span{
            font-size:16px;
            font-weight:600;
        }
        .scope-note{
            background:#fff3cd;
            border:1px solid #ffc107;
            color:#856404;
            padding:14px 18px;
            border-radius:10px;
            margin-bottom:20px;
            font-size:14px;
        }
        .scope-note.empty{
            background:#f8d7da;
            border-color:#f5c6cb;
            color:#721c24;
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
            <?php if ($isAdmin): ?>
            <li><a href="admin.php"><i class="fa-solid fa-house"></i><span>Dashboard</span></a></li>
            <li><a href="students.php"><i class="fa-solid fa-user-graduate"></i><span>Students</span></a></li>
            <li><a href="teachers.php"><i class="fa-solid fa-chalkboard-user"></i><span>Teachers</span></a></li>
            <li><a href="fee_management.php"><i class="fa-solid fa-dollar-sign"></i><span>Fee Management</span></a></li>
            <?php else: ?>
            <li><a href="teacher-dashboard.php"><i class="fa-solid fa-house"></i><span>Dashboard</span></a></li>
            <?php endif; ?>
            <li><a href="results_management.php" class="active"><i class="fa-solid fa-chart-line"></i><span>Enter Marks</span></a></li>
            <?php if ($isTeacher): ?>
            <li><a href="attendance.php"><i class="fa-solid fa-clipboard-user"></i><span>Attendance</span></a></li>
            <li><a href="classes.php"><i class="fa-solid fa-book-open"></i><span>My Classes</span></a></li>
            <?php else: ?>
            <li><a href="classes.php"><i class="fa-solid fa-book-open"></i><span>Classes</span></a></li>
            <li><a href="subjects.php"><i class="fa-solid fa-book"></i><span>Subjects</span></a></li>
            <li><a href="permissions.php"><i class="fa-solid fa-shield-halved"></i><span>Permissions</span></a></li>
            <li><a href="backup.php"><i class="fa-solid fa-database"></i><span>Backup</span></a></li>
            <li><a href="settings.php"><i class="fa-solid fa-gear"></i><span>Settings</span></a></li>
            <?php endif; ?>
            <li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a></li>
        </ul>
    </div>

    <!-- Success Notification -->
    <div id="successNotification" class="success-notification">
        <i class="fa-solid fa-circle-check"></i>
        <span id="successMessage">Result added successfully!</span>
    </div>

    <div class="main">
        <div class="topbar">
            <h2><?php echo $isTeacher ? 'Enter Student Marks' : 'Results Management'; ?></h2>
            <div class="admin-profile">
                <span><?php echo $isTeacher ? 'Teacher' : 'Admin'; ?></span>
            </div>
        </div>

        <div class="content">
            <div id="scopeNote" class="scope-note" style="display:none;"></div>
            <div class="form-container">
                <h3>Add Student Result</h3>
                <form id="resultForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Subject:</label>
                            <select id="subjectSelect" required>
                                <option value="">Select Subject</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Student:</label>
                            <select id="studentSelect" required>
                                <option value="">Select subject first</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Term:</label>
                            <select id="termSelect" required>
                                <option value="">Select Term</option>
                                <option value="Term 1">Term 1</option>
                                <option value="Term 2">Term 2</option>
                                <option value="Term 3">Term 3</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Marks (0-100):</label>
                            <input type="number" id="marksInput" min="0" max="100" step="0.5" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Comments:</label>
                        <textarea id="commentsInput" placeholder="Optional comments..."></textarea>
                    </div>
                    <button type="submit" class="btn">Add Result</button>
                </form>
            </div>

            <h3><?php echo $isTeacher ? 'My Entered Marks' : 'All Results'; ?></h3>
            <table class="results-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Subject</th>
                        <th>Term</th>
                        <th>Marks</th>
                        <th>Grade</th>
                        <th>Comments</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="resultsTableBody">
                    <!-- Results will be loaded here -->
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const IS_TEACHER = <?php echo $isTeacher ? 'true' : 'false'; ?>;

        function calculateGrade(marks) {
            if (marks >= 90) return 'A';
            if (marks >= 80) return 'B';
            if (marks >= 70) return 'C';
            if (marks >= 60) return 'D';
            return 'F';
        }

        function showSuccessNotification(message) {
            const notification = document.getElementById('successNotification');
            const messageSpan = document.getElementById('successMessage');
            messageSpan.textContent = message;
            notification.style.display = 'flex';
            
            setTimeout(() => {
                notification.style.display = 'none';
            }, 3000);
        }

        function getGradeClass(grade) {
            return 'grade-' + grade.toLowerCase();
        }

        function showScopeNote(message, isEmpty) {
            const note = document.getElementById('scopeNote');
            note.textContent = message;
            note.className = 'scope-note' + (isEmpty ? ' empty' : '');
            note.style.display = 'block';
        }

        function fillStudentSelect(students, placeholder) {
            const select = document.getElementById('studentSelect');
            select.innerHTML = `<option value="">${placeholder || 'Select Student'}</option>`;
            students.forEach(student => {
                const label = student.class_name
                    ? `${student.student_name} (${student.class_name})`
                    : `${student.student_name} (${student.student_id})`;
                select.innerHTML += `<option value="${student.student_id}">${label}</option>`;
            });
        }

        function loadSubjects() {
            const url = IS_TEACHER ? 'get_teacher_marking_options.php' : 'get_subjects.php';
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    const select = document.getElementById('subjectSelect');
                    select.innerHTML = '<option value="">Select Subject</option>';

                    const subjects = IS_TEACHER ? (data.subjects || []) : (data.subjects || []).map(s => s.subject_name);

                    if (IS_TEACHER) {
                        if (!subjects.length) {
                            showScopeNote(
                                'No subjects assigned to you yet. Ask the admin to assign you subjects under Assign Teachers or Subjects.',
                                true
                            );
                            document.getElementById('resultForm').querySelector('button[type=submit]').disabled = true;
                            return;
                        }
                        showScopeNote(
                            'You can only enter marks for students in your classes and subjects assigned to you.',
                            false
                        );
                    }

                    subjects.forEach(name => {
                        select.innerHTML += `<option value="${name}">${name}</option>`;
                    });

                    if (IS_TEACHER) {
                        fillStudentSelect([], 'Select subject first');
                    } else {
                        loadAdminStudents();
                    }
                })
                .catch(error => console.error('Error loading subjects:', error));
        }

        function loadAdminStudents() {
            fetch('fetch_students.php')
                .then(response => response.json())
                .then(students => fillStudentSelect(students))
                .catch(error => console.error('Error loading students:', error));
        }

        function loadStudentsForSubject() {
            const subject = document.getElementById('subjectSelect').value;
            if (!subject) {
                fillStudentSelect([], IS_TEACHER ? 'Select subject first' : 'Select Student');
                return;
            }

            if (!IS_TEACHER) {
                loadAdminStudents();
                return;
            }

            fetch('get_teacher_marking_students.php?subject=' + encodeURIComponent(subject))
                .then(response => response.json())
                .then(data => {
                    const students = data.students || [];
                    if (!students.length) {
                        fillStudentSelect([], 'No students for this subject');
                        return;
                    }
                    fillStudentSelect(students);
                })
                .catch(error => console.error('Error loading students:', error));
        }

        function loadResults() {
            fetch('get_results.php')
                .then(response => response.json())
                .then(data => {
                    const tbody = document.getElementById('resultsTableBody');
                    tbody.innerHTML = '';
                    const rows = data.results || (Array.isArray(data) ? data : []);

                    if (!rows.length) {
                        tbody.innerHTML = '<tr><td colspan="7">No results yet</td></tr>';
                        return;
                    }

                    rows.forEach(result => {
                        const grade = calculateGrade(result.marks);
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${result.student_name}</td>
                            <td>${result.subject}</td>
                            <td>${result.term}</td>
                            <td>${result.marks}</td>
                            <td><span class="${getGradeClass(grade)}">${grade}</span></td>
                            <td>${result.comments || '-'}</td>
                            <td>
                                <button class="delete-btn" onclick="deleteResult(${result.id})">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </button>
                            </td>
                        `;
                        tbody.appendChild(row);
                    });
                })
                .catch(error => console.error('Error loading results:', error));
        }

        document.getElementById('resultForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const resultData = {
                student_id: document.getElementById('studentSelect').value,
                subject: document.getElementById('subjectSelect').value,
                term: document.getElementById('termSelect').value,
                marks: document.getElementById('marksInput').value,
                comments: document.getElementById('commentsInput').value
            };

            fetch('add_result.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(resultData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showSuccessNotification('Result added successfully!');
                    document.getElementById('resultForm').reset();
                    loadResults();
                } else {
                    alert('Error adding result: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error adding result');
            });
        });

        function deleteResult(resultId) {
            if (confirm('Are you sure you want to delete this result?')) {
                fetch('delete_result.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ id: resultId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showSuccessNotification('Result deleted successfully!');
                        loadResults();
                    } else {
                        alert('Error deleting result: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error deleting result');
                });
            }
        }

        document.getElementById('subjectSelect').addEventListener('change', loadStudentsForSubject);

        loadSubjects();
        loadResults();
    </script>
    <script src="assets/theme.js" defer></script>
</body>
</html>
