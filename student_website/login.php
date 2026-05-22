<?php
session_start();
require_once "db.php";

$roleConfig = [
    'admin' => [
        'title' => 'Admin Portal',
        'page_title' => 'Admin Login - Student Portal',
        'icon' => '👨‍💼',
        'tagline' => 'School administration & system control',
        'welcome' => 'Admin Sign In',
        'subtitle' => 'Manage students, teachers, fees, and school settings',
        'username_label' => 'Admin Username',
        'username_placeholder' => 'Enter admin username',
        'accent' => '#1a4d8c',
        'accent_hover' => '#153d6f',
        'panel_bg' => '#e8f0fa',
        'hint' => 'Default demo account: <strong>admin</strong> / <strong>admin123</strong>',
        'redirect' => 'admin.php',
    ],
    'teacher' => [
        'title' => 'Teacher Portal',
        'page_title' => 'Teacher Login - Student Portal',
        'icon' => '👩‍🏫',
        'tagline' => 'Classroom & academic management',
        'welcome' => 'Teacher Sign In',
        'subtitle' => 'Upload marks, manage subjects, and track student progress',
        'username_label' => 'Teacher Username',
        'username_placeholder' => 'Enter your teacher username',
        'accent' => '#0d6e63',
        'accent_hover' => '#0a554d',
        'panel_bg' => '#e6f5f3',
        'hint' => 'Use the username assigned by the school admin',
        'redirect' => 'teacher-dashboard.php',
    ],
    'student' => [
        'title' => 'Student Portal',
        'page_title' => 'Student Login - Student Portal',
        'icon' => '🎓',
        'tagline' => 'Your gateway to academic success',
        'welcome' => 'Student Sign In',
        'subtitle' => 'View results, subjects, fees, and learning resources',
        'username_label' => 'Student ID',
        'username_placeholder' => 'Enter your student ID',
        'accent' => '#2f55d4',
        'accent_hover' => '#2446b8',
        'panel_bg' => '#eaf1ff',
        'hint' => 'Use your <strong>Student ID</strong> and password from admissions',
        'redirect' => 'student_dashboard.php',
    ],
];

$validRoles = array_keys($roleConfig);
$role = $_GET['role'] ?? $_POST['role'] ?? 'student';
if (!in_array($role, $validRoles, true)) {
    $role = 'student';
}

