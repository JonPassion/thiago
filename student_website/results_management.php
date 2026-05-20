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
    <title>Results Management - Admin</title>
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
        .form-container{
            background:linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding:30px;
            border-radius:16px;
            margin-bottom:35px;
            box-shadow:0 4px 15px rgba(0,0,0,0.05);
        }
        .form-container h3{
            color:#1a1a2e;
            margin-bottom:25px;
            font-size:22px;
            font-weight:bold;
        }
        .form-row{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
            margin-bottom:20px;
        }
        .form-group{
            margin-bottom:20px;
        }
        .form-group label{
            display:block;
            margin-bottom:10px;
            font-weight:600;
            color:#333;
            font-size:14px;
        }
        .form-group input,
        .form-group select,
        .form-group textarea{
            width:100%;
            padding:14px 16px;
            border:2px solid #e0e0e0;
            border-radius:10px;
            font-size:15px;
            transition:all 0.3s ease;
            background:white;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus{
            outline:none;
            border-color:#667eea;
            box-shadow:0 0 0 3px rgba(102,126,234,0.1);
        }
        .form-group textarea{
            resize:vertical;
            min-height:90px;
        }
        .btn{
            background:linear-gradient(135deg, #667eea, #764ba2);
            color:white;
            border:none;
            padding:14px 30px;
            border-radius:10px;
            cursor:pointer;
            font-size:16px;
            font-weight:600;
            transition:all 0.3s ease;
            box-shadow:0 4px 15px rgba(102,126,234,0.3);
        }
        .btn:hover{
            transform:translateY(-2px);
            box-shadow:0 6px 20px rgba(102,126,234,0.4);
        }
        .results-table{
            width:100%;
            border-collapse:collapse;
            margin-top:25px;
            background:white;
            border-radius:12px;
            overflow:hidden;
            box-shadow:0 4px 15px rgba(0,0,0,0.05);
        }
        .results-table th,
        .results-table td{
            padding:18px;
            text-align:left;
            border-bottom:1px solid #f0f0f0;
        }
        .results-table th{
            background:linear-gradient(135deg, #667eea, #764ba2);
            color:white;
            font-weight:600;
            font-size:14px;
            text-transform:uppercase;
            letter-spacing:0.5px;
        }
        .results-table tr:hover{
            background:#f8f9fa;
        }
        .grade-a{background:linear-gradient(135deg, #00b894, #00cec9); color:white; padding:6px 16px; border-radius:20px; font-weight:bold; font-size:13px;}
        .grade-b{background:linear-gradient(135deg, #0984e3, #74b9ff); color:white; padding:6px 16px; border-radius:20px; font-weight:bold; font-size:13px;}
        .grade-c{background:linear-gradient(135deg, #fdcb6e, #f39c12); color:white; padding:6px 16px; border-radius:20px; font-weight:bold; font-size:13px;}
        .grade-d{background:linear-gradient(135deg, #e17055, #d63031); color:white; padding:6px 16px; border-radius:20px; font-weight:bold; font-size:13px;}
        .grade-f{background:linear-gradient(135deg, #636e72, #2d3436); color:white; padding:6px 16px; border-radius:20px; font-weight:bold; font-size:13px;}
        .delete-btn{
            background:linear-gradient(135deg, #e17055, #d63031);
            color:white;
            border:none;
            padding:8px 16px;
            border-radius:8px;
            cursor:pointer;
            font-size:13px;
            font-weight:600;
            transition:all 0.3s ease;
        }
        .delete-btn:hover{
            transform:translateY(-2px);
            box-shadow:0 4px 12px rgba(214,48,49,0.3);
        }
        .success-notification{
            position:fixed;
            top:20px;
            right:20px;
            background:linear-gradient(135deg, #00b894, #00cec9);
            color:white;
            padding:20px 30px;
            border-radius:12px;
            box-shadow:0 8px 32px rgba(0,184,148,0.3);
            display:none;
            align-items:center;
            gap:15px;
            z-index:10000;
            animation:slideIn 0.5s ease;
        }
        @keyframes slideIn{
            from{transform:translateX(400px); opacity:0;}
            to{transform:translateX(0); opacity:1;}
        }
        .success-notification i{
            font-size:28px;
        }
        .success-notification span{
            font-size:16px;
            font-weight:600;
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
                <a href="fee_management.php">
                    <i class="fa-solid fa-dollar-sign"></i>
                    <span>Fee Management</span>
                </a>
            </li>
            <li>
                <a href="results_management.php" class="active">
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

    <!-- Success Notification -->
    <div id="successNotification" class="success-notification">
        <i class="fa-solid fa-circle-check"></i>
        <span id="successMessage">Result added successfully!</span>
    </div>

    <div class="main">
        <div class="topbar">
            <h2>Results Management</h2>
            <div class="admin-profile">
                <span>Admin</span>
            </div>
        </div>

        <div class="content">
            <div class="form-container">
                <h3>Add Student Result</h3>
                <form id="resultForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Student:</label>
                            <select id="studentSelect" required>
                                <option value="">Select Student</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Subject:</label>
                            <select id="subjectSelect" required>
                                <option value="">Select Subject</option>
                                <option value="Mathematics">Mathematics</option>
                                <option value="English">English</option>
                                <option value="Physics">Physics</option>
                                <option value="Chemistry">Chemistry</option>
                                <option value="Biology">Biology</option>
                                <option value="History">History</option>
                                <option value="Geography">Geography</option>
                                <option value="Computer Science">Computer Science</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Term:</label>
                            <select id="termSelect" required>
                                <option value="">Select Term</option>
                                <option value="Term 1">Term 1</option>
                                <option value="Term 2">Term 2</option>
                                <option value="Term 3">Term 3</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Marks (0-100):</label>
                            <input type="number" id="marksInput" min="0" max="100" step="0.5" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Comments:</label>
                        <textarea id="commentsInput" placeholder="Optional comments..."></textarea>
                    </div>
                    <button type="submit" class="btn">Add Result</button>
                </form>
            </div>

            <h3>All Results</h3>
            <table class="results-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Subject</th>
                        <th>Term</th>
                        <th>Marks</th>
                        <th>Grade</th>
                        <th>Comments</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="resultsTableBody">
                    <!-- Results will be loaded here -->
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function calculateGrade(marks) {
            if (marks >= 90) return 'A';
            if (marks >= 80) return 'B';
            if (marks >= 70) return 'C';
            if (marks >= 60) return 'D';
            return 'F';
        }

        function showSuccessNotification(message) {
            const notification = document.getElementById('successNotification');
            const messageSpan = document.getElementById('successMessage');
            messageSpan.textContent = message;
            notification.style.display = 'flex';
            
            setTimeout(() => {
                notification.style.display = 'none';
            }, 3000);
        }

        function getGradeClass(grade) {
            return 'grade-' + grade.toLowerCase();
        }

        function loadStudents() {
            fetch('fetch_students.php')
                .then(response => response.json())
                .then(students => {
                    const select = document.getElementById('studentSelect');
                    select.innerHTML = '<option value="">Select Student</option>';
                    students.forEach(student => {
                        select.innerHTML += `<option value="${student.student_id}">${student.student_name} (${student.student_id})</option>`;
                    });
                })
                .catch(error => console.error('Error loading students:', error));
        }

        function loadResults() {
            fetch('get_results.php')
                .then(response => response.json())
                .then(data => {
                    const tbody = document.getElementById('resultsTableBody');
                    tbody.innerHTML = '';
                    
                    data.results.forEach(result => {
                        const grade = calculateGrade(result.marks);
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${result.student_name}</td>
                            <td>${result.subject}</td>
                            <td>${result.term}</td>
                            <td>${result.marks}</td>
                            <td><span class="${getGradeClass(grade)}">${grade}</span></td>
                            <td>${result.comments || '-'}</td>
                            <td>
                                <button class="delete-btn" onclick="deleteResult(${result.id})">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </button>
                            </td>
                        `;
                        tbody.appendChild(row);
                    });
                })
                .catch(error => console.error('Error loading results:', error));
        }

        document.getElementById('resultForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const resultData = {
                student_id: document.getElementById('studentSelect').value,
                subject: document.getElementById('subjectSelect').value,
                term: document.getElementById('termSelect').value,
                marks: document.getElementById('marksInput').value,
                comments: document.getElementById('commentsInput').value
            };

            fetch('add_result.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(resultData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showSuccessNotification('Result added successfully!');
                    document.getElementById('resultForm').reset();
                    loadResults();
                } else {
                    alert('Error adding result: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error adding result');
            });
        });

        function deleteResult(resultId) {
            if (confirm('Are you sure you want to delete this result?')) {
                fetch('delete_result.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ id: resultId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showSuccessNotification('Result deleted successfully!');
                        loadResults();
                    } else {
                        alert('Error deleting result: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error deleting result');
                });
            }
        }

        // Load data on page load
        loadStudents();
        loadResults();
    </script>
</body>
</html>
