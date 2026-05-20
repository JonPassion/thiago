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
    <title>Subjects Management</title>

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

        /* Subject Form */

        .subject-box{
            background:white;
            padding:30px;
            border-radius:15px;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
            margin-bottom:30px;
        }

        .subject-box h2{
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

        .red{
            background:#ff5c5c;
        }

        .orange{
            background:#ff9800;
        }

        /* Table */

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

        .edit{
            background:#17b857;
        }

        .delete{
            background:#ff5c5c;
        }

        .view{
            background:#1d5cff;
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
                <a href="subjects.php" class="active">
                    <i class="fa-solid fa-book"></i>
                    <span>Subjects</span>
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fa-solid fa-chart-column"></i>
                    <span>Reports</span>
                </a>
            </li>

            <li>
                <a href="#">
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

            <h2>Subjects Management</h2>

            <div class="admin-profile">

                <img src="https://i.pravatar.cc/100" alt="">

                <span>Admin</span>

            </div>

        </div>

        <!-- Subject Form -->

        <div class="subject-box">

            <h2>Add New Subject</h2>

            <div class="form-grid">

                <div class="form-group">

                    <label>Subject Name</label>

                    <input type="text" placeholder="Enter subject name">

                </div>

                <div class="form-group">

                    <label>Subject Teacher</label>

                    <select>
                        <option>Select Teacher</option>
                        <option>Mr Banda</option>
                        <option>Mrs Moyo</option>
                        <option>Mr Dube</option>
                    </select>

                </div>

                <div class="form-group">

                    <label>Department</label>

                    <select>
                        <option>Select Department</option>
                        <option>Sciences</option>
                        <option>Commercials</option>
                        <option>Arts</option>
                        <option>Technical</option>
                    </select>

                </div>

                <div class="form-group">

                    <label>Class</label>

                    <select>
                        <option>Select Class</option>
                        <option>Form 1A</option>
                        <option>Form 2B</option>
                        <option>Form 3A</option>
                    </select>

                </div>

            </div>

            <!-- Buttons -->

            <div class="buttons">

                <button class="btn blue">
                    <i class="fa-solid fa-plus"></i>
                    Add Subject
                </button>

                <button class="btn green">
                    <i class="fa-solid fa-pen"></i>
                    Edit Subject
                </button>

                <button class="btn red">
                    <i class="fa-solid fa-trash"></i>
                    Delete Subject
                </button>

                <button class="btn orange">
                    <i class="fa-solid fa-users"></i>
                    Assign Teacher
                </button>

            </div>

        </div>

        <!-- Subjects Table -->

        <div class="table-box">

            <h2>Available Subjects</h2>

            <table>

                <tr>
                    <th>ID</th>
                    <th>Subject</th>
                    <th>Teacher</th>
                    <th>Department</th>
                    <th>Class</th>
                    <th>Actions</th>
                </tr>

                <tr>
                    <td>SUB-001</td>
                    <td>Mathematics</td>
                    <td>Mr Banda</td>
                    <td>Sciences</td>
                    <td>Form 1A</td>
                    <td>
                        <button class="action-btn edit">Edit</button>
                        <button class="action-btn delete">Delete</button>
                        <button class="action-btn view">View</button>
                    </td>
                </tr>

                <tr>
                    <td>SUB-002</td>
                    <td>English</td>
                    <td>Mrs Moyo</td>
                    <td>Arts</td>
                    <td>Form 2B</td>
                    <td>
                        <button class="action-btn edit">Edit</button>
                        <button class="action-btn delete">Delete</button>
                        <button class="action-btn view">View</button>
                    </td>
                </tr>

                <tr>
                    <td>SUB-003</td>
                    <td>Accounts</td>
                    <td>Mr Dube</td>
                    <td>Commercials</td>
                    <td>Form 3A</td>
                    <td>
                        <button class="action-btn edit">Edit</button>
                        <button class="action-btn delete">Delete</button>
                        <button class="action-btn view">View</button>
                    </td>
                </tr>

            </table>

        </div>

    </div>

</body>
</html>