<?php
session_start();
include 'auth.php';
requireRole('student');
include 'check_fee_status.php';
denyStudentResultsAccess(false);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="assets/theme.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Results - Student Portal</title>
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
        .summary-cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:25px;
            margin-bottom:35px;
        }
        .summary-card{
            background:linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding:30px;
            border-radius:16px;
            text-align:center;
            box-shadow:0 4px 15px rgba(0,0,0,0.05);
            transition:all 0.3s ease;
        }
        .summary-card:hover{
            transform:translateY(-5px);
            box-shadow:0 8px 25px rgba(0,0,0,0.1);
        }
        .summary-card h3{
            font-size:15px;
            color:#555;
            margin-bottom:12px;
            font-weight:600;
            text-transform:uppercase;
            letter-spacing:0.5px;
        }
        .summary-card p{
            font-size:36px;
            font-weight:bold;
            background:linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip:text;
            background-clip:text;
            -webkit-text-fill-color:transparent;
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
        .term-filter{
            margin-bottom:25px;
            background:linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding:20px;
            border-radius:12px;
            display:inline-block;
        }
        .term-filter label{
            font-weight:600;
            color:#333;
            margin-right:15px;
        }
        .term-filter select{
            padding:12px 18px;
            border:2px solid #e0e0e0;
            border-radius:10px;
            font-size:15px;
            background:white;
            transition:all 0.3s ease;
        }
        .term-filter select:focus{
            outline:none;
            border-color:#667eea;
            box-shadow:0 0 0 3px rgba(102,126,234,0.1);
        }
        .download-btn{
            background:linear-gradient(135deg, #e17055, #d63031);
            color:white;
            border:none;
            padding:12px 24px;
            border-radius:10px;
            cursor:pointer;
            font-size:15px;
            font-weight:600;
            transition:all 0.3s ease;
            display:inline-flex;
            align-items:center;
            gap:10px;
            box-shadow:0 4px 15px rgba(225,112,85,0.3);
        }
        .download-btn:hover{
            transform:translateY(-2px);
            box-shadow:0 6px 20px rgba(225,112,85,0.4);
        }
        @media print{
            .sidebar, .term-filter{
                display:none !important;
            }
            .main{
                margin:0 !important;
                width:100% !important;
                padding:20px !important;
            }
            body{
                background:white !important;
            }
            .content{
                box-shadow:none !important;
                border:1px solid #ddd !important;
            }
            .download-btn{
                display:none !important;
            }
            .topbar{
                box-shadow:none !important;
                border-bottom:2px solid #333 !important;
            }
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
                <a href="student_dashboard.php">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="student_results.php" class="active">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>My Results</span>
                </a>
            </li>
            <li>
                <a href="#" data-permission="view_classes">
                    <i class="fa-solid fa-book-open"></i>
                    <span>Classes</span>
                </a>
            </li>
            <li>
                <a href="#" data-permission="view_subjects">
                    <i class="fa-solid fa-book"></i>
                    <span>Subjects</span>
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
            <h2>My Results</h2>
            <div class="student-profile">
                <button class="download-btn" onclick="downloadPDF()">
                    <i class="fa-solid fa-file-pdf"></i>
                    <span>Download PDF</span>
                </button>
                <span id="studentName">Student</span>
            </div>
        </div>

        <div class="content">
            <div class="summary-cards">
                <div class="summary-card">
                    <h3>Total Results</h3>
                    <p id="totalResults">0</p>
                </div>
                <div class="summary-card">
                    <h3>Average Marks</h3>
                    <p id="averageMarks">0</p>
                </div>
                <div class="summary-card">
                    <h3>Highest Grade</h3>
                    <p id="highestGrade">-</p>
                </div>
                <div class="summary-card">
                    <h3>Pass Rate</h3>
                    <p id="passRate">0%</p>
                </div>
            </div>

            <div class="term-filter">
                <label for="termFilter"><strong>Filter by Term:</strong></label>
                <select id="termFilter" onchange="loadResults()">
                    <option value="">All Terms</option>
                    <option value="Term 1">Term 1</option>
                    <option value="Term 2">Term 2</option>
                    <option value="Term 3">Term 3</option>
                </select>
            </div>

            <h3>Academic Results</h3>
            <table class="results-table">
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Term</th>
                        <th>Marks</th>
                        <th>Grade</th>
                        <th>Comments</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody id="resultsTableBody">
                    <!-- Results will be loaded here -->
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function getGradeClass(grade) {
            return 'grade-' + grade.toLowerCase();
        }

        function loadResults() {
            const termFilter = document.getElementById('termFilter').value;
            
            fetch('get_student_results.php')
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        console.error(data.error);
                        return;
                    }

                    let results = data.results;
                    
                    // Filter by term if selected
                    if (termFilter) {
                        results = results.filter(r => r.term === termFilter);
                    }

                    const tbody = document.getElementById('resultsTableBody');
                    tbody.innerHTML = '';
                    
                    let totalMarks = 0;
                    let passCount = 0;
                    let grades = [];

                    results.forEach(result => {
                        totalMarks += result.marks;
                        if (result.marks >= 60) passCount++;
                        grades.push(result.grade);

                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td><strong>${result.subject}</strong></td>
                            <td>${result.term}</td>
                            <td>${result.marks}</td>
                            <td><span class="${getGradeClass(result.grade)}">${result.grade}</span></td>
                            <td>${result.comments || '-'}</td>
                            <td>${new Date(result.created_at).toLocaleDateString()}</td>
                        `;
                        tbody.appendChild(row);
                    });

                    // Update summary cards
                    document.getElementById('totalResults').textContent = results.length;
                    
                    if (results.length > 0) {
                        const average = (totalMarks / results.length).toFixed(1);
                        document.getElementById('averageMarks').textContent = average;
                        
                        const gradeOrder = ['A', 'B', 'C', 'D', 'F'];
                        grades.sort((a, b) => gradeOrder.indexOf(a) - gradeOrder.indexOf(b));
                        document.getElementById('highestGrade').textContent = grades[0];
                        
                        const passRate = ((passCount / results.length) * 100).toFixed(0);
                        document.getElementById('passRate').textContent = passRate + '%';
                    } else {
                        document.getElementById('averageMarks').textContent = '0';
                        document.getElementById('highestGrade').textContent = '-';
                        document.getElementById('passRate').textContent = '0%';
                    }
                })
                .catch(error => console.error('Error loading results:', error));
        }

        // Load student name from session
        function loadStudentName() {
            fetch('get_student_info.php')
                .then(response => response.json())
                .then(data => {
                    if (data.student_name) {
                        document.getElementById('studentName').textContent = data.student_name;
                    }
                })
                .catch(error => console.error('Error loading student name:', error));
        }

        // Load results on page load
        loadResults();
        loadStudentName();

        // Download PDF function
        function downloadPDF() {
            window.print();
        }
    </script>
    <script src="assets/theme.js" defer></script>
</body>
</html>
