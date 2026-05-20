<?php
session_start();
include 'auth.php';
requireRole('student');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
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
        .welcome-section{
            background:rgba(255,255,255,0.95);
            backdrop-filter:blur(10px);
            padding:35px;
            border-radius:20px;
            box-shadow:0 8px 32px rgba(0,0,0,0.1);
            margin-bottom:30px;
        }
        .welcome-section h3{
            font-size:24px;
            color:#1a1a2e;
            margin-bottom:10px;
        }
        .welcome-section p{
            color:#666;
            font-size:16px;
        }
        .dashboard-cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
            gap:25px;
            margin-bottom:30px;
        }
        .dashboard-card{
            background:rgba(255,255,255,0.95);
            backdrop-filter:blur(10px);
            padding:35px;
            border-radius:20px;
            box-shadow:0 8px 32px rgba(0,0,0,0.1);
            text-decoration:none;
            color:inherit;
            transition:all 0.3s ease;
            cursor:pointer;
        }
        .dashboard-card:hover{
            transform:translateY(-8px);
            box-shadow:0 12px 40px rgba(0,0,0,0.15);
        }
        .card-icon{
            width:70px;
            height:70px;
            border-radius:16px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:32px;
            margin-bottom:20px;
        }
        .card-icon.results{
            background:linear-gradient(135deg, #00b894, #00cec9);
            color:white;
        }
        .card-icon.subjects{
            background:linear-gradient(135deg, #0984e3, #74b9ff);
            color:white;
        }
        .card-icon.details{
            background:linear-gradient(135deg, #fdcb6e, #f39c12);
            color:white;
        }
        .card-icon.classes{
            background:linear-gradient(135deg, #e17055, #d63031);
            color:white;
        }
        .card-icon.fees{
            background:linear-gradient(135deg, #6c5ce7, #a29bfe);
            color:white;
        }
        .card-icon.reports{
            background:linear-gradient(135deg, #00cec9, #81ecec);
            color:white;
        }
        .dashboard-card h4{
            font-size:20px;
            color:#1a1a2e;
            margin-bottom:10px;
            font-weight:bold;
        }
        .dashboard-card p{
            color:#666;
            font-size:14px;
            line-height:1.6;
        }
        .profile-section{
            background:rgba(255,255,255,0.95);
            backdrop-filter:blur(10px);
            padding:35px;
            border-radius:20px;
            box-shadow:0 8px 32px rgba(0,0,0,0.1);
        }
        .profile-section h3{
            font-size:22px;
            color:#1a1a2e;
            margin-bottom:25px;
            font-weight:bold;
        }
        .profile-info{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
            gap:20px;
        }
        .info-item{
            background:linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding:20px;
            border-radius:12px;
        }
        .info-item label{
            display:block;
            font-size:13px;
            color:#666;
            margin-bottom:5px;
            font-weight:600;
            text-transform:uppercase;
            letter-spacing:0.5px;
        }
        .info-item span{
            font-size:18px;
            color:#1a1a2e;
            font-weight:bold;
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
            <li>
                <a href="student_dashboard.php" class="active">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="student_results.php">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>My Results</span>
                </a>
            </li>
            <li>
                <a href="#" data-permission="view_classes">
                    <i class="fa-solid fa-book-open"></i>
                    <span>Classes</span>
                </a>
            </li>
            <li>
                <a href="#" data-permission="view_subjects">
                    <i class="fa-solid fa-book"></i>
                    <span>Subjects</span>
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

    <div class="main">
        <div class="topbar">
            <h2>Student Dashboard</h2>
            <div class="student-profile">
                <span id="studentName">Student</span>
            </div>
        </div>

        <div class="welcome-section">
            <h3 id="welcomeMessage">Welcome back!</h3>
            <p>Access your academic information, results, and manage your student profile.</p>
        </div>

        <div class="dashboard-cards">
            <a href="student_results.php" class="dashboard-card">
                <div class="card-icon results">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
                <h4>My Results</h4>
                <p>View your academic results, grades, and performance summary. Download your results as PDF.</p>
            </a>

            <a href="student_subjects.php" class="dashboard-card">
                <div class="card-icon subjects">
                    <i class="fa-solid fa-book"></i>
                </div>
                <h4>Subjects</h4>
                <p>View your enrolled subjects, syllabus, and subject-related information.</p>
            </a>

            <a href="#" class="dashboard-card" data-permission="view_classes">
                <div class="card-icon classes">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <h4>Classes</h4>
                <p>View your class schedule, classmates, and class-related announcements.</p>
            </a>

            <a href="fee_statement.php" class="dashboard-card">
                <div class="card-icon fees">
                    <i class="fa-solid fa-dollar-sign"></i>
                </div>
                <h4>Fee Statement</h4>
                <p>View your fee statement, payment history, and download as PDF.</p>
            </a>

            <a href="#" class="dashboard-card">
                <div class="card-icon reports">
                    <i class="fa-solid fa-chart-column"></i>
                </div>
                <h4>Reports</h4>
                <p>Access academic reports, attendance records, and performance analytics.</p>
            </a>

            <a href="#" class="dashboard-card" onclick="showProfile()">
                <div class="card-icon details">
                    <i class="fa-solid fa-user"></i>
                </div>
                <h4>My Details</h4>
                <p>View and update your personal information, contact details, and profile.</p>
            </a>
        </div>

        <div class="profile-section" id="profileSection" style="display:none;">
            <h3><i class="fa-solid fa-user"></i> My Profile Details</h3>
            <div class="profile-info">
                <div class="info-item">
                    <label>Student ID</label>
                    <span id="profileStudentId">-</span>
                </div>
                <div class="info-item">
                    <label>Full Name</label>
                    <span id="profileName">-</span>
                </div>
                <div class="info-item">
                    <label>Gender</label>
                    <span id="profileGender">-</span>
                </div>
                <div class="info-item">
                    <label>Parent Contact</label>
                    <span id="profileContact">-</span>
                </div>
                <div class="info-item">
                    <label>Fee Status</label>
                    <span id="profileFeeStatus">-</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Load student name and info
        function loadStudentInfo() {
            fetch('get_student_info.php')
                .then(response => response.json())
                .then(data => {
                    if (data.student_name) {
                        document.getElementById('studentName').textContent = data.student_name;
                        document.getElementById('welcomeMessage').textContent = 'Welcome back, ' + data.student_name + '!';
                    }
                })
                .catch(error => console.error('Error loading student info:', error));
        }

        // Load student profile details
        function loadStudentProfile() {
            fetch('get_student_profile.php')
                .then(response => response.json())
                .then(data => {
                    if (data.student) {
                        document.getElementById('profileStudentId').textContent = data.student.student_id;
                        document.getElementById('profileName').textContent = data.student.student_name;
                        document.getElementById('profileGender').textContent = data.student.gender;
                        document.getElementById('profileClass').textContent = data.student.class;
                        document.getElementById('profileContact').textContent = data.student.parent_contact;
                        document.getElementById('profileFeeStatus').textContent = data.student.fee_status;
                    }
                })
                .catch(error => console.error('Error loading student profile:', error));
        }

        // Show/hide profile section
        function showProfile() {
            const profileSection = document.getElementById('profileSection');
            if (profileSection.style.display === 'none') {
                profileSection.style.display = 'block';
                loadStudentProfile();
            } else {
                profileSection.style.display = 'none';
            }
        }

        // Load permissions and hide/show menu items
        function loadPermissions() {
            fetch('get_user_permissions.php')
                .then(response => response.json())
                .then(permissions => {
                    const menuItems = document.querySelectorAll('.sidebar ul li a[data-permission], .dashboard-card[data-permission]');
                    menuItems.forEach(item => {
                        const permission = item.getAttribute('data-permission');
                        if (permissions[permission] === false) {
                            item.style.display = 'none';
                        }
                    });
                })
                .catch(error => console.error('Error loading permissions:', error));
        }

        // Check fee status
        function checkFeeStatus() {
            fetch('get_student_fee_status.php')
                .then(response => response.json())
                .then(feeData => {
                    if (feeData.has_arrears) {
                        const subjectsLink = document.querySelector('a[data-permission="view_subjects"]');
                        const classesLink = document.querySelector('a[data-permission="view_classes"]');
                        
                        if (subjectsLink) subjectsLink.style.display = 'none';
                        if (classesLink) classesLink.style.display = 'none';
                    }
                })
                .catch(error => console.error('Error checking fee status:', error));
        }

        // Load data on page load
        loadStudentInfo();
        loadPermissions();
        checkFeeStatus();
    </script>
</body>
</html>
