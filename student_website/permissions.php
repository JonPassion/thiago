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
    <title>Permissions Management - Admin</title>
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
        .main{
            margin-left:250px;
            width:calc(100% - 250px);
            padding:20px;
        }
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
        .content{
            background:white;
            padding:30px;
            border-radius:15px;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
        }
        .role-selector{
            margin-bottom:30px;
        }
        .role-selector select{
            padding:12px 20px;
            font-size:16px;
            border:2px solid #ddd;
            border-radius:8px;
            outline:none;
            cursor:pointer;
        }
        .role-selector select:focus{
            border-color:#1d5cff;
        }
        .permissions-table{
            width:100%;
            border-collapse:collapse;
        }
        .permissions-table th,
        .permissions-table td{
            padding:15px;
            text-align:left;
            border-bottom:1px solid #ddd;
        }
        .permissions-table th{
            background:#f8f9fa;
            font-weight:bold;
            color:#081b4b;
        }
        .permissions-table tr:hover{
            background:#f8f9fa;
        }
        .toggle-switch{
            position:relative;
            display:inline-block;
            width:60px;
            height:30px;
        }
        .toggle-switch input{
            opacity:0;
            width:0;
            height:0;
        }
        .slider{
            position:absolute;
            cursor:pointer;
            top:0;
            left:0;
            right:0;
            bottom:0;
            background-color:#ccc;
            transition:0.4s;
            border-radius:30px;
        }
        .slider:before{
            position:absolute;
            content:"";
            height:24px;
            width:24px;
            left:3px;
            bottom:3px;
            background-color:white;
            transition:0.4s;
            border-radius:50%;
        }
        input:checked + .slider{
            background-color:#1d5cff;
        }
        input:checked + .slider:before{
            transform:translateX(30px);
        }
        .save-btn{
            background:#1d5cff;
            color:white;
            border:none;
            padding:15px 30px;
            border-radius:8px;
            font-size:16px;
            cursor:pointer;
            margin-top:20px;
            transition:0.3s;
        }
        .save-btn:hover{
            background:#0a4db8;
        }
        .message{
            padding:15px;
            border-radius:8px;
            margin-top:20px;
            display:none;
        }
        .success{
            background:#d4f8df;
            color:#17b857;
        }
        .error{
            background:#f8d4d4;
            color:#dc3545;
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
                <a href="permissions.php" class="active">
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
            <li>
                <a href="backup.php">
                    <i class="fa-solid fa-database"></i>
                    <span>Backup</span>
                </a>
            </li>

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

    <div class="main">
        <div class="topbar">
            <h2>Permissions Management</h2>
            <div class="admin-profile">
                <span>Admin</span>
            </div>
        </div>

        <div class="content">
            <div class="role-selector">
                <label for="roleSelect"><strong>Select Role:</strong></label>
                <select id="roleSelect" onchange="loadPermissions()">
                    <option value="admin">Admin</option>
                    <option value="teacher">Teacher</option>
                    <option value="student">Student</option>
                </select>
            </div>

            <table class="permissions-table">
                <thead>
                    <tr>
                        <th>Permission</th>
                        <th>Description</th>
                        <th>Allow Access</th>
                    </tr>
                </thead>
                <tbody id="permissionsBody">
                    <!-- Permissions will be loaded here -->
                </tbody>
            </table>

            <button class="save-btn" onclick="savePermissions()">Save Changes</button>
            <div id="message" class="message"></div>
        </div>
    </div>

    <script>
        const permissionDescriptions = {
            'view_dashboard': 'Access to main dashboard',
            'view_students': 'View student information',
            'view_teachers': 'View teacher information',
            'view_classes': 'View class information',
            'view_subjects': 'View subject information',
            'view_reports': 'Access reports and analytics',
            'manage_settings': 'Access system settings'
        };

        function loadPermissions() {
            const role = document.getElementById('roleSelect').value;
            fetch(`get_permissions.php?role=${role}`)
                .then(response => response.json())
                .then(data => {
                    const tbody = document.getElementById('permissionsBody');
                    tbody.innerHTML = '';
                    
                    data.forEach(permission => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td><strong>${permission.permission_name}</strong></td>
                            <td>${permissionDescriptions[permission.permission_name] || 'Custom permission'}</td>
                            <td>
                                <label class="toggle-switch">
                                    <input type="checkbox" 
                                           id="perm_${permission.permission_name}" 
                                           ${permission.can_view ? 'checked' : ''}>
                                    <span class="slider"></span>
                                </label>
                            </td>
                        `;
                        tbody.appendChild(row);
                    });
                })
                .catch(error => {
                    console.error('Error loading permissions:', error);
                });
        }

        function savePermissions() {
            const role = document.getElementById('roleSelect').value;
            const permissions = [];
            
            document.querySelectorAll('[id^="perm_"]').forEach(checkbox => {
                const permissionName = checkbox.id.replace('perm_', '');
                permissions.push({
                    permission_name: permissionName,
                    can_view: checkbox.checked
                });
            });

            fetch('update_permissions.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    role: role,
                    permissions: permissions
                })
            })
            .then(response => response.json())
            .then(data => {
                const messageDiv = document.getElementById('message');
                messageDiv.style.display = 'block';
                messageDiv.className = 'message ' + (data.success ? 'success' : 'error');
                messageDiv.textContent = data.message;
                
                setTimeout(() => {
                    messageDiv.style.display = 'none';
                }, 3000);
            })
            .catch(error => {
                console.error('Error saving permissions:', error);
            });
        }

        // Load permissions on page load
        loadPermissions();
    </script>
    <script src="assets/theme.js" defer></script>
</body>
</html>
