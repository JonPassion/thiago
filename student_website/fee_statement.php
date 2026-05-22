<?php
session_start();
include 'auth.php';
requireRole('student');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="assets/theme.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fee Statement - Student Portal</title>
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
        .content{
            background:rgba(255,255,255,0.95);
            backdrop-filter:blur(10px);
            padding:35px;
            border-radius:20px;
            box-shadow:0 8px 32px rgba(0,0,0,0.1);
        }
        .statement-header{
            text-align:center;
            margin-bottom:30px;
            padding-bottom:20px;
            border-bottom:2px solid #e0e0e0;
        }
        .statement-header h3{
            font-size:24px;
            color:#1a1a2e;
            margin-bottom:10px;
        }
        .statement-header p{
            color:#666;
            font-size:14px;
        }
        .student-info{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
            gap:20px;
            margin-bottom:30px;
            background:linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding:25px;
            border-radius:12px;
        }
        .info-item{
            display:flex;
            flex-direction:column;
        }
        .info-item label{
            font-size:13px;
            color:#666;
            margin-bottom:5px;
            font-weight:600;
            text-transform:uppercase;
            letter-spacing:0.5px;
        }
        .info-item span{
            font-size:18px;
            color:#1a1a2e;
            font-weight:bold;
        }
        .fee-summary{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
            gap:20px;
            margin-bottom:30px;
        }
        .summary-card{
            background:linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding:25px;
            border-radius:12px;
            text-align:center;
        }
        .summary-card h4{
            font-size:14px;
            color:#666;
            margin-bottom:10px;
            font-weight:600;
            text-transform:uppercase;
        }
        .summary-card p{
            font-size:28px;
            font-weight:bold;
            color:#1a1a2e;
        }
        .status-paid{color:#00b894;}
        .status-partial{color:#fdcb6e;}
        .status-unpaid{color:#d63031;}
        .payment-history{
            margin-top:30px;
        }
        .payment-history h4{
            font-size:20px;
            color:#1a1a2e;
            margin-bottom:20px;
        }
        .payment-table{
            width:100%;
            border-collapse:collapse;
            background:white;
            border-radius:12px;
            overflow:hidden;
            box-shadow:0 4px 15px rgba(0,0,0,0.05);
        }
        .payment-table th,
        .payment-table td{
            padding:15px;
            text-align:left;
            border-bottom:1px solid #f0f0f0;
        }
        .payment-table th{
            background:linear-gradient(135deg, #667eea, #764ba2);
            color:white;
            font-weight:600;
            font-size:14px;
            text-transform:uppercase;
            letter-spacing:0.5px;
        }
        .payment-table tr:hover{
            background:#f8f9fa;
        }
        .student-profile{
            display:flex;
            align-items:center;
            gap:16px;
            flex-wrap:wrap;
        }
        .student-profile-meta{
            text-align:right;
        }
        .student-profile-meta .name{
            display:block;
            font-weight:700;
            color:#1a1a2e;
            font-size:16px;
        }
        .student-profile-meta .id-line{
            display:block;
            font-size:13px;
            color:#666;
            margin-top:2px;
        }
        .student-profile-meta .id-line strong{
            color:#667eea;
        }
        .pdf-statement-date{
            font-size:13px;
            color:#888;
            margin-top:6px;
        }
        @media print{
            .sidebar, .topbar, .download-btn{
                display:none !important;
            }
            .main{
                margin:0 !important;
                width:100% !important;
                padding:0 !important;
            }
            body{
                background:white !important;
            }
            .content{
                box-shadow:none !important;
                border:none !important;
            }
        }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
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
                <a href="student_results.php">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>My Results</span>
                </a>
            </li>
            <li>
                <a href="fee_statement.php" class="active">
                    <i class="fa-solid fa-dollar-sign"></i>
                    <span>Fee Statement</span>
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
            <h2>Fee Statement</h2>
            <div class="student-profile">
                <div class="student-profile-meta">
                    <span class="name" id="topbarStudentName">Student</span>
                    <span class="id-line">ID: <strong id="topbarStudentId">—</strong></span>
                </div>
                <button type="button" class="download-btn" id="downloadPdfBtn" onclick="downloadPDF()" disabled>
                    <i class="fa-solid fa-file-pdf"></i>
                    <span>Download PDF</span>
                </button>
            </div>
        </div>

        <div class="content" id="pdfContent">
            <div class="statement-header">
                <h3>Official Fee Statement</h3>
                <p>Student Portal - Academic Year 2024</p>
                <p class="pdf-statement-date" id="statementGeneratedDate"></p>
            </div>

            <div class="student-info">
                <div class="info-item">
                    <label>Student ID</label>
                    <span id="studentId">-</span>
                </div>
                <div class="info-item">
                    <label>Student Name</label>
                    <span id="studentNameDisplay">-</span>
                </div>
                <div class="info-item">
                    <label>Fee Status</label>
                    <span id="feeStatus">-</span>
                </div>
            </div>

            <div class="fee-summary">
                <div class="summary-card">
                    <h4>Total Fees</h4>
                    <p id="totalFees">$0.00</p>
                </div>
                <div class="summary-card">
                    <h4>Fees Paid</h4>
                    <p id="feesPaid">$0.00</p>
                </div>
                <div class="summary-card">
                    <h4>Outstanding Balance</h4>
                    <p id="balance">$0.00</p>
                </div>
            </div>

            <div class="payment-history">
                <h4>Payment History</h4>
                <table class="payment-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Payment Method</th>
                            <th>Term</th>
                        </tr>
                    </thead>
                    <tbody id="paymentHistoryBody">
                        <!-- Payment history will be loaded here -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        let currentStudentId = '';
        let statementReady = false;

        function formatMoney(amount) {
            return '$' + Number(amount).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function setStudentIdentity(info) {
            if (!info || info.error) {
                return;
            }
            if (info.student_id) {
                currentStudentId = info.student_id;
                document.getElementById('studentId').textContent = info.student_id;
                document.getElementById('topbarStudentId').textContent = info.student_id;
            }
            if (info.student_name) {
                document.getElementById('studentNameDisplay').textContent = info.student_name;
                document.getElementById('topbarStudentName').textContent = info.student_name;
            }
        }

        function loadPaymentHistory() {
            return fetch('get_student_payments.php')
                .then(response => response.json())
                .then(data => {
                    const tbody = document.getElementById('paymentHistoryBody');
                    tbody.innerHTML = '';

                    if (data.error) {
                        tbody.innerHTML = '<tr><td colspan="4" style="text-align:center;">Unable to load payments</td></tr>';
                        return;
                    }

                    if (data.payments && data.payments.length > 0) {
                        data.payments.forEach(payment => {
                            const row = document.createElement('tr');
                            const payDate = payment.payment_date
                                ? new Date(payment.payment_date).toLocaleDateString()
                                : '—';
                            row.innerHTML = `
                                <td>${payDate}</td>
                                <td>${formatMoney(payment.amount)}</td>
                                <td>${payment.payment_method || '—'}</td>
                                <td>${payment.term || '—'}</td>
                            `;
                            tbody.appendChild(row);
                        });
                    } else {
                        tbody.innerHTML = '<tr><td colspan="4" style="text-align:center;">No payment history available</td></tr>';
                    }
                });
        }

        function loadFeeStatement() {
            document.getElementById('statementGeneratedDate').textContent =
                'Generated: ' + new Date().toLocaleString();

            Promise.all([
                fetch('get_student_fee_status.php').then(r => r.json()),
                fetch('get_student_info.php').then(r => r.json()),
                loadPaymentHistory()
            ])
                .then(([feeData, infoData]) => {
                    if (feeData.error) {
                        console.error(feeData.error);
                        return;
                    }

                    setStudentIdentity(infoData);

                    document.getElementById('totalFees').textContent = formatMoney(feeData.total_fees);
                    document.getElementById('feesPaid').textContent = formatMoney(feeData.fees_paid);
                    document.getElementById('balance').textContent = formatMoney(feeData.balance);

                    const feeStatus = document.getElementById('feeStatus');
                    const status = (feeData.fee_status || 'unpaid').toLowerCase();
                    feeStatus.textContent = status.toUpperCase();
                    feeStatus.className = 'status-' + status;

                    statementReady = true;
                    document.getElementById('downloadPdfBtn').disabled = false;
                })
                .catch(error => console.error('Error loading fee statement:', error));
        }

        function downloadPDF() {
            if (!statementReady) {
                alert('Please wait for the fee statement to finish loading.');
                return;
            }

            const element = document.getElementById('pdfContent');
            const btn = document.getElementById('downloadPdfBtn');
            const originalText = btn.innerHTML;

            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Generating…';

            const filename = 'fee-statement' + (currentStudentId ? '-' + currentStudentId : '') + '.pdf';

            const options = {
                margin: [12, 12, 12, 12],
                filename: filename,
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2, useCORS: true, logging: false },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
                pagebreak: { mode: ['avoid-all', 'css', 'legacy'] }
            };

            if (typeof html2pdf === 'undefined') {
                window.print();
                btn.disabled = false;
                btn.innerHTML = originalText;
                return;
            }

            html2pdf()
                .set(options)
                .from(element)
                .save()
                .then(() => {
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                })
                .catch(err => {
                    console.error('PDF generation failed:', err);
                    alert('Could not generate PDF. Opening print dialog instead — choose "Save as PDF".');
                    window.print();
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                });
        }

        loadFeeStatement();
    </script>
    <script src="assets/theme.js" defer></script>
</body>
</html>
