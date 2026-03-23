<?php
require_once '../database/db.php';

if (is_student_logged_in()) {
    redirect('student_dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $roll_number = sanitize_input($_POST['roll_number']);
    $password = $_POST['password'];
    
    if (empty($roll_number) || empty($password)) {
        $error = "Please fill in all fields";
    } else {
        $stmt = $conn->prepare("SELECT student_id, roll_number, password, full_name, email, class, section, status FROM students WHERE roll_number = ?");
        $stmt->bind_param("s", $roll_number);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $student = $result->fetch_assoc();
            if ($student['status'] != 'Active') {
                $error = "Account is inactive";
            } elseif (verify_password($password, $student['password'])) {
                $_SESSION['student_id'] = $student['student_id'];
                $_SESSION['student_roll'] = $student['roll_number'];
                $_SESSION['student_name'] = $student['full_name'];
                $_SESSION['student_email'] = $student['email'];
                $_SESSION['student_class'] = $student['class'];
                $_SESSION['student_section'] = $student['section'];
                
                $update_stmt = $conn->prepare("UPDATE students SET last_login = NOW() WHERE student_id = ?");
                $update_stmt->bind_param("i", $student['student_id']);
                $update_stmt->execute();
                
                session_regenerate_id(true);
                redirect('student_dashboard.php');
            } else {
                $error = "Invalid roll number or password";
            }
        } else {
            $error = "Invalid roll number or password";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal Login | ScholarSync Nexus</title>
    <link rel="stylesheet" href="../style.css">
    <script src="../theme.js"></script>
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: var(--gray-50);
            overflow: hidden;
            position: relative;
        }
        
        .blob {
            position: absolute;
            width: 500px;
            height: 500px;
            background: linear-gradient(135deg, var(--success) 0%, var(--info) 100%);
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.1;
            z-index: -1;
            animation: move 20s infinite alternate;
        }

        .login-card {
            width: 100%;
            max-width: 450px;
            background: var(--white);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-xl);
            border: 1px solid var(--gray-200);
            overflow: hidden;
            position: relative;
            z-index: 10;
        }

        [data-theme="dark"] .login-card {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(20px);
            border-color: rgba(255, 255, 255, 0.1);
        }

        .login-header {
            padding: 3.5rem 2.5rem 2rem;
            text-align: center;
            background: linear-gradient(to bottom, var(--gray-50), transparent);
        }

        .login-logo {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            display: inline-block;
            filter: drop-shadow(0 10px 15px rgba(16, 185, 129, 0.3));
        }

        .login-body {
            padding: 0 2.5rem 3.5rem;
        }

        .login-header h2 {
            font-size: 1.8rem;
            font-weight: 900;
            letter-spacing: -0.04em;
            color: var(--gray-900);
            margin-bottom: 0.5rem;
        }

        .login-header p {
            color: var(--gray-500);
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="blob" style="top: -10%; left: -10%;"></div>
    <div class="blob" style="bottom: -10%; right: -10%; background: linear-gradient(135deg, var(--info) 0%, var(--primary) 100%);"></div>

    <div class="login-container animate-up">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">🎓</div>
                <h2 class="text-gradient">Student Portal</h2>
                <p>Welcome to ScholarSync Nexus</p>
            </div>
            <div class="login-body">
                <?php if ($error): ?>
                    <div class="badge badge-danger" style="display: flex; width: 100%; margin-bottom: 2rem; padding: 1rem; border-radius: var(--radius-md); text-transform: none; font-size: 0.9rem;">
                        <span style="margin-right: 0.5rem;">⚠️</span> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="form-group">
                        <label>Roll Number</label>
                        <input type="text" name="roll_number" class="form-control" placeholder="e.g., STU001" required autofocus>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-success btn-block" style="padding: 1.1rem;">Enter Academic Workspace</button>
                    
                    <div style="text-align: center; margin-top: 2.5rem;">
                        <a href="../index.php" class="btn btn-secondary btn-sm" style="background: transparent; border: 1px solid var(--gray-200);">
                            ← Exit to Terminal
                        </a>
                    </div>
                </form>
            </div>
            <div style="padding: 1.5rem; background: var(--gray-100); text-align: center; border-top: 1px solid var(--gray-200);">
                <p style="font-size: 0.8rem; color: var(--gray-500); font-weight: 600;">
                    STUDENT ACCESS: <span style="color: var(--success);">STU001 / student123</span>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
