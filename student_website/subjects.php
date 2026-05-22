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
    <title>Subjects Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f4f7fc; display: flex; }
        .sidebar { width: 250px; background: linear-gradient(to bottom, #081b4b, #02102e); color: white; position: fixed; left: 0; top: 0; padding: 20px; z-index: 100; }
        .logo { font-size: 28px; font-weight: bold; margin-bottom: 16px; display: flex; align-items: center; gap: 10px; }
        .sidebar ul { list-style: none; }
        .sidebar ul li { margin: 14px 0; }
        .sidebar ul li a { text-decoration: none; color: white; display: flex; align-items: center; gap: 15px; padding: 12px; border-radius: 10px; font-size: 16px; }
        .sidebar ul li a:hover, .sidebar ul li a.active { background: #1d5cff; }
        .main { margin-left: 250px; width: calc(100% - 250px); padding: 20px; }
        .topbar { background: white; padding: 18px 25px; border-radius: 12px; margin-bottom: 25px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .topbar h2 { color: #081b4b; }
        .subject-box, .table-box { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); margin-bottom: 25px; }
        .subject-box h2, .table-box h2 { color: #081b4b; margin-bottom: 20px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; }
        label { font-weight: bold; color: #333; display: block; margin-bottom: 6px; }
        input, select { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px; }
        .btn { border: none; padding: 12px 20px; border-radius: 8px; color: white; font-weight: bold; cursor: pointer; margin-right: 8px; margin-top: 12px; }
        .blue { background: #1d5cff; }
        .orange { background: #ff9800; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #1d5cff; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #ddd; }
        .action-btn { border: none; padding: 8px 12px; color: white; border-radius: 6px; cursor: pointer; background: #17b857; }
        .msg { margin-top: 10px; font-weight: bold; }
        .row-teacher { min-width: 140px; padding: 6px; }
        .scope-note { background: #e8f0fe; color: #333; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo"><i class="fa-solid fa-graduation-cap"></i><span>Student Portal</span></div>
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
            <li><a href="classes.php"><i class="fa-solid fa-book-open"></i><span><?php echo $isTeacher ? 'My Classes' : 'Classes'; ?></span></a></li>
            <li><a href="subjects.php" class="active"><i class="fa-solid fa-book"></i><span><?php echo $isTeacher ? 'My Subjects' : 'Subjects'; ?></span></a></li>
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

    <div class="main">
        <div class="topbar"><h2><?php echo $isTeacher ? 'My Subjects' : 'Subjects Management'; ?></h2></div>

        <p class="scope-note" id="teacherScopeNote" style="<?php echo $isTeacher ? '' : 'display:none;'; ?>">
            Subjects assigned to you by the admin. Use these when entering marks for students.
        </p>

        <div class="subject-box" id="addSubjectBox">
            <h2>Add New Subject</h2>
            <div class="form-grid">
                <div><label>Subject Name</label><input type="text" id="newSubjectName" placeholder="e.g. Mathematics"></div>
                <div><label>Subject Code</label><input type="text" id="newSubjectCode" placeholder="e.g. MATH101"></div>
                <div><label>Teacher</label><select id="newSubjectTeacher"><option value="">Select Teacher</option></select></div>
                <div><label>Class</label><select id="newSubjectClass"><option value="">Select Class</option></select></div>
                <div><label>Department</label>
                    <select id="newSubjectDept">
                        <option value="">Select Department</option>
                        <option>Sciences</option>
                        <option>Commercials</option>
                        <option>Arts</option>
                        <option>Technical</option>
                    </select>
                </div>
            </div>
            <button class="btn blue" type="button" onclick="addSubject()"><i class="fa-solid fa-plus"></i> Add Subject</button>
            <p class="msg" id="addMsg"></p>
        </div>

        <div class="subject-box" id="assignSubjectBox">
            <h2>Assign Teacher to Subject</h2>
            <div class="form-grid">
                <div><label>Subject</label><select id="assignSubjectSelect"><option value="">Select Subject</option></select></div>
                <div><label>Teacher</label><select id="assignTeacherSelect"><option value="">Select Teacher</option></select></div>
                <div><label>Class</label><select id="assignClassSelect"><option value="">Select Class</option></select></div>
            </div>
            <button class="btn orange" type="button" onclick="assignSubject()"><i class="fa-solid fa-users"></i> Assign Teacher</button>
            <p class="msg" id="assignMsg"></p>
        </div>

        <div class="table-box">
            <h2><?php echo $isTeacher ? 'Subjects I Teach' : 'Available Subjects'; ?></h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Subject</th>
                        <th>Code</th>
                        <?php if ($isAdmin): ?><th>Teacher</th><?php endif; ?>
                        <th>Class</th>
                        <th>Department</th>
                        <?php if ($isAdmin): ?><th>Actions</th><?php else: ?><th></th><?php endif; ?>
                    </tr>
                </thead>
                <tbody id="subjectsTable"><tr><td colspan="<?php echo $isAdmin ? 7 : 6; ?>">Loading...</td></tr></tbody>
            </table>
        </div>
    </div>

    <script>
        const isAdmin = <?php echo $isAdmin ? 'true' : 'false'; ?>;

        function loadTeachers() {
            return fetch('get_teachers_list.php').then(r => r.json()).then(list => {
                ['newSubjectTeacher', 'assignTeacherSelect'].forEach(id => {
                    const sel = document.getElementById(id);
                    sel.innerHTML = '<option value="">Select Teacher</option>';
                    list.forEach(t => {
                        const o = document.createElement('option');
                        o.value = t.id;
                        o.textContent = t.teacher_name;
                        sel.appendChild(o);
                    });
                });
                return list;
            });
        }

        function loadClasses() {
            fetch('get_classes.php').then(r => r.json()).then(data => {
                ['newSubjectClass', 'assignClassSelect'].forEach(id => {
                    const sel = document.getElementById(id);
                    const keep = sel.querySelector('option[value=""]')?.outerHTML || '<option value="">Select Class</option>';
                    sel.innerHTML = keep;
                    (data.classes || []).forEach(c => {
                        const o = document.createElement('option');
                        o.value = c.class_name;
                        o.textContent = c.class_name;
                        sel.appendChild(o);
                    });
                });
            });
        }

        function loadSubjectsTable() {
            const requests = [fetch('get_subjects.php').then(r => r.json())];
            if (isAdmin) {
                requests.push(fetch('get_teachers_list.php').then(r => r.json()));
            }

            Promise.all(requests).then(results => {
                const data = results[0];
                const teachers = isAdmin ? results[1] : [];
                const tbody = document.getElementById('subjectsTable');
                const subjects = data.subjects || [];
                const cols = isAdmin ? 7 : 6;

                if (isAdmin) {
                    const assignSel = document.getElementById('assignSubjectSelect');
                    assignSel.innerHTML = '<option value="">Select Subject</option>';
                    subjects.forEach(s => {
                        const o = document.createElement('option');
                        o.value = s.id;
                        o.textContent = s.subject_name;
                        assignSel.appendChild(o);
                    });
                }

                if (!subjects.length) {
                    const msg = isAdmin
                        ? 'No subjects yet'
                        : 'No subjects assigned yet. Ask admin to assign subjects to you.';
                    tbody.innerHTML = `<tr><td colspan="${cols}">${msg}</td></tr>`;
                    return;
                }

                if (!isAdmin) {
                    tbody.innerHTML = subjects.map(s => `<tr>
                        <td>${s.id}</td>
                        <td><strong>${s.subject_name}</strong></td>
                        <td>${s.subject_code || '—'}</td>
                        <td>${s.class_name || '—'}</td>
                        <td>${s.department || '—'}</td>
                        <td><a href="results_management.php" style="color:#1d5cff;">Enter marks</a></td>
                    </tr>`).join('');
                    return;
                }

                tbody.innerHTML = subjects.map(s => {
                    const opts = teachers.map(t => {
                        const sel = String(s.teacher_id) === String(t.id) ? ' selected' : '';
                        return `<option value="${t.id}"${sel}>${t.teacher_name}</option>`;
                    }).join('');
                    return `<tr>
                        <td>${s.id}</td>
                        <td>${s.subject_name}</td>
                        <td>${s.subject_code || '—'}</td>
                        <td><select class="row-teacher" data-subject-id="${s.id}"><option value="">Unassigned</option>${opts}</select></td>
                        <td>${s.class_name || '—'}</td>
                        <td>${s.department || '—'}</td>
                        <td><button class="action-btn" onclick="saveRowSubject(${s.id}, this)">Save</button></td>
                    </tr>`;
                }).join('');
            });
        }

        function addSubject() {
            const payload = {
                subject_name: document.getElementById('newSubjectName').value.trim(),
                subject_code: document.getElementById('newSubjectCode').value.trim(),
                teacher_id: parseInt(document.getElementById('newSubjectTeacher').value, 10) || 0,
                class_name: document.getElementById('newSubjectClass').value,
                department: document.getElementById('newSubjectDept').value
            };
            fetch('add_subject.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            })
            .then(r => r.json())
            .then(data => {
                const msg = document.getElementById('addMsg');
                msg.textContent = data.message;
                msg.style.color = data.success ? '#17b857' : '#c00';
                if (data.success) {
                    document.getElementById('newSubjectName').value = '';
                    document.getElementById('newSubjectCode').value = '';
                    loadSubjectsTable();
                }
            });
        }

        function assignSubject() {
            const subjectId = document.getElementById('assignSubjectSelect').value;
            const teacherId = document.getElementById('assignTeacherSelect').value;
            const className = document.getElementById('assignClassSelect').value;
            const msg = document.getElementById('assignMsg');
            if (!subjectId || !teacherId) {
                msg.textContent = 'Select subject and teacher';
                msg.style.color = '#c00';
                return;
            }
            fetch('assign_subject_teacher.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ subject_id: parseInt(subjectId, 10), teacher_id: parseInt(teacherId, 10), class_name: className })
            })
            .then(r => r.json())
            .then(data => {
                msg.textContent = data.message;
                msg.style.color = data.success ? '#17b857' : '#c00';
                if (data.success) loadSubjectsTable();
            });
        }

        function saveRowSubject(subjectId, btn) {
            const row = btn.closest('tr');
            const teacherId = row.querySelector('.row-teacher')?.value;
            const className = row.cells[4]?.textContent?.trim();
            if (!teacherId) return;
            fetch('assign_subject_teacher.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    subject_id: subjectId,
                    teacher_id: parseInt(teacherId, 10),
                    class_name: className === '—' ? '' : className
                })
            })
            .then(r => r.json())
            .then(data => {
                document.getElementById('assignMsg').textContent = data.message;
                document.getElementById('assignMsg').style.color = data.success ? '#17b857' : '#c00';
                if (data.success) loadSubjectsTable();
            });
        }

        if (isAdmin) {
            loadTeachers();
            loadClasses();
        } else {
            document.getElementById('addSubjectBox').style.display = 'none';
            document.getElementById('assignSubjectBox').style.display = 'none';
        }

        loadSubjectsTable();
    </script>
    <script src="assets/theme.js" defer></script>
</body>
</html>
