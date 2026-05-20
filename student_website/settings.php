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
    <title>Admin Settings</title>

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

        /* Settings Sections */

        .settings-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
            gap:25px;
        }

        .settings-box{
            background:white;
            padding:30px;
            border-radius:15px;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
        }

        .settings-box h3{
            color:#081b4b;
            margin-bottom:25px;
            display:flex;
            align-items:center;
            gap:10px;
        }

        .form-group{
            display:flex;
            flex-direction:column;
            margin-bottom:20px;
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

        .btn{
            border:none;
            background:#1d5cff;
            color:white;
            padding:14px 24px;
            border-radius:10px;
            font-size:16px;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
        }

        .btn:hover{
            background:#163fa8;
        }

        .danger-btn{
            background:#ff5c5c;
        }

        .danger-btn:hover{
            background:#d94444;
        }

        /* Switch */

        .switch-box{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
            padding:15px 0;
            border-bottom:1px solid #eee;
        }

        .switch{
            position:relative;
            width:55px;
            height:28px;
        }

        .switch input{
            display:none;
        }

        .slider{
            position:absolute;
            cursor:pointer;
            top:0;
            left:0;
            right:0;
            bottom:0;
            background:#ccc;
            border-radius:34px;
            transition:0.4s;
        }

        .slider:before{
            position:absolute;
            content:"";
            height:22px;
            width:22px;
            left:3px;
            bottom:3px;
            background:white;
            border-radius:50%;
            transition:0.4s;
        }

        input:checked + .slider{
            background:#1d5cff;
        }

        input:checked + .slider:before{
            transform:translateX(27px);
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
                <a href="reports.php">
                    <i class="fa-solid fa-chart-column"></i>
                    <span>Reports</span>
                </a>
            </li>

            <li>
                <a href="settings.php" class="active">
                    <i class="fa-solid fa-gear"></i>
                    <span>Settings</span>
                </a>
            </li>

            <li>
                <a href="login.php">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>
                </a>
            </li>

        </ul>

    </div>

    <!-- Main -->

    <div class="main">

        <!-- Topbar -->

        <div class="topbar">

            <h2>Admin Settings</h2>

            <div class="admin-profile">

                <img src="https://i.pravatar.cc/100" alt="">

                <span>Admin</span>

            </div>

        </div>

        <!-- Settings Grid -->

        <div class="settings-grid">

            <!-- School Settings -->

            <div class="settings-box">

                <h3>
                    <i class="fa-solid fa-school"></i>
                    School Information
                </h3>

                <div class="form-group">

                    <label>School Name</label>

                    <input type="text" value="Student Portal Academy">

                </div>

                <div class="form-group">

                    <label>School Email</label>

                    <input type="email" value="admin@school.com">

                </div>

                <div class="form-group">

                    <label>Phone Number</label>

                    <input type="text" value="+263 71 161 0500">

                </div>

                <button class="btn">
                    Save Changes
                </button>

            </div>

            <!-- Account Settings -->

            <div class="settings-box">

                <h3>
                    <i class="fa-solid fa-user"></i>
                    Account Settings
                </h3>

                <div class="form-group">

                    <label>Admin Username</label>

                    <input type="text" value="admin">

                </div>

                <div class="form-group">

                    <label>Change Password</label>

                    <input type="password" placeholder="Enter new password">

                </div>

                <div class="form-group">

                    <label>Confirm Password</label>

                    <input type="password" placeholder="Confirm password">

                </div>

                <button class="btn">
                    Update Account
                </button>

            </div>

            <!-- System Settings -->

            <div class="settings-box">

                <h3>
                    <i class="fa-solid fa-sliders"></i>
                    System Settings
                </h3>

                <div class="switch-box">

                    <span>Email Notifications</span>

                    <label class="switch">
                        <input type="checkbox" checked>
                        <span class="slider"></span>
                    </label>

                </div>

                <div class="switch-box">

                    <span>Allow Student Registration</span>

                    <label class="switch">
                        <input type="checkbox" checked>
                        <span class="slider"></span>
                    </label>

                </div>

                <div class="switch-box">

                    <span>Dark Mode</span>

                    <label class="switch">
                        <input type="checkbox">
                        <span class="slider"></span>
                    </label>

                </div>

                <button class="btn">
                    Save Preferences
                </button>

            </div>

            <!-- Danger Zone -->

            <div class="settings-box">

                <h3>
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    Danger Zone
                </h3>

                <div class="form-group">

                    <label>Reset System Data</label>

                    <input type="text" placeholder="Type RESET to confirm">

                </div>

                <button class="btn danger-btn">
                    Reset System
                </button>

            </div>

        </div>

    </div>

</body>
</html>