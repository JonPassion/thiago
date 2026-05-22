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
<title>Students Management</title>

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

.results-btn{
    background:linear-gradient(135deg, #667eea, #764ba2);
    color:white;
    text-decoration:none;
    padding:12px 24px;
    border-radius:10px;
    display:flex;
    align-items:center;
    gap:10px;
    font-weight:600;
    transition:all 0.3s ease;
    box-shadow:0 4px 15px rgba(102,126,234,0.3);
}

.results-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 20px rgba(102,126,234,0.4);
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
            <a href="students.php" class="active" data-permission="view_dashboard">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li>
            <a href="student_results.php" data-permission="view_dashboard">
                <i class="fa-solid fa-chart-line"></i>
                <span>My Results</span>
            </a>
        </li>

        <li>
            <a href="teachers.php" data-permission="view_teachers">
                <i class="fa-solid fa-chalkboard-user"></i>
                <span>Teachers</span>
            </a>
        </li>

        <li>
            <a href="classes.php" data-permission="view_classes">
                <i class="fa-solid fa-book-open"></i>
                <span>Classes</span>
            </a>
        </li>

        <li>
            <a href="subjects.php" data-permission="view_subjects">
                <i class="fa-solid fa-book"></i>
                <span>Subjects</span>
            </a>
        </li>

        <li>
            <a href="reports.php" data-permission="view_reports">
                <i class="fa-solid fa-chart-column"></i>
                <span>Reports</span>
            </a>
        </li>

        <li>
            <li>
                <a href="backup.php">
                    <i class="fa-solid fa-database"></i>
                    <span>Backup</span>
                </a>
            </li>

            <a href="settings.php" data-permission="manage_settings">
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

        <h2>Students Management</h2>

        <a href="student_results.php" class="results-btn">
            <i class="fa-solid fa-chart-line"></i>
            <span>View My Results</span>
        </a>

    </div>

    <!-- Form -->

    <div class="form-container">

        <h3>Add New Student</h3>

        <div class="form-grid">

            <div class="form-group">
                <label>Student Name</label>
                <input type="text" id="studentName" placeholder="Enter student name">
            </div>

            <div class="form-group">
                <label>Gender</label>
                <select id="studentGender">
                    <option value="">Select Gender</option>
                    <option>Male</option>
                    <option>Female</option>
                </select>
            </div>
           <!-- ADD THIS INSIDE YOUR STUDENT FORM -->

<div class="form-group">
    <label>Student ID</label>
    <input type="text" id="studentId" readonly>
</div>

<div class="form-group">
    <label>Create Password</label>
    <input type="password" id="studentPassword" placeholder="Enter Password">
</div>
            <div class="form-group">
                <label>Class</label>
                <select id="studentClass">
                    <option value="">Select Class</option>
                    <option>Form 1A</option>
                    <option>Form 1B</option>
                    <option>Form 2A</option>
                    <option>Form 2B</option>
                    <option>Form 3A</option>
                    <option>Form 4A</option>
                </select>
            </div>

            <div class="form-group">
                <label>Parent Contact</label>
                <input type="text" id="studentContact" placeholder="Enter contact">
            </div>

        </div>

        <br>

        <button class="btn" onclick="addStudent()">
            <i class="fa-solid fa-user-plus"></i> Add Student
        </button>

    </div>

    <!-- Search -->

    <div class="search-box">

        <input type="text" id="searchInput" placeholder="Search student..." onkeyup="searchStudent()">

    </div>

    <!-- Table -->

    <div class="table-container">

        <table>

            <thead>

               <tr>
    <th>#</th>
    <th>Student ID</th>
    <th>Name</th>
    <th>Gender</th>
    <th>Class</th>
    <th>Contact</th>
    <th>Password (hash)</th>
    <th>Actions</th>
</tr>

            </thead>

            <tbody id="studentTable">

            </tbody>

        </table>

    </div>

</div>
<script>

function generateStudentId(){

    let randomId = "STU-" + Math.floor(1000 + Math.random() * 9000);

    document.getElementById("studentId").value = randomId;
}

/* DISPLAY STUDENTS */

function displayStudents(){

    fetch("fetch_students.php")

    .then(response => response.json())

    .then(data => {

        let table = document.getElementById("studentTable");

        table.innerHTML = "";

        data.forEach((student,index)=>{

            table.innerHTML += `

            <tr>

                <td>${index + 1}</td>
                <td>${student.student_id}</td>
                <td>${student.student_name}</td>
                <td>${student.gender}</td>
                <td>${student.class_name}</td>
                <td>${student.parent_contact}</td>
                <td class="col-password"><code title="${(student.password || '').replace(/"/g, '&quot;')}">${student.password_display || '—'}</code></td>
                <td class="actions-cell">
                    <button class="action-btn edit" onclick="editStudent(${student.id})">Edit</button>
                    <button class="action-btn delete" onclick="deleteStudent(${student.id})">Delete</button>
                </td>

            </tr>

            `;

        });

    })

    .catch(error => {

        console.log(error);

    });

}

/* ADD STUDENT */

function addStudent(){

    let id = document.getElementById("studentId").value;
    let name = document.getElementById("studentName").value;
    let gender = document.getElementById("studentGender").value;
    let password = document.getElementById("studentPassword").value;
    let className = document.getElementById("studentClass").value;
    let contact = document.getElementById("studentContact").value;

    if(name === "" || gender === "" || password === "" || className === "" || contact === ""){

        alert("Please fill all fields");
        return;
    }

    fetch("add_student.php",{

        method:"POST",

        headers:{
            "Content-Type":"application/x-www-form-urlencoded"
        },

        body:
        "student_name=" + encodeURIComponent(name) +
        "&gender=" + encodeURIComponent(gender) +
        "&student_id=" + encodeURIComponent(id) +
        "&password=" + encodeURIComponent(password) +
        "&class_name=" + encodeURIComponent(className) +
        "&parent_contact=" + encodeURIComponent(contact)

    })

    .then(response => response.text())

    .then(data => {

        if(data == "success"){

            alert("Student Added Successfully");

            document.getElementById("studentName").value = "";
            document.getElementById("studentGender").value = "";
            document.getElementById("studentPassword").value = "";
            document.getElementById("studentClass").value = "";
            document.getElementById("studentContact").value = "";

            generateStudentId();

            displayStudents();

        }else{

            alert("Failed To Save Student");

            console.log(data);

        }

    });

}

/* DELETE STUDENT */

function deleteStudent(id){
    if (!confirm('Delete this student and all their results, fees, and attendance?')) return;
    fetch('delete_student.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id })
    })
    .then(r => r.json())
    .then(data => {
        alert(data.message || (data.success ? 'Deleted' : 'Failed'));
        if (data.success) displayStudents();
    })
    .catch(() => alert('Delete request failed'));
}

