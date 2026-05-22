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
        <span><?php echo $isTeacher ? 'Teacher' : 'Admin'; ?></span>
    </div>

    <ul>
        <?php if ($isAdmin): ?>
        <li><a href="admin.php"><i class="fa-solid fa-house"></i><span>Dashboard</span></a></li>
        <li><a href="students.php"><i class="fa-solid fa-user-graduate"></i><span>Students</span></a></li>
        <li><a href="teachers.php"><i class="fa-solid fa-chalkboard-user"></i><span>Teachers</span></a></li>
        <li><a href="teacher_assignments.php"><i class="fa-solid fa-user-check"></i><span>Assign Teachers</span></a></li>
        <?php else: ?>
        <li><a href="teacher-dashboard.php"><i class="fa-solid fa-house"></i><span>Dashboard</span></a></li>
        <li><a href="results_management.php"><i class="fa-solid fa-chart-line"></i><span>Enter Marks</span></a></li>
        <li><a href="attendance.php"><i class="fa-solid fa-clipboard-user"></i><span>Attendance</span></a></li>
        <?php endif; ?>
        <li><a href="classes.php" class="active"><i class="fa-solid fa-book-open"></i><span><?php echo $isTeacher ? 'My Classes' : 'Classes'; ?></span></a></li>
        <li><a href="subjects.php"><i class="fa-solid fa-book"></i><span><?php echo $isTeacher ? 'My Subjects' : 'Subjects'; ?></span></a></li>
        <?php if ($isAdmin): ?>
        <li><a href="fee_management.php"><i class="fa-solid fa-dollar-sign"></i><span>Fee Management</span></a></li>
        <li><a href="results_management.php"><i class="fa-solid fa-chart-line"></i><span>Results</span></a></li>
        <li><a href="attendance.php"><i class="fa-solid fa-clipboard-user"></i><span>Attendance</span></a></li>
        <li><a href="reports.php"><i class="fa-solid fa-chart-column"></i><span>Reports</span></a></li>
        <li><a href="permissions.php"><i class="fa-solid fa-shield-halved"></i><span>Permissions</span></a></li>
        <li><a href="backup.php"><i class="fa-solid fa-database"></i><span>Backup</span></a></li>
        <li><a href="settings.php"><i class="fa-solid fa-gear"></i><span>Settings</span></a></li>
        <?php endif; ?>
        <li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a></li>
    </ul>

</div>

<!-- MAIN -->

<div class="main">

    <!-- TOPBAR -->

    <div class="topbar">
        <h2><?php echo $isTeacher ? 'My Classes' : 'Classes Management'; ?></h2>
    </div>

    <p id="teacherScopeNote" style="<?php echo $isTeacher ? '' : 'display:none;'; ?>;margin-bottom:20px;color:#444;background:#e8f0fe;padding:12px 16px;border-radius:10px;">
        Classes you are assigned to as class teacher or linked through your subjects.
    </p>

    <!-- CARDS -->

    <div class="cards">

        <div class="card">
            <i class="fa-solid fa-school"></i>
            <h3><?php echo $isTeacher ? 'My Classes' : 'Total Classes'; ?></h3>
            <p id="statTotalClasses">0</p>
        </div>

        <div class="card" <?php echo $isTeacher ? 'style="display:none;"' : ''; ?>>
            <i class="fa-solid fa-chalkboard-user"></i>
            <h3>With Teacher</h3>
            <p id="statAssigned">0</p>
        </div>

        <div class="card">
            <i class="fa-solid fa-users"></i>
            <h3>My Students</h3>
            <p id="statStudents">0</p>
        </div>

    </div>

    <?php if ($isAdmin): ?>
    <div class="form-container" id="addClassPanel">
        <h2>Add New Class</h2>
        <div class="form-grid">
            <div class="form-group">
                <label>Class Name</label>
                <input type="text" id="newClassName" placeholder="e.g. Form 3A">
            </div>
            <div class="form-group">
                <label>Capacity</label>
                <input type="number" id="newClassCapacity" value="40" min="1">
            </div>
            <div class="form-group">
                <label>Class Teacher (optional)</label>
                <select id="newClassTeacher">
                    <option value="">None</option>
                </select>
            </div>
        </div>
        <button class="btn" type="button" id="addClassBtn">
            <i class="fa-solid fa-plus"></i> Add Class
        </button>
        <p id="addClassMessage" style="margin-top:12px;font-weight:bold;"></p>
    </div>
    <?php endif; ?>

    <!-- FORM -->

    <div class="form-container" id="assignTeacherPanel">

        <h2>Assign Teacher to Class</h2>

        <div class="form-grid">

            <div class="form-group">
                <label>Class</label>
                <select id="assignClassSelect">
                    <option value="">Select Class</option>
                </select>
            </div>

            <div class="form-group">
                <label>Class Teacher</label>
                <select id="assignTeacherSelect">
                    <option value="">Select Teacher</option>
                </select>
            </div>

        </div>

        <button class="btn" id="assignBtn" type="button">
            <i class="fa-solid fa-user-check"></i>
            Assign Teacher
        </button>
        <p id="assignMessage" style="margin-top:12px;font-weight:bold;"></p>

    </div>

    <!-- TABLE -->

    <div class="table-container">

        <h2><?php echo $isTeacher ? 'Classes I Teach' : 'Available Classes'; ?></h2>

        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Class Name</th>
                <th>Teacher</th>
                <th>Capacity</th>
                <th>Students</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody id="classesTableBody">
                <tr><td colspan="6">Loading...</td></tr>
            </tbody>
        </table>

    </div>