$config = $roleConfig[$role];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $attemptRole = $_POST['role'] ?? $role;
    if (!in_array($attemptRole, $validRoles, true)) {
        $attemptRole = $role;
    }

    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } elseif ($attemptRole === 'admin') {
        $admin = db_fetch_one($conn, "SELECT password FROM admins WHERE username = ?", 's', ['admin']);
        if ($username === 'admin' && $admin && db_verify_password($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_role'] = 'admin';
            $_SESSION['username'] = 'admin';
            $_SESSION['login_time'] = time();
            header('Location: ' . $roleConfig['admin']['redirect']);
            exit();
        }
        $error = 'Invalid admin username or password.';
    } elseif ($attemptRole === 'teacher') {
        $teacher = db_fetch_one($conn, "SELECT * FROM teachers WHERE username = ?", 's', [$username]);
        if ($teacher && db_verify_password($password, $teacher['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_role'] = 'teacher';
            $_SESSION['teacher_id'] = $teacher['id'];
            $_SESSION['teacher_name'] = $teacher['teacher_name'];
            $_SESSION['username'] = $teacher['username'];
            $_SESSION['login_time'] = time();
            header('Location: ' . $roleConfig['teacher']['redirect']);
            exit();
        }
        $error = 'Invalid teacher username or password.';
    } else {
        $student = db_fetch_one($conn, "SELECT * FROM students WHERE student_id = ?", 's', [$username]);
        if ($student && db_verify_password($password, $student['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_role'] = 'student';
            $_SESSION['student_id'] = $student['student_id'];
            $_SESSION['student_name'] = $student['student_name'];
            $_SESSION['username'] = $student['student_id'];
            $_SESSION['login_time'] = time();
            header('Location: ' . $roleConfig['student']['redirect']);
            exit();
        }
        $error = 'Invalid student ID or password.';
    }
    $role = $attemptRole;
    $config = $roleConfig[$role];
}

$role = htmlspecialchars($role, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($config['page_title'], ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="assets/theme.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:Arial,Helvetica,sans-serif;}
        body{background:#f3f5fb;display:flex;justify-content:center;align-items:center;min-height:100vh;padding:20px;}
        .container{width:950px;max-width:100%;background:#fff;border-radius:18px;overflow:hidden;display:flex;box-shadow:0 10px 30px rgba(0,0,0,0.08);}
        .left-side{width:45%;background:<?php echo $config['panel_bg']; ?>;padding:40px 30px;display:flex;flex-direction:column;justify-content:space-between;align-items:center;text-align:center;}
        .logo{margin-top:20px;}
        .logo-icon{font-size:70px;margin-bottom:15px;}
        .logo h1{font-size:36px;color:#102048;margin-bottom:10px;}
        .logo p{color:#5d6785;font-size:17px;line-height:1.5;}
        .role-badge{display:inline-block;margin-top:18px;padding:8px 18px;border-radius:20px;background:<?php echo $config['accent']; ?>;color:#fff;font-size:14px;font-weight:bold;}
        .illustration{width:100%;max-width:220px;margin-top:30px;}
        .illustration img{width:100%;}
        .right-side{width:55%;padding:50px 45px;}
        .right-side h2{font-size:36px;color:#102048;margin-bottom:8px;text-align:center;}
        .subtitle{text-align:center;color:#666;margin-bottom:28px;font-size:15px;line-height:1.5;}
        .form-group{margin-bottom:22px;}
        .form-group label{display:block;margin-bottom:8px;font-size:15px;color:#222;font-weight:600;}
        .input-box{position:relative;}
        .input-box input{width:100%;padding:15px 15px 15px 45px;border:1px solid #ddd;border-radius:8px;font-size:15px;outline:none;}
        .input-box input:focus{border-color:<?php echo $config['accent']; ?>;}
        .icon{position:absolute;left:15px;top:50%;transform:translateY(-50%);color:#888;font-size:18px;}
        .error-message{color:#c0392b;text-align:center;margin-bottom:18px;font-size:14px;background:#fdecea;padding:12px;border-radius:8px;}
        .hint-box{background:#f8f9fa;border-left:4px solid <?php echo $config['accent']; ?>;padding:14px 16px;margin-bottom:22px;font-size:13px;color:#555;line-height:1.5;border-radius:0 8px 8px 0;}
        .forgot{text-align:right;margin-top:8px;}
        .forgot a{text-decoration:none;color:<?php echo $config['accent']; ?>;font-size:14px;}
        .login-btn{width:100%;background:<?php echo $config['accent']; ?>;color:#fff;border:none;padding:16px;border-radius:8px;font-size:18px;cursor:pointer;margin-top:18px;transition:0.3s;}
        .login-btn:hover{background:<?php echo $config['accent_hover']; ?>;}
        .role-switch{margin-top:28px;padding-top:22px;border-top:1px solid #eee;text-align:center;}
        .role-switch p{color:#666;font-size:14px;margin-bottom:12px;}
        .role-links{display:flex;flex-wrap:wrap;justify-content:center;gap:10px;}
        .role-links a{text-decoration:none;padding:8px 16px;border-radius:20px;font-size:13px;font-weight:600;border:2px solid #e0e0e0;color:#444;transition:0.2s;}
        .role-links a:hover{border-color:<?php echo $config['accent']; ?>;color:<?php echo $config['accent']; ?>;}
        .role-links a.active{background:<?php echo $config['accent']; ?>;border-color:<?php echo $config['accent']; ?>;color:#fff;}
        .back-home{text-align:center;margin-top:16px;}
        .back-home a{color:#666;font-size:14px;text-decoration:none;}
        .back-home a:hover{color:<?php echo $config['accent']; ?>;}
        @media(max-width:850px){.container{flex-direction:column;}.left-side,.right-side{width:100%;}.right-side{padding:35px 25px;}.logo h1{font-size:30px;}.right-side h2{font-size:30px;}}
    </style>
</head>
<body>
    <div class="container">
        <div class="left-side">
            <div class="logo">
                <div class="logo-icon"><?php echo $config['icon']; ?></div>
                <h1><?php echo htmlspecialchars($config['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
                <p><?php echo htmlspecialchars($config['tagline'], ENT_QUOTES, 'UTF-8'); ?></p>
                <span class="role-badge"><?php echo strtoupper($role); ?> LOGIN</span>
            </div>
            <div class="illustration">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="Portal">
            </div>
        </div>
        <div class="right-side">
            <h2><?php echo htmlspecialchars($config['welcome'], ENT_QUOTES, 'UTF-8'); ?></h2>
            <p class="subtitle"><?php echo htmlspecialchars($config['subtitle'], ENT_QUOTES, 'UTF-8'); ?></p>

            <?php if ($error): ?>
                <p class="error-message"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>

            <div class="hint-box"><?php echo $config['hint']; ?></div>

            <form method="POST">
                <input type="hidden" name="role" value="<?php echo $role; ?>">
                <div class="form-group">
                    <label><?php echo htmlspecialchars($config['username_label'], ENT_QUOTES, 'UTF-8'); ?></label>
                    <div class="input-box">
                        <span class="icon">👤</span>
                        <input type="text" name="username" placeholder="<?php echo htmlspecialchars($config['username_placeholder'], ENT_QUOTES, 'UTF-8'); ?>" required autocomplete="username">
                    </div>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <div class="input-box">
                        <span class="icon">🔒</span>
                        <input type="password" name="password" placeholder="Enter your password" required autocomplete="current-password">
                    </div>
                    <div class="forgot">
                        <a href="#">Forgot Password?</a>
                    </div>
                </div>
                <button type="submit" class="login-btn">Login as <?php echo ucfirst($role); ?></button>
            </form>

            <div class="role-switch">
                <p>Sign in as a different role:</p>
                <div class="role-links">
                    <a href="login.php?role=admin" class="<?php echo $role === 'admin' ? 'active' : ''; ?>">Admin</a>
                    <a href="login.php?role=teacher" class="<?php echo $role === 'teacher' ? 'active' : ''; ?>">Teacher</a>
                    <a href="login.php?role=student" class="<?php echo $role === 'student' ? 'active' : ''; ?>">Student</a>
                </div>
            </div>
            <div class="back-home">
                <a href="index.html">← Back to home</a>
            </div>
        </div>
    </div>
    <script src="assets/theme.js" defer></script>
</body>
</html>
