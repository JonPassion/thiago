<?php
session_start();
include 'auth.php';
requireRole(['admin', 'teacher']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Classes Management</title>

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

/* SIDEBAR */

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

/* MAIN */

.main{
    margin-left:250px;
    width:calc(100% - 250px);
    padding:25px;
}

/* TOPBAR */

.topbar{
    background:white;
    padding:20px 25px;
    border-radius:15px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
    margin-bottom:25px;
}

.topbar h2{
    color:#081b4b;
}

/* CARDS */

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:30px;
}

.card{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card i{
    font-size:35px;
    margin-bottom:15px;
    color:#1d5cff;
}

.card h3{
    margin-bottom:10px;
    color:#444;
}

.card p{
    font-size:28px;
    font-weight:bold;
    color:#081b4b;
}

/* FORM */

.form-container{
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
    margin-bottom:30px;
}

.form-container h2{
    color:#081b4b;
    margin-bottom:25px;
}

.form-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
    color:#081b4b;
}

.form-group input,
.form-group select{
    width:100%;
    padding:14px;
    border:1px solid #ccc;
    border-radius:10px;
    font-size:16px;
}

.form-group input:focus,
.form-group select:focus{
    border-color:#1d5cff;
    outline:none;
}

.btn{
    margin-top:25px;
    background:#1d5cff;
    color:white;
    border:none;
    padding:14px 30px;
    border-radius:10px;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

.btn:hover{
    background:#0d47d9;
}

/* TABLE */

.table-container{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.table-container h2{
    margin-bottom:20px;
    color:#081b4b;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#081b4b;
    color:white;
    padding:15px;
}

table td{
    padding:15px;
    border-bottom:1px solid #eee;
    text-align:center;
}

table tr:hover{
    background:#f4f7fc;
}

.edit{
    background:#17b857;
    color:white;
    border:none;
    padding:8px 14px;
    border-radius:8px;
    cursor:pointer;
}

.delete{
    background:#ff4d4d;
    color:white;
    border:none;
    padding:8px 14px;
    border-radius:8px;
    cursor:pointer;
}

/* RESPONSIVE */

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

<!-- SIDEBAR -->

<div class="sidebar">

    <div class="logo">
        <i class="fa-solid fa-school"></i>
        <span>Admin</span>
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
            <a href="classes.php" class="active">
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

<!-- MAIN -->

<div class="main">

    <!-- TOPBAR -->

    <div class="topbar">
        <h2>Classes Management</h2>
    </div>

    <!-- CARDS -->

    <div class="cards">

        <div class="card">
            <i class="fa-solid fa-school"></i>
            <h3>Total Classes</h3>
            <p>15</p>
        </div>

        <div class="card">
            <i class="fa-solid fa-building"></i>
            <h3>Departments</h3>
            <p>4</p>
        </div>

        <div class="card">
            <i class="fa-solid fa-door-open"></i>
            <h3>Rooms</h3>
            <p>20</p>
        </div>

    </div>

    <!-- FORM -->

    <div class="form-container">

        <h2>Add New Class</h2>

        <div class="form-grid">

            <div class="form-group">
                <label>Class ID</label>
                <input type="text" id="classId" readonly>
            </div>

            <div class="form-group">
                <label>Class Name</label>
                <select>
                    <option>Select Class</option>
                    <option>Form 1A</option>
                    <option>Form 1B</option>
                    <option>Form 2A</option>
                    <option>Form 2B</option>
                    <option>Form 3A</option>
                    <option>Form 3B</option>
                    <option>Form 4A</option>
                    <option>Form 4B</option>
                </select>
            </div>

            <div class="form-group">
                <label>Class Teacher</label>
                <select>
                    <option>Select Teacher</option>
                    <option>Mr Dube</option>
                    <option>Mrs Moyo</option>
                    <option>Miss Banda</option>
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
                <label>Room Number</label>
                <input type="text" placeholder="Enter Room Number">
            </div>

            <div class="form-group">
                <label>Class Capacity</label>
                <input type="number" placeholder="Enter Number of Students">
            </div>

        </div>

        <button class="btn">
            <i class="fa-solid fa-plus"></i>
            Add Class
        </button>

    </div>

    <!-- TABLE -->

    <div class="table-container">

        <h2>Available Classes</h2>

        <table>

            <tr>
                <th>Class ID</th>
                <th>Class Name</th>
                <th>Teacher</th>
                <th>Department</th>
                <th>Room</th>
                <th>Students</th>
                <th>Actions</th>
            </tr>

            <tr>
                <td>CLS-1001</td>
                <td>Form 1A</td>
                <td>Mr Dube</td>
                <td>Sciences</td>
                <td>R12</td>
                <td>40</td>
                <td>
                    <button class="edit">Edit</button>
                    <button class="delete">Delete</button>
                </td>
            </tr>

            <tr>
                <td>CLS-1002</td>
                <td>Form 2B</td>
                <td>Mrs Moyo</td>
                <td>Commercials</td>
                <td>R7</td>
                <td>35</td>
                <td>
                    <button class="edit">Edit</button>
                    <button class="delete">Delete</button>
                </td>
            </tr>

        </table>

    </div>

</div>

<script>

let randomClassId = "CLS-" + Math.floor(1000 + Math.random() * 9000);

document.getElementById("classId").value = randomClassId;

</script>

</body>
</html>