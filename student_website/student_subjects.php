<?php
session_start();
include 'auth.php';
requireRole('student');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="assets/theme.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Subjects - Student Portal</title>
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
        .subjects-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
            gap:25px;
            margin-top:25px;
        }
        .subject-card{
            background:linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding:30px;
            border-radius:16px;
            box-shadow:0 4px 15px rgba(0,0,0,0.05);
            transition:all 0.3s ease;
        }
        .subject-card:hover{
            transform:translateY(-5px);
            box-shadow:0 8px 25px rgba(0,0,0,0.1);
        }
        .subject-icon{
            width:60px;
            height:60px;
            border-radius:12px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:28px;
            margin-bottom:20px;
            background:linear-gradient(135deg, #667eea, #764ba2);
            color:white;
        }
        .subject-card h3{
            font-size:20px;
            color:#1a1a2e;
            margin-bottom:10px;
            font-weight:bold;
        }
        .subject-card p{
            color:#666;
            font-size:14px;
            line-height:1.6;
            margin-bottom:15px;
        }
        .subject-meta{
            display:flex;
            gap:15px;
            margin-top:15px;
            padding-top:15px;
            border-top:1px solid rgba(0,0,0,0.1);
        }
        .subject-meta span{
            font-size:13px;
            color:#666;
            font-weight:600;
        }
        .subject-meta span i{
            margin-right:5px;
            color:#667eea;
        }
        .no-subjects{
            text-align:center;
            padding:50px;
            color:#666;
            font-size:18px;
        }
        .no-subjects i{
            font-size:60px;
            margin-bottom:20px;
            color:#667eea;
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
                <a href="student_dashboard.php">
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
                <a href="student_subjects.php" class="active">
                    <i class="fa-solid fa-book"></i>
                    <span>Subjects</span>
                </a>
            </li>
            <li>
                <a href="fee_statement.php">
                    <i class="fa-solid fa-dollar-sign"></i>
                    <span>Fee Statement</span>
                </a>
            </li>
            <li>
                <a href="#" data-permission="view_classes">
                    <i class="fa-solid fa-book-open"></i>
                    <span>Classes</span>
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
            <h2>My Subjects</h2>
            <div class="student-profile">
                <span class="profile-avatar" aria-hidden="true"></span>
                <span id="studentName">Student</span>
            </div>
        </div>

        <div class="content">
            <p id="classSubjectsBanner" style="display:none;background:#e8f0fe;padding:14px 18px;border-radius:10px;margin-bottom:20px;color:#333;"></p>
            <div id="subjectsContainer">
                <!-- Subjects will be loaded here -->
            </div>
        </div>
    </div>

    <script>
        function loadSubjects() {
            fetch('get_student_subjects.php')
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        console.error(data.error);
                        return;
                    }

                    const container = document.getElementById('subjectsContainer');
                    const banner = document.getElementById('classSubjectsBanner');

                    if (data.class_name) {
                        banner.style.display = 'block';
                        banner.textContent = 'Subjects for your class: ' + data.class_name +
                            ' (assigned by your school admin).';
                    }

                    if (data.subjects && data.subjects.length > 0) {
                        const grid = document.createElement('div');
                        grid.className = 'subjects-grid';
                        
                        data.subjects.forEach(subject => {
                            const card = document.createElement('div');
                            card.className = 'subject-card';
                            card.innerHTML = `
                                <div class="subject-icon">
                                    <i class="fa-solid fa-book"></i>
                                </div>
                                <h3>${subject.subject_name}</h3>
                                <p>${subject.description || 'No description available'}</p>
                                <div class="subject-meta">
                                    <span><i class="fa-solid fa-clock"></i> ${subject.credits || 'N/A'} Credits</span>
                                    <span><i class="fa-solid fa-user"></i> ${subject.teacher || 'N/A'}</span>
                                </div>
                            `;
                            grid.appendChild(card);
                        });
                        
                        container.appendChild(grid);
                    } else {
                        container.innerHTML = `
                            <div class="no-subjects">
                                <i class="fa-solid fa-book-open"></i>
                                <p>No subjects for your class yet. Your admin must assign subjects to ${data.class_name || 'your class'}.</p>
                            </div>
                        `;
                    }
                })
                .catch(error => console.error('Error loading subjects:', error));
        }

        function loadStudentName() {
            fetch('get_student_info.php')
                .then(response => response.json())
                .then(data => {
                    if (data.student_name) {
                        document.getElementById('studentName').textContent = data.student_name;
                    }
                })
                .catch(error => console.error('Error loading student name:', error));
        }

        // Load data on page load
        loadSubjects();
        loadStudentName();
    </script>
    <script src="assets/theme.js" defer></script>
</body>
</html>
