<?php
session_start();
require_once "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = "Please enter both username and password.";
    } else {
        if ($username === 'admin') {
            $admin = db_fetch_one($conn, "SELECT password FROM admins WHERE username = ?", 's', ['admin']);
            if ($admin && db_verify_password($password, $admin['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_role'] = 'admin';
                $_SESSION['username'] = 'admin';
                $_SESSION['login_time'] = time();
                header("Location: admin.php");
                exit();
            }
            $error = "Invalid username or password";
        } else {
            $teacher = db_fetch_one(
                $conn,
                "SELECT * FROM teachers WHERE username = ?",
                's',
                [$username]
            );
            if ($teacher && db_verify_password($password, $teacher['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_role'] = 'teacher';
                $_SESSION['teacher_id'] = $teacher['id'];
                $_SESSION['teacher_name'] = $teacher['teacher_name'];
                $_SESSION['username'] = $teacher['username'];
                $_SESSION['login_time'] = time();
                header("Location: teacher-dashboard.php");
                exit();
            }

            $student = db_fetch_one(
                $conn,
                "SELECT * FROM students WHERE student_id = ?",
                's',
                [$username]
            );
            if ($student && db_verify_password($password, $student['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_role'] = 'student';
                $_SESSION['student_id'] = $student['student_id'];
                $_SESSION['student_name'] = $student['student_name'];
                $_SESSION['username'] = $student['student_id'];
                $_SESSION['login_time'] = time();
                header("Location: student_dashboard.php");
                exit();
            }

            $error = "Invalid username or password";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal Login</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:Arial, sans-serif;}
        body{background:#f3f5fb;display:flex;justify-content:center;align-items:center;min-height:100vh;padding:20px;}
        .container{width:950px;max-width:100%;background:#fff;border-radius:18px;overflow:hidden;display:flex;box-shadow:0 10px 30px rgba(0,0,0,0.08);}
        .left-side{width:45%;background:#eaf1ff;padding:40px 30px;display:flex;flex-direction:column;justify-content:space-between;align-items:center;text-align:center;}
        .logo{margin-top:20px;}
        .logo-icon{font-size:70px;color:#2f55d4;margin-bottom:15px;}
        .logo h1{font-size:42px;color:#102048;margin-bottom:10px;}
        .logo p{color:#5d6785;font-size:18px;}
        .illustration{width:100%;margin-top:30px;}
        .illustration img{width:100%;}
        .right-side{width:55%;padding:60px 50px;}
        .right-side h2{font-size:42px;color:#102048;margin-bottom:10px;text-align:center;}
        .subtitle{text-align:center;color:#666;margin-bottom:40px;font-size:16px;}
        .form-group{margin-bottom:25px;}
        .form-group label{display:block;margin-bottom:10px;font-size:15px;color:#222;font-weight:600;}
        .input-box{position:relative;}
        .input-box input{width:100%;padding:16px 15px 16px 45px;border:1px solid #ddd;border-radius:8px;font-size:15px;outline:none;}
        .input-box input:focus{border-color:#2f55d4;}
        .icon{position:absolute;left:15px;top:50%;transform:translateY(-50%);color:#888;font-size:18px;}
        .error-message{color:red;text-align:center;margin-bottom:20px;font-size:14px;}
        .forgot{text-align:right;margin-top:10px;}
        .forgot a{text-decoration:none;color:#2f55d4;font-size:14px;}
        .login-btn{width:100%;background:#2f55d4;color:#fff;border:none;padding:16px;border-radius:8px;font-size:18px;cursor:pointer;margin-top:25px;transition:0.3s;}
        .login-btn:hover{background:#2446b8;}
        .signup{text-align:center;margin-top:35px;color:#444;font-size:15px;}
        .signup a{color:#2f55d4;text-decoration:none;font-weight:bold;}
        @media(max-width:850px){.container{flex-direction:column;}.left-side,.right-side{width:100%;}.right-side{padding:40px 25px;}.logo h1{font-size:34px;}.right-side h2{font-size:34px;}}
    </style>
</head>
<body>
    <div class="container">
        <div class="left-side">
            <div class="logo">
                <div class="logo-icon">🎓</div>
                <h1>Student Portal</h1>
                <p>Your gateway to academic success</p>
            </div>
            <div class="illustration">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="Student Image">
            </div>
        </div>
        <div class="right-side">
            <h2>Welcome Back!</h2>
            <p class="subtitle">Login to access your dashboard</p>
            <?php if ($error): ?>
                <p class="error-message"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Email / Username</label>
                    <div class="input-box">
                        <span class="icon">👤</span>
                        <input type="text" name="username" placeholder="Enter your email or username" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <div class="input-box">
                        <span class="icon">🔒</span>
                        <input type="password" name="password" placeholder="Enter your password" required>
                    </div>
                    <div class="forgot">
                        <a href="#">Forgot Password?</a>
                    </div>
                </div>
                <button type="submit" class="login-btn">Login</button>
            </form>
            <div class="signup">
                Don't have an account?
                <a href="#">Sign up</a>
            </div>
        </div>
    </div>
</body>
</html>
