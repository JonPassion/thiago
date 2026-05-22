<?php
session_start();
include 'auth.php';
requireRole('teacher');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="assets/theme.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>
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
            min-height:100vh;
            padding:20px;
        }
        .container{
            max-width:1200px;
            margin:0 auto;
        }
        .header{
            background:rgba(255,255,255,0.95);
            backdrop-filter:blur(10px);
            padding:25px 35px;
            border-radius:16px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 8px 32px rgba(0,0,0,0.1);
            margin-bottom:30px;
        }
        .header h1{
            font-size:28px;
            background:linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip:text;
            background-clip:text;
            -webkit-text-fill-color:transparent;
            font-weight:bold;
        }
        .teacher-info{
            display:flex;
            align-items:center;
            gap:15px;
        }
        .teacher-info img{
            width:50px;
            height:50px;
            border-radius:50%;
            border:3px solid #667eea;
        }
        .teacher-info div{
            text-align:right;
        }
        .teacher-info strong{
            font-size:16px;
            color:#1a1a2e;
        }
        .teacher-info small{
            font-size:13px;
            color:#666;
        }
        .welcome-banner{
            background:rgba(255,255,255,0.95);
            backdrop-filter:blur(10px);
            padding:30px;
            border-radius:16px;
            box-shadow:0 8px 32px rgba(0,0,0,0.1);
            margin-bottom:30px;
        }
        .welcome-banner h2{
            font-size:24px;
            color:#1a1a2e;
            margin-bottom:10px;
        }
        .welcome-banner p{
            color:#666;
            font-size:15px;
        }
        .section-title{
            color:white;
            font-size:22px;
            margin-bottom:20px;
            font-weight:bold;
        }
        .responsibilities-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(350px,1fr));
            gap:25px;
            margin-bottom:30px;
        }
        .responsibility-card{
            background:rgba(255,255,255,0.95);
            backdrop-filter:blur(10px);
            padding:30px;
            border-radius:16px;
            box-shadow:0 8px 32px rgba(0,0,0,0.1);
            transition:all 0.3s ease;
        }
        .responsibility-card:hover{
            transform:translateY(-5px);
            box-shadow:0 12px 40px rgba(0,0,0,0.15);
        }
        .card-header{
            display:flex;
            align-items:center;
            gap:15px;
            margin-bottom:20px;
        }
        .card-icon{
            width:60px;
            height:60px;
            border-radius:12px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:24px;
            color:white;
        }
        .card-icon.marks{
            background:linear-gradient(135deg, #00b894, #00cec9);
        }
        .card-icon.attendance{
            background:linear-gradient(135deg, #0984e3, #74b9ff);
        }
        .card-icon.classes{
            background:linear-gradient(135deg, #fdcb6e, #f39c12);
        }
        .card-icon.results{
            background:linear-gradient(135deg, #e17055, #d63031);
        }
        .card-icon.subjects{
            background:linear-gradient(135deg, #6c5ce7, #a29bfe);
        }
        .card-icon.students{
            background:linear-gradient(135deg, #00cec9, #81ecec);
        }
        .card-header h3{
            font-size:20px;
            color:#1a1a2e;
            font-weight:bold;
        }
        .card-content{
            margin-bottom:20px;
        }
        .card-content p{
            color:#666;
            font-size:14px;
            line-height:1.6;
            margin-bottom:15px;
        }
        .stat-row{
            display:flex;
            justify-content:space-between;
            padding:12px 15px;
            background:#f8f9fa;
            border-radius:8px;
            margin-bottom:10px;
        }
        .stat-row span:first-child{
            color:#666;
            font-size:14px;
        }
        .stat-row span:last-child{
            color:#1a1a2e;
            font-weight:bold;
            font-size:16px;
        }
        .action-btn{
            background:linear-gradient(135deg, #667eea, #764ba2);
            color:white;
            border:none;
            padding:12px 25px;
            border-radius:10px;
            font-size:14px;
            font-weight:600;
            cursor:pointer;
            transition:all 0.3s ease;
            width:100%;
            text-decoration:none;
            display:inline-block;
            text-align:center;
        }
        .action-btn:hover{
            transform:translateY(-2px);
            box-shadow:0 4px 15px rgba(102,126,234,0.4);
        }
        .quick-actions{
            display:flex;
            gap:15px;
            flex-wrap:wrap;
        }
        .quick-action-btn{
            background:rgba(255,255,255,0.95);
            color:#1a1a2e;
            border:2px solid #667eea;
            padding:10px 20px;
            border-radius:10px;
            font-size:14px;
            font-weight:600;
            cursor:pointer;
            transition:all 0.3s ease;
            text-decoration:none;
            display:inline-flex;
            align-items:center;
            gap:8px;
        }
        .quick-action-btn:hover{
            background:#667eea;
            color:white;
        }
        .logout-btn{
            background:linear-gradient(135deg, #e17055, #d63031);
            color:white;
            border:none;
            padding:10px 20px;
            border-radius:10px;
            font-size:14px;
            font-weight:600;
            cursor:pointer;
            transition:all 0.3s ease;
            text-decoration:none;
        }
        .logout-btn:hover{
            transform:translateY(-2px);
            box-shadow:0 4px 15px rgba(225,112,85,0.4);
        }
        @media(max-width:768px){
            .responsibilities-grid{
                grid-template-columns:1fr;
            }
            .header{
                flex-direction:column;
                gap:15px;
                text-align:center;
            }
            .teacher-info{
                flex-direction:column;
                text-align:center;
            }
            .teacher-info div{
                text-align:center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fa-solid fa-chalkboard-user"></i> Teacher Dashboard</h1>
            <div class="teacher-info">
                <span class="profile-avatar" aria-hidden="true"></span>
                <div>
                    <strong id="teacherName">Teacher Name</strong>
                    <br>
                    <small>Faculty Member</small>
                </div>
                <a href="logout.php" class="logout-btn">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </div>

        <div class="welcome-banner">
            <h2 id="welcomeMessage">Welcome Back!</h2>
            <p>Manage your classes, add student marks, track attendance, and oversee your teaching responsibilities from one central hub.</p>
        </div>

        <h2 class="section-title"><i class="fa-solid fa-tasks"></i> My Responsibilities</h2>
        
        <div class="responsibilities-grid">
            <!-- Add Marks -->
            <div class="responsibility-card">
                <div class="card-header">
                    <div class="card-icon marks">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </div>
                    <h3>Add Student Marks</h3>
                </div>
                <div class="card-content">
                    <p>Record and update student grades for exams, tests, and assignments. Ensure accurate and timely entry of marks.</p>
                    <div class="stat-row">
                        <span>Pending Entries</span>
                        <span id="pendingMarks">0</span>
                    </div>
                    <div class="stat-row">
                        <span>Total Recorded</span>
                        <span id="totalRecorded">0</span>
                    </div>
                </div>
                <button class="action-btn" onclick="openMarksEntry()">
                    <i class="fa-solid fa-plus"></i> Enter Marks Now
                </button>
            </div>

            <!-- Attendance -->
            <div class="responsibility-card">
                <div class="card-header">
                    <div class="card-icon attendance">
                        <i class="fa-solid fa-clipboard-user"></i>
                    </div>
                    <h3>Attendance Tracking</h3>
                </div>
                <div class="card-content">
                    <p>Mark daily attendance for your assigned classes. Monitor student attendance patterns and report absences.</p>
                    <div class="stat-row">
                        <span>Today's Attendance</span>
                        <span id="todayAttendance">0%</span>
                    </div>
                    <div class="stat-row">
                        <span>Students Present</span>
                        <span id="studentsPresent">0/0</span>
                    </div>
                </div>
                <button class="action-btn" onclick="openAttendance()">
                    <i class="fa-solid fa-check"></i> Mark Attendance
                </button>
            </div>

            <!-- My Classes -->
            <div class="responsibility-card">
                <div class="card-header">
                    <div class="card-icon classes">
                        <i class="fa-solid fa-chalkboard"></i>
                    </div>
                    <h3>My Classes</h3>
                </div>
                <div class="card-content">
                    <p>View and manage your assigned classes. Access class schedules, student lists, and class-specific information.</p>
                    <div class="stat-row">
                        <span>Assigned Classes</span>
                        <span id="assignedClasses">0</span>
                    </div>
                    <div class="stat-row">
                        <span>Total Students</span>
                        <span id="classStudents">0</span>
                    </div>
                </div>
                <button class="action-btn" onclick="openClasses()">
                    <i class="fa-solid fa-eye"></i> View Classes
                </button>
            </div>

            <!-- Results Management -->
            <div class="responsibility-card">
                <div class="card-header">
                    <div class="card-icon results">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <h3>Results Management</h3>
                </div>
                <div class="card-content">
                    <p>Review and manage student results. Generate reports, analyze performance trends, and export result data.</p>
                    <div class="stat-row">
                        <span>Results Uploaded</span>
                        <span id="resultsUploaded">0</span>
                    </div>
                    <div class="stat-row">
                        <span>Pending Review</span>
                        <span id="pendingReview">0</span>
                    </div>
                </div>
                <button class="action-btn" onclick="openResults()">
                    <i class="fa-solid fa-folder-open"></i> Manage Results
                </button>
            </div>

            <!-- Subject Management -->
            <div class="responsibility-card">
                <div class="card-header">
                    <div class="card-icon subjects">
                        <i class="fa-solid fa-book"></i>
                    </div>
                    <h3>My Subjects</h3>
                </div>
                <div class="card-content">
                    <p>Manage the subjects you teach. Access syllabus, lesson plans, and subject-related resources.</p>
                    <div class="stat-row">
                        <span>Subjects Teaching</span>
                        <span id="subjectsTeaching">0</span>
                    </div>
                    <div class="stat-row">
                        <span>Active Classes</span>
                        <span id="activeClasses">0</span>
                    </div>
                </div>
                <button class="action-btn" onclick="openSubjects()">
                    <i class="fa-solid fa-book-open"></i> View Subjects
                </button>
            </div>

            <!-- Student List -->
            <div class="responsibility-card">
                <div class="card-header">
                    <div class="card-icon students">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <h3>Student List</h3>
                </div>
                <div class="card-content">
                    <p>Access complete student information for your classes. View profiles, contact details, and academic records.</p>
                    <div class="stat-row">
                        <span>Total Students</span>
                        <span id="totalStudents">0</span>
                    </div>
                    <div class="stat-row">
                        <span>New This Term</span>
                        <span id="newStudents">0</span>
                    </div>
                </div>
                <button class="action-btn" onclick="openStudents()">
                    <i class="fa-solid fa-list"></i> View Students
                </button>
            </div>
        </div>

        <h2 class="section-title"><i class="fa-solid fa-bolt"></i> Quick Actions</h2>
        <div class="welcome-banner">
            <div class="quick-actions">
                <a href="#" class="quick-action-btn">
                    <i class="fa-solid fa-pen"></i> Quick Mark Entry
                </a>
                <a href="attendance.php" class="quick-action-btn">
                    <i class="fa-solid fa-calendar-check"></i> Today's Attendance
                </a>
                <a href="#" class="quick-action-btn">
                    <i class="fa-solid fa-file-export"></i> Export Results
                </a>
                <a href="#" class="quick-action-btn">
                    <i class="fa-solid fa-bell"></i> Send Notification
                </a>
                <a href="#" class="quick-action-btn">
                    <i class="fa-solid fa-chart-pie"></i> Class Performance
                </a>
            </div>
        </div>
    </div>

    <script>
        // Load teacher information
        function loadTeacherInfo() {
            fetch('get_teacher_info.php')
                .then(response => response.json())
                .then(data => {
                    if (data.teacher_name) {
                        document.getElementById('teacherName').textContent = data.teacher_name;
                        document.getElementById('welcomeMessage').textContent = 'Welcome back, ' + data.teacher_name + '!';
                    }
                })
                .catch(error => console.error('Error loading teacher info:', error));
        }

        // Load dashboard statistics
        function loadDashboardStats() {
            fetch('get_teacher_dashboard_stats.php')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('todayAttendance').textContent =
                        (data.today_attendance_pct ?? 0) + '%';
                    document.getElementById('studentsPresent').textContent =
                        (data.students_present ?? 0) + '/' + (data.students_marked || data.class_students || 0);
                    document.getElementById('assignedClasses').textContent = data.assigned_classes ?? 0;
                    document.getElementById('classStudents').textContent = data.class_students ?? 0;
                    document.getElementById('activeClasses').textContent = data.assigned_classes ?? 0;
                    document.getElementById('subjectsTeaching').textContent = data.subjects_teaching ?? 0;
                    document.getElementById('totalStudents').textContent = data.class_students ?? 0;
                    document.getElementById('totalRecorded').textContent = data.total_results ?? 0;
                })
                .catch(error => console.error('Error loading stats:', error));
        }

        // Action functions
        function openMarksEntry() {
            window.location.href = 'results_management.php';
        }

        function openAttendance() {
            window.location.href = 'attendance.php';
        }

        function openClasses() {
            window.location.href = 'classes.php';
        }

        function openResults() {
            window.location.href = 'results_management.php';
        }

        function openSubjects() {
            window.location.href = 'subjects.php';
        }

        function openStudents() {
            window.location.href = 'students.php';
        }

        // Load data on page load
        loadTeacherInfo();
        loadDashboardStats();
    </script>
    <script src="assets/theme.js" defer></script>
</body>
</html>