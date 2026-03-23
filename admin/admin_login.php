<?php
require_once '../database/db.php';

if (is_admin_logged_in()) {
    redirect('admin_dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        die('CSRF token validation failed');
    }
    
    $username = sanitize_input($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = "Please fill in all fields";
    } else {
        $stmt = $conn->prepare("SELECT admin_id, username, password, full_name, email FROM admins WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $admin = $result->fetch_assoc();
            if (verify_password($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['admin_id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_name'] = $admin['full_name'];
                $_SESSION['admin_email'] = $admin['email'];
                
                $update_stmt = $conn->prepare("UPDATE admins SET last_login = NOW() WHERE admin_id = ?");
                $update_stmt->bind_param("i", $admin['admin_id']);
                $update_stmt->execute();
                
                log_activity('Admin', $admin['admin_id'], 'Login', 'Admin logged in successfully');
                
                session_regenerate_id(true);
                redirect('admin_dashboard.php');
            } else {
                $error = "Invalid credentials";
            }
        } else {
            $error = "Invalid credentials";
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
    <title>Admin Login | ScholarSync Nexus</title>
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
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.1;
            z-index: -1;
            animation: move 20s infinite alternate;
        }

        .login-card {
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
            filter: drop-shadow(0 10px 15px var(--primary-glow));
        }

        .login-body {
            padding: 0 2.5rem 3.5rem;
        }
    </style>
</head>
<body>
    <div class="blob" style="top: -10%; left: -10%;"></div>
    <div class="blob" style="bottom: -10%; right: -10%; background: linear-gradient(135deg, var(--secondary) 0%, var(--info) 100%);"></div>

    <div class="login-container animate-up">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">👨‍💼</div>
                <h2 class="text-gradient">ScholarSync Admin</h2>
                <p>Authorized Personnel Access Only</p>
            </div>
            <div class="login-body">
                <?php if ($error): ?>
                    <div class="badge badge-danger" style="display: flex; width: 100%; margin-bottom: 2rem; padding: 1rem; border-radius: var(--radius-md); text-transform: none; font-size: 0.9rem;">
                        <span style="margin-right: 0.5rem;">⚠️</span> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    <div class="form-group">
                        <label>Identity / Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Enter admin username" required autofocus>
                    </div>
                    <div class="form-group">
                        <label>Access Key</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block" style="padding: 1.1rem;">Initiate Secure Session</button>
                    
                    <div style="text-align: center; margin-top: 2.5rem;">
                        <a href="../index.php" class="btn btn-secondary btn-sm" style="background: transparent; border: 1px solid var(--gray-200);">
                            ← Exit to Terminal
                        </a>
                    </div>
                </form>
            </div>
            <div style="padding: 1.5rem; background: var(--gray-100); text-align: center; border-top: 1px solid var(--gray-200);">
                <p style="font-size: 0.8rem; color: var(--gray-500); font-weight: 600;">
                    DEBUG MODE: <span style="color: var(--primary);">admin / admin123</span>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
