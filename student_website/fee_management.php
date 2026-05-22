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
    <title>Fee Management - Admin</title>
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
        .fee-cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
            gap:20px;
            margin-bottom:30px;
        }
        .fee-card{
            background:#f8f9fa;
            padding:20px;
            border-radius:10px;
            text-align:center;
        }
        .fee-card h3{
            font-size:24px;
            color:#081b4b;
            margin-bottom:10px;
        }
        .fee-card p{
            font-size:32px;
            font-weight:bold;
            color:#1d5cff;
        }
        .fee-table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }
        .fee-table th,
        .fee-table td{
            padding:15px;
            text-align:left;
            border-bottom:1px solid #ddd;
        }
        .fee-table th{
            background:#f8f9fa;
            font-weight:bold;
            color:#081b4b;
        }
        .status-paid{
            background:#d4f8df;
            color:#17b857;
            padding:5px 12px;
            border-radius:20px;
            font-size:14px;
        }
        .status-partial{
            background:#fff3cd;
            color:#856404;
            padding:5px 12px;
            border-radius:20px;
            font-size:14px;
        }
        .status-unpaid{
            background:#f8d4d4;
            color:#dc3545;
            padding:5px 12px;
            border-radius:20px;
            font-size:14px;
        }
        .action-btn{
            background:#1d5cff;
            color:white;
            border:none;
            padding:8px 16px;
            border-radius:6px;
            cursor:pointer;
            font-size:14px;
            margin-right:5px;
        }
        .action-btn:hover{
            background:#0a4db8;
        }
        .modal{
            display:none;
            position:fixed;
            top:0;
            left:0;
            width:100%;
            height:100%;
            background:rgba(0,0,0,0.6);
            z-index:1000;
            animation:fadeIn 0.3s ease;
        }
        @keyframes fadeIn{
            from{opacity:0;}
            to{opacity:1;}
        }
        .modal-content{
            background:white;
            padding:40px;
            border-radius:20px;
            width:500px;
            max-width:90%;
            margin:100px auto;
            box-shadow:0 20px 60px rgba(0,0,0,0.3);
            animation:slideUp 0.3s ease;
        }
        @keyframes slideUp{
            from{transform:translateY(-50px); opacity:0;}
            to{transform:translateY(0); opacity:1;}
        }
        .modal-content h3{
            margin-bottom:25px;
            color:#081b4b;
            font-size:24px;
            font-weight:bold;
            text-align:center;
        }
        .form-group{
            margin-bottom:20px;
        }
        .form-group label{
            display:block;
            margin-bottom:8px;
            font-weight:600;
            color:#333;
            font-size:14px;
        }
        .form-group input,
        .form-group select{
            width:100%;
            padding:14px 16px;
            border:2px solid #e0e0e0;
            border-radius:10px;
            font-size:16px;
            transition:all 0.3s ease;
            background:#f8f9fa;
        }
        .form-group input:focus,
        .form-group select:focus{
            outline:none;
            border-color:#1d5cff;
            background:white;
            box-shadow:0 0 0 3px rgba(29,92,255,0.1);
        }
        .form-group input[readonly]{
            background:#e9ecef;
            color:#6c757d;
        }
        .modal-buttons{
            display:flex;
            gap:15px;
            margin-top:30px;
        }
        .modal-buttons button{
            flex:1;
            padding:14px 24px;
            border:none;
            border-radius:10px;
            cursor:pointer;
            font-size:16px;
            font-weight:600;
            transition:all 0.3s ease;
        }
        .save-btn{
            background:linear-gradient(135deg, #1d5cff, #0a4db8);
            color:white;
        }
        .save-btn:hover{
            transform:translateY(-2px);
            box-shadow:0 8px 20px rgba(29,92,255,0.3);
        }
        .cancel-btn{
            background:linear-gradient(135deg, #6c757d, #5a6268);
            color:white;
        }
        .cancel-btn:hover{
            transform:translateY(-2px);
            box-shadow:0 8px 20px rgba(108,117,125,0.3);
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
                <a href="fee_management.php" class="active">
                    <i class="fa-solid fa-dollar-sign"></i>
                    <span>Fee Management</span>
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
            <h2>Fee Management</h2>
            <div class="admin-profile">
                <span>Admin</span>
            </div>
        </div>

        <div class="content">
            <div class="fee-cards">
                <div class="fee-card">
                    <h3>Total Students</h3>
                    <p id="totalStudents">0</p>
                </div>
                <div class="fee-card">
                    <h3>Fully Paid</h3>
                    <p id="fullyPaid">0</p>
                </div>
                <div class="fee-card">
                    <h3>Partial Payment</h3>
                    <p id="partialPayment">0</p>
                </div>
                <div class="fee-card">
                    <h3>Unpaid</h3>
                    <p id="unpaid">0</p>
                </div>
            </div>

            <h3>Student Fee Status</h3>
            <table class="fee-table">
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Total Fees</th>
                        <th>Fees Paid</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="feeTableBody">
                    <!-- Student fee data will be loaded here -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Payment Modal -->
    <div id="paymentModal" class="modal">
        <div class="modal-content">
            <h3>Record Payment</h3>
            <form id="paymentForm">
                <input type="hidden" id="paymentStudentId">
                <div class="form-group">
                    <label>Student Name:</label>
                    <input type="text" id="paymentStudentName" readonly>
                </div>
                <div class="form-group">
                    <label>Current Balance:</label>
                    <input type="text" id="paymentBalance" readonly>
                </div>
                <div class="form-group">
                    <label>Payment Amount:</label>
                    <input type="number" id="paymentAmount" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Payment Method:</label>
                    <select id="paymentMethod">
                        <option value="cash">Cash</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="mobile_money">Mobile Money</option>
                        <option value="card">Card</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Term:</label>
                    <select id="paymentTerm">
                        <option value="Term 1">Term 1</option>
                        <option value="Term 2">Term 2</option>
                        <option value="Term 3">Term 3</option>
                    </select>
                </div>
                <div class="modal-buttons">
                    <button type="button" class="cancel-btn" onclick="closePaymentModal()">Cancel</button>
                    <button type="submit" class="save-btn">Record Payment</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Set Fee Modal -->
    <div id="setFeeModal" class="modal">
        <div class="modal-content">
            <h3>Set Student Fee Amount</h3>
            <form id="setFeeForm">
                <input type="hidden" id="setFeeStudentId">
                <div class="form-group">
                    <label>Student Name:</label>
                    <input type="text" id="setFeeStudentName" readonly>
                </div>
                <div class="form-group">
                    <label>Current Fee Amount:</label>
                    <input type="text" id="currentFeeAmount" readonly>
                </div>
                <div class="form-group">
                    <label>New Fee Amount:</label>
                    <input type="number" id="newFeeAmount" step="0.01" required>
                </div>
                <div class="modal-buttons">
                    <button type="button" class="cancel-btn" onclick="closeSetFeeModal()">Cancel</button>
                    <button type="submit" class="save-btn">Set Fee Amount</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function loadFeeData() {
            fetch('get_fee_data.php')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('totalStudents').textContent = data.total_students;
                    document.getElementById('fullyPaid').textContent = data.fully_paid;
                    document.getElementById('partialPayment').textContent = data.partial_payment;
                    document.getElementById('unpaid').textContent = data.unpaid;

                    const tbody = document.getElementById('feeTableBody');
                    tbody.innerHTML = '';
                    
                    data.students.forEach(student => {
                        const statusClass = student.fee_status === 'paid' ? 'status-paid' : 
                                          student.fee_status === 'partial' ? 'status-partial' : 'status-unpaid';
                        
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${student.student_id}</td>
                            <td>${student.student_name}</td>
                            <td>$${parseFloat(student.total_fees).toFixed(2)}</td>
                            <td>$${parseFloat(student.fees_paid).toFixed(2)}</td>
                            <td>$${parseFloat(student.total_fees - student.fees_paid).toFixed(2)}</td>
                            <td><span class="${statusClass}">${student.fee_status.toUpperCase()}</span></td>
                            <td>
                                <button class="action-btn" onclick="openPaymentModal('${student.student_id}', '${student.student_name}', ${student.total_fees - student.fees_paid})">
                                    <i class="fa-solid fa-dollar-sign"></i> Pay
                                </button>
                                <button class="action-btn" onclick="setFeeAmount('${student.student_id}', '${student.student_name}', ${student.total_fees})">
                                    <i class="fa-solid fa-edit"></i> Set Fee
                                </button>
                            </td>
                        `;
                        tbody.appendChild(row);
                    });
                })
                .catch(error => console.error('Error loading fee data:', error));
        }

        function openPaymentModal(studentId, studentName, balance) {
            document.getElementById('paymentStudentId').value = studentId;
            document.getElementById('paymentStudentName').value = studentName;
            document.getElementById('paymentBalance').value = '$' + balance.toFixed(2);
            document.getElementById('paymentModal').style.display = 'block';
        }

        function closePaymentModal() {
            document.getElementById('paymentModal').style.display = 'none';
            document.getElementById('paymentForm').reset();
        }

        function openSetFeeModal(studentId, studentName, currentFee) {
            document.getElementById('setFeeStudentId').value = studentId;
            document.getElementById('setFeeStudentName').value = studentName;
            document.getElementById('currentFeeAmount').value = '$' + currentFee.toFixed(2);
            document.getElementById('setFeeModal').style.display = 'block';
        }

        function closeSetFeeModal() {
            document.getElementById('setFeeModal').style.display = 'none';
            document.getElementById('setFeeForm').reset();
        }

        document.getElementById('paymentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const paymentData = {
                student_id: document.getElementById('paymentStudentId').value,
                amount: document.getElementById('paymentAmount').value,
                payment_method: document.getElementById('paymentMethod').value,
                term: document.getElementById('paymentTerm').value
            };

            fetch('record_payment.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(paymentData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Payment recorded successfully');
                    closePaymentModal();
                    loadFeeData();
                } else {
                    alert('Error recording payment: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error recording payment');
            });
        });

        function setFeeAmount(studentId, studentName, currentFee) {
            openSetFeeModal(studentId, studentName, currentFee);
        }

        document.getElementById('setFeeForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const feeData = {
                student_id: document.getElementById('setFeeStudentId').value,
                total_fees: document.getElementById('newFeeAmount').value
            };

            fetch('set_student_fee.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(feeData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Fee amount set successfully');
                    closeSetFeeModal();
                    loadFeeData();
                } else {
                    alert('Error setting fee amount: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error setting fee amount');
            });
        });

        // Load fee data on page load
        loadFeeData();
    </script>
    <script src="assets/theme.js" defer></script>
</body>
</html>
