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
<title>Teachers Management</title>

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
    overflow-y:auto;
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

/* Main */

.main{
    margin-left:250px;
    width:calc(100% - 250px);
    padding:25px;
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

/* Form */

.form-container{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
    margin-bottom:25px;
}

.form-container h3{
    margin-bottom:20px;
    color:#081b4b;
}

.form-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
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
    padding:12px;
    border:1px solid #ccc;
    border-radius:8px;
    outline:none;
    font-size:15px;
}

.btn{
    background:#1d5cff;
    color:white;
    border:none;
    padding:14px 22px;
    border-radius:10px;
    cursor:pointer;
    font-size:16px;
    font-weight:bold;
    transition:0.3s;
}

.btn:hover{
    background:#003fd1;
}

/* Search */

.search-box{
    margin-bottom:20px;
}

.search-box input{
    width:100%;
    padding:14px;
    border-radius:10px;
    border:1px solid #ccc;
    outline:none;
    font-size:16px;
}

/* Table */

.table-container{
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#081b4b;
    color:white;
    padding:15px;
    text-align:left;
}

table td{
    padding:15px;
    border-bottom:1px solid #ddd;
}

table th.col-password,
table td.col-password{
    width:72px;
    max-width:72px;
    padding:10px 6px;
    vertical-align:middle;
}

table td.col-password code{
    display:block;
    max-width:68px;
    overflow:hidden;
    text-overflow:ellipsis;
    white-space:nowrap;
    font-size:10px;
    line-height:1.2;
}

table td.actions-cell{
    white-space:nowrap;
    padding:10px 8px;
    vertical-align:middle;
}

table td.actions-cell .action-btn{
    padding:6px 10px;
    font-size:12px;
    margin-right:4px;
}

.action-btn{
    border:none;
    padding:8px 14px;
    border-radius:8px;
    cursor:pointer;
    color:white;
    margin-right:5px;
    font-size:14px;
}

.edit{
    background:#17b857;
}

.delete{
    background:#ff3b3b;
}

.edit:hover{
    background:#119446;
}