</div>

<script>
const isAdmin = <?php echo $isAdmin ? 'true' : 'false'; ?>;

function loadTeachers() {
    return fetch('get_teachers_list.php')
        .then(r => r.json())
        .then(teachers => {
            const assignSel = document.getElementById('assignTeacherSelect');
            assignSel.innerHTML = '<option value="">Select Teacher</option>';
            teachers.forEach(t => {
                const opt = document.createElement('option');
                opt.value = t.id;
                opt.textContent = t.teacher_name + (t.subject ? ' (' + t.subject + ')' : '');
                assignSel.appendChild(opt);
            });
            return teachers;
        });
}

function loadClasses() {
    fetch('get_classes.php')
        .then(r => r.json())
        .then(data => {
            const classes = data.classes || [];
            const stats = data.stats || {};

            document.getElementById('statTotalClasses').textContent = stats.total_classes ?? classes.length;
            document.getElementById('statAssigned').textContent = stats.assigned ?? 0;
            document.getElementById('statStudents').textContent = stats.total_students ?? 0;

            const assignSel = document.getElementById('assignClassSelect');
            assignSel.innerHTML = '<option value="">Select Class</option>';
            classes.forEach(c => {
                const opt = document.createElement('option');
                opt.value = c.id;
                opt.textContent = c.class_name;
                opt.dataset.teacherId = c.teacher_id || '';
                assignSel.appendChild(opt);
            });

            const tbody = document.getElementById('classesTableBody');
            if (!classes.length) {
                const msg = isAdmin
                    ? 'No classes found'
                    : 'No classes assigned yet. Ask admin to assign you under Assign Teachers.';
                tbody.innerHTML = `<tr><td colspan="6">${msg}</td></tr>`;
                return;
            }

            if (!isAdmin) {
                tbody.innerHTML = classes.map(c => `<tr>
                    <td>${c.id}</td>
                    <td><strong>${c.class_name}</strong></td>
                    <td>${c.teacher_name || c.class_teacher || '—'}</td>
                    <td>${c.capacity || '—'}</td>
                    <td>${c.student_count ?? 0}</td>
                    <td><a href="attendance.php" style="color:#1d5cff;">Attendance</a></td>
                </tr>`).join('');
                return;
            }

            fetch('get_teachers_list.php').then(r => r.json()).then(teachers => {
                tbody.innerHTML = classes.map(c => {
                    const options = teachers.map(t => {
                        const selected = String(c.teacher_id) === String(t.id) ? ' selected' : '';
                        return `<option value="${t.id}"${selected}>${t.teacher_name}</option>`;
                    }).join('');
                    return `<tr>
                        <td>${c.id}</td>
                        <td>${c.class_name}</td>
                        <td><select class="row-teacher" data-class-id="${c.id}">
                            <option value="">Unassigned</option>${options}
                        </select></td>
                        <td><input type="number" class="row-capacity" min="1" value="${c.capacity || 40}" style="width:70px;padding:6px;"></td>
                        <td>${c.student_count ?? 0}</td>
                        <td>
                            <button class="edit" onclick="saveRowTeacher(${c.id}, this)">Save teacher</button>
                            <button class="edit" onclick="saveRowCapacity(${c.id}, this)" style="margin-left:4px;">Save cap.</button>
                            <button class="delete" onclick="deleteClass(${c.id})" style="margin-left:4px;">Delete</button>
                        </td>
                    </tr>`;
                }).join('');
            });
        });
}

function assignTeacher() {
    const classId = document.getElementById('assignClassSelect').value;
    const teacherId = document.getElementById('assignTeacherSelect').value;
    const msg = document.getElementById('assignMessage');

    if (!classId || !teacherId) {
        msg.textContent = 'Select both class and teacher';
        msg.style.color = '#c00';
        return;
    }

    fetch('assign_class_teacher.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ class_id: parseInt(classId, 10), teacher_id: parseInt(teacherId, 10) })
    })
    .then(r => r.json())
    .then(data => {
        msg.textContent = data.message;
        msg.style.color = data.success ? '#17b857' : '#c00';
        if (data.success) loadClasses();
    });
}

function saveRowTeacher(classId, btn) {
    const row = btn.closest('tr');
    const sel = row.querySelector('.row-teacher');
    const teacherId = sel ? sel.value : '';
    if (!teacherId) return;

    fetch('assign_class_teacher.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ class_id: classId, teacher_id: parseInt(teacherId, 10) })
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById('assignMessage').textContent = data.message;
        document.getElementById('assignMessage').style.color = data.success ? '#17b857' : '#c00';
        if (data.success) loadClasses();
    });
}

if (isAdmin) {
    document.getElementById('assignBtn').addEventListener('click', assignTeacher);
    const addBtn = document.getElementById('addClassBtn');
    if (addBtn) addBtn.addEventListener('click', addClass);
    loadTeachers();
} else {
    document.getElementById('assignTeacherPanel').style.display = 'none';
    const addPanel = document.getElementById('addClassPanel');
    if (addPanel) addPanel.style.display = 'none';
}

loadClasses();
</script>

    <script src="assets/theme.js" defer></script>
</body>
</html>