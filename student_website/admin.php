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
    <title>Student Portal Admin Dashboard</title>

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

        .admin-profile img{
            width:40px;
            height:40px;
            border-radius:50%;
        }

        /* Cards */

        .cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
            margin-bottom:30px;
        }

        .card{
            background:white;
            padding:25px;
            border-radius:15px;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-5px);
        }

        .card .icon{
            width:70px;
            height:70px;
            border-radius:50%;
            display:flex;
            justify-content:center;
            align-items:center;
            font-size:30px;
            margin-bottom:15px;
            color:white;
        }

        .blue{
            background:#1d5cff;
        }

        .green{
            background:#17b857;
        }

        .purple{
            background:#8a3ffc;
        }

        .orange{
            background:#ff9800;
        }

        .card h3{
            margin-bottom:10px;
            color:#333;
        }

        .card p{
            font-size:28px;
            font-weight:bold;
            color:#081b4b;
        }

        /* Dashboard Sections */

        .dashboard{
            display:grid;
            grid-template-columns:2fr 1fr;
            gap:20px;
        }

        .chart-box,
        .recent-box{
            background:white;
            padding:20px;
            border-radius:15px;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
        }

        .chart-box h3,
        .recent-box h3{
            margin-bottom:20px;
            color:#081b4b;
        }

        /* Fake Chart */

        .chart{
            width:100%;
            height:300px;
            position:relative;
            background:#f1f5ff;
            border-radius:10px;
            overflow:hidden;
        }

        .line{
            position:absolute;
            width:100%;
            height:100%;
        }

        .line svg{
            width:100%;
            height:100%;
        }

        /* Recent Students */

        .student{
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:15px 0;
            border-bottom:1px solid #ddd;
        }

        .student:last-child{
            border:none;
        }

        .student-info{
            display:flex;
            align-items:center;
            gap:12px;
        }

        .student-info img{
            width:45px;
            height:45px;
            border-radius:50%;
        }

        .status{
            background:#d4f8df;
            color:#17b857;
            padding:5px 12px;
            border-radius:20px;
            font-size:14px;
        }

        /* Quick Actions */

        .quick-actions{
            margin-top:30px;
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
        }

        .action-box{
            background:white;
            padding:25px;
            border-radius:15px;
            text-align:center;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
            transition:0.3s;
        }

        .action-box:hover{
            transform:translateY(-5px);
        }

        .action-box i{
            font-size:40px;
            margin-bottom:15px;
        }

        .action-box h3{
            color:#081b4b;
        }

        /* Responsive */

        @media(max-width:900px){

            .dashboard{
                grid-template-columns:1fr;
            }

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
                <a href="#" class="active">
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
                <a href="fee_management.php">
                    <i class="fa-solid fa-dollar-sign"></i>
                    <span>Fee Management</span>
                </a>
            </li>

            <li>
                <a href="results_management.php">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Results</span>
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
                <a href="permissions.php">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Permissions</span>
                </a>
            </li>

            <li>
                <a href="reports.php">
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

            <h2>Welcome, Admin</h2>

            <div class="admin-profile">

                <img src="https://i.pravatar.cc/100" alt="">

                <span>Admin</span>

            </div>

        </div>

        <!-- Cards -->

        <div class="card">

    <div class="icon blue">
        <i class="fa-solid fa-user-graduate"></i>
    </div>

    <h3>Students</h3>

    <p id="totalStudents">0</p>

</div>
            <div class="card">

    <div class="icon green">
        <i class="fa-solid fa-chalkboard-user"></i>
    </div>

    <h3>Teachers</h3>

    <p id="totalTeachers">0</p>

</div>

            <div class="card">

    <div class="icon purple">
        <i class="fa-solid fa-book-open"></i>
    </div>

    <h3>Classes</h3>

    <p id="totalClasses">0</p>

</div>
            <div class="card">

    <div class="icon orange">
        <i class="fa-solid fa-book"></i>
    </div>

    <h3>Subjects</h3>

    <p id="totalSubjects">0</p>

</div>

        <!-- Dashboard -->

        <div class="dashboard">

            <!-- Chart -->

            <div class="chart-box">

                <h3>Students Overview</h3>

                <div class="chart">

                    <div class="line">

                        <svg viewBox="0 0 500 300">

                            <polyline
                                fill="none"
                                stroke="#1d5cff"
                                stroke-width="5"
                                points="20,220 100,180 180,160 260,170 340,120 420,100"
                            />

                        </svg>

                    </div>

                </div>

            </div>

            <!-- Recent Students -->

            <div class="recent-box">

                <h3>Recent Students</h3>

                <div class="student">

                    <div class="student-info">

                        <img src="https://i.pravatar.cc/50?img=1">

                        <div>
                            <strong>John Banda</strong><br>
                            Form 4A
                        </div>

                    </div>

                    <span class="status">Active</span>

                </div>

                <div class="student">

                    <div class="student-info">

                        <img src="https://i.pravatar.cc/50?img=2">

                        <div>
                            <strong>Sarah Moyo</strong><br>
                            Form 3B
                        </div>

                    </div>

                    <span class="status">Active</span>

                </div>

                <div class="student">

                    <div class="student-info">

                        <img src="https://i.pravatar.cc/50?img=3">

                        <div>
                            <strong>Mike Dube</strong><br>
                            Form 2A
                        </div>

                    </div>

                    <span class="status">Active</span>

                </div>

                <div class="student">

                    <div class="student-info">

                        <img src="https://i.pravatar.cc/50?img=4">

                        <div>
                            <strong>Linda Ncube</strong><br>
                            Form 1C
                        </div>

                    </div>

                    <span class="status">Active</span>

                </div>

            </div>

        </div>

        <!-- Quick Actions -->

        <div class="quick-actions">

            <div class="action-box">

                <i class="fa-solid fa-user-plus" style="color:#1d5cff;"></i>

                <h3>Add Student</h3>

            </div>

            <div class="action-box">

                <i class="fa-solid fa-user-tie" style="color:#17b857;"></i>

                <h3>Add Teacher</h3>

            </div>

            <div class="action-box">

                <i class="fa-solid fa-school" style="color:#8a3ffc;"></i>

                <h3>Add Class</h3>

            </div>

            <div class="action-box">

                <i class="fa-solid fa-book-medical" style="color:#ff9800;"></i>

                <h3>Add Subject</h3>

            </div>

        </div>

    </div>
<script>

/* LOAD DASHBOARD COUNTS */

function loadDashboardCounts(){

    fetch("dashboard_counts.php")

    .then(response => response.json())

    .then(data => {

        document.getElementById("totalStudents").innerText = data.students;
        document.getElementById("totalTeachers").innerText = data.teachers;
        document.getElementById("totalClasses").innerText = data.classes;
        document.getElementById("totalSubjects").innerText = data.subjects;

    })

    .catch(error => {

        console.log(error);

    });

}

/* LOAD PAGE */

loadDashboardCounts();

</script>
</body>
</html>