.delete:hover{
    background:#d91f1f;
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
            <a href="teachers.php" class="active">
                <i class="fa-solid fa-chalkboard-user"></i>
                <span>Teachers</span>
            </a>
        </li>

        <li>
            <a href="teacher_assignments.php">
                <i class="fa-solid fa-user-check"></i>
                <span>Assign Teachers</span>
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
            <a href="backup.php">
                <i class="fa-solid fa-database"></i>
                <span>Backup</span>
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

<!-- Main -->

<div class="main">

    <!-- Topbar -->

    <div class="topbar">

        <h2>Teachers Management</h2>

    </div>

    <!-- Form -->

    <div class="form-container">

        <h3>Add New Teacher</h3>

        <div class="form-grid">

           <div class="form-group">
    <label>Teacher Name</label>
    <input type="text" id="teacherName" placeholder="Enter teacher name">
</div>

<div class="form-group">
    <label>Username</label>
    <input type="text" id="teacherUsername" placeholder="Enter Username">
</div>

<div class="form-group">
    <label>Create Password</label>
    <input type="password" id="teacherPassword" placeholder="Enter Password">
</div>

<div class="form-group">
    <label>Gender</label>
    <select id="teacherGender">
        <option value="">Select Gender</option>
        <option>Male</option>
        <option>Female</option>
    </select>
</div>

<div class="form-group">
    <label>Subject</label>
    <select id="teacherSubject">
        <option value="">Select Subject</option>
        <option>Mathematics</option>
        <option>English</option>
        <option>Science</option>
        <option>History</option>
        <option>Geography</option>
        <option>Biology</option>
    </select>
</div>

<div class="form-group">
    <label>Phone Number</label>
    <input type="text" id="teacherPhone" placeholder="Enter phone number">
</div>
        </div>

        <br>

        <button class="btn" onclick="addTeacher()">
            <i class="fa-solid fa-user-plus"></i> Add Teacher
        </button>

    </div>

    <!-- Search -->

    <div class="search-box">

        <input type="text" id="searchInput" placeholder="Search teacher..." onkeyup="searchTeacher()">

    </div>

    <!-- Table -->

    <div class="table-container">

        <table>

            <thead>

                <tr>
                    <th>#</th>
<th>Name</th>
<th>Username</th>
<th>Gender</th>
<th>Subject</th>
<th>Phone</th>
<th class="col-password">Hash</th>
<th>Actions</th>
                </tr>

            </thead>

            <tbody id="teacherTable">

            </tbody>

        </table>

    </div>

</div>

<script>



function loadTeachers(){

    fetch("fetch_teachers.php")
    .then(response => response.json())
    .then(data => {

        let table = document.getElementById("teacherTable");

        table.innerHTML = "";

        data.forEach((teacher,index)=>{

            table.innerHTML += `

            <tr>

                <td>${index + 1}</td>

                <td>${teacher.teacher_name}</td>

                <td>${teacher.username}</td>

                <td>${teacher.gender}</td>

                <td>${teacher.subject}</td>

                <td>${teacher.phone}</td>
                <td class="col-password"><code title="${(teacher.password || '').replace(/"/g, '&quot;')}">${teacher.password_display || '—'}</code></td>
                <td class="actions-cell">
                    <button class="action-btn edit"
                    onclick="editTeacher(${teacher.id})">
                        Edit
                    </button>

                    <button class="action-btn delete"
                    onclick="deleteTeacher(${teacher.id})">
                        Delete
                    </button>

                    <a href="teacher_assignments.php?teacher_id=${teacher.id}" class="action-btn" style="display:inline-block;text-decoration:none;background:#1d5cff;margin-left:4px;">
                        Assign
                    </a>

                </td>

            </tr>

            `;
        });

    });
}
loadTeachers();

function addTeacher(){

    let name = document.getElementById("teacherName").value;
    let username = document.getElementById("teacherUsername").value;
    let password = document.getElementById("teacherPassword").value;
    let gender = document.getElementById("teacherGender").value;
    let subject = document.getElementById("teacherSubject").value;
    let phone = document.getElementById("teacherPhone").value;

    if(name=="" || username=="" || password=="" || gender=="" || subject=="" || phone==""){
        alert("Please fill all fields");
        return;
    }

    let formData = new FormData();

    formData.append("name",name);
    formData.append("username",username);
    formData.append("password",password);
    formData.append("gender",gender);
    formData.append("subject",subject);
    formData.append("phone",phone);

    fetch("add_teacher.php",{
        method:"POST",
        body:formData
    })

    .then(response => response.text())
    .then(data => {

        if (data.trim() === "Teacher Added Successfully" || data.trim() === "success") {
    alert("Teacher Added Successfully");

    // CLEAR INPUTS
    document.getElementById("teacherName").value = "";
    document.getElementById("teacherUsername").value = "";
    document.getElementById("teacherPassword").value = "";
    document.getElementById("teacherGender").value = "";
    document.getElementById("teacherSubject").value = "";
    document.getElementById("teacherPhone").value = "";

    // RELOAD TEACHERS
    loadTeachers();

}else{

    alert(data);

}
    });
}
function deleteTeacher(id){
    if (!confirm('Delete this teacher? Class and subject assignments will be cleared.')) return;
    fetch('delete_teacher.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id })
    })
    .then(r => r.json())
    .then(data => {
        alert(data.message || (data.success ? 'Deleted' : 'Failed'));
        if (data.success) loadTeachers();
    })
    .catch(() => alert('Delete request failed'));
}

function editTeacher(id){

    let newName = prompt("Enter New Teacher Name");
    let newUsername = prompt("Enter New Username");
    let newPassword = prompt("Enter New Password (leave empty to keep current)", "");
    let newGender = prompt("Enter New Gender");
    let newSubject = prompt("Enter New Subject");
    let newPhone = prompt("Enter New Phone");

    if(newName && newUsername && newGender && newSubject && newPhone){

        let formData = new FormData();

        formData.append("id", id);
        formData.append("name", newName);
        formData.append("username", newUsername);
        if (newPassword) {
            formData.append("password", newPassword);
        }
        formData.append("gender", newGender);
        formData.append("subject", newSubject);
        formData.append("phone", newPhone);

        fetch("edit_teacher.php", {
            method: "POST",
            body: formData
        })

        .then(response => response.text())
        .then(data => {

            alert(data);

            loadTeachers();

        });
    }
}

function searchTeacher(){

    let input = document.getElementById("searchInput").value.toLowerCase();

    let rows = document.querySelectorAll("#teacherTable tr");

    rows.forEach(row => {

        let text = row.innerText.toLowerCase();

        if(text.includes(input)){

            row.style.display = "";

        }else{

            row.style.display = "none";
        }

    });
}

</script>

    <script src="assets/theme.js" defer></script>
</body>
</html>