function editStudent(id) {
    fetch('fetch_students.php')
        .then(r => r.json())
        .then(list => {
            const student = list.find(s => String(s.id) === String(id));
            if (!student) return;
            const newName = prompt('Edit Student Name', student.student_name);
            const newGender = prompt('Edit Gender', student.gender);
            const newClass = prompt('Edit Class', student.class_name);
            const newContact = prompt('Edit Contact', student.parent_contact);
            const newPassword = prompt('New password (leave empty to keep)', '');
            if (!newName || !newGender || !newClass || !newContact) return;
            let body = 'id=' + id +
                '&student_name=' + encodeURIComponent(newName) +
                '&gender=' + encodeURIComponent(newGender) +
                '&class_name=' + encodeURIComponent(newClass) +
                '&parent_contact=' + encodeURIComponent(newContact);
            if (newPassword) body += '&password=' + encodeURIComponent(newPassword);
            fetch('edit_student.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body
            })
            .then(r => r.text())
            .then(data => {
                if (data === 'success') {
                    alert('Student updated');
                    displayStudents();
                } else alert('Update failed');
            });
        });
}

/* SEARCH STUDENT */

function searchStudent(){

    let input =
    document.getElementById("searchInput")
    .value
    .toLowerCase();

    let rows =
    document.querySelectorAll("#studentTable tr");

    rows.forEach(row=>{

        let studentId =
        row.cells[1].innerText.toLowerCase();

        let studentName =
        row.cells[2].innerText.toLowerCase();

        if(
            studentId.includes(input) ||
            studentName.includes(input)
        ){

            row.style.display = "";

        }else{

            row.style.display = "none";

        }

    });

}

/* LOAD PAGE */

displayStudents();

generateStudentId();

// Load and apply permissions
function loadPermissions() {
  fetch('get_user_permissions.php')
    .then(response => response.json())
    .then(permissions => {
      // Hide/show menu items based on permissions
      const menuItems = document.querySelectorAll('.sidebar ul li a[data-permission]');
      menuItems.forEach(item => {
        const permission = item.getAttribute('data-permission');
        if (permissions[permission] === false) {
          item.style.display = 'none';
        }
      });
    })
    .catch(error => console.error('Error loading permissions:', error));
}

// Check fee status and restrict access
function checkFeeStatus() {
  fetch('get_student_fee_status.php')
    .then(response => response.json())
    .then(feeData => {
      if (feeData.has_arrears) {
        // Hide subjects and classes menu items if student has arrears
        const subjectsLink = document.querySelector('a[data-permission="view_subjects"]');
        const classesLink = document.querySelector('a[data-permission="view_classes"]');
        
        if (subjectsLink) {
          subjectsLink.style.display = 'none';
        }
        if (classesLink) {
          classesLink.style.display = 'none';
        }
        
        // Show fee warning message
        const warningDiv = document.createElement('div');
        warningDiv.style.cssText = 'background: #fff3cd; color: #856404; padding: 15px; margin: 20px 0; border-radius: 8px; border-left: 4px solid #ffc107;';
        warningDiv.innerHTML = `
          <strong>⚠️ Fee Arrears Warning</strong><br>
          You have outstanding fees of $${feeData.balance.toFixed(2)}. Please clear your arrears to access all features including Subjects and Classes.
        `;
        
        const mainContent = document.querySelector('.main');
        if (mainContent) {
          mainContent.insertBefore(warningDiv, mainContent.firstChild);
        }
      }
    })
    .catch(error => console.error('Error checking fee status:', error));
}

loadPermissions();
checkFeeStatus();

</script>

    <script src="assets/theme.js" defer></script>
</body>
</html>