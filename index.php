<?php
require_once 'database/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ScholarSync Nexus | Intelligent Student Management</title>
    <link rel="stylesheet" href="style.css">
    <script src="theme.js"></script>
    <style>
        body {
            overflow-x: hidden;
            background: var(--gray-50);
        }
        
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 1;
            padding: 2rem 1rem;
        }

        .blob {
            position: absolute;
            width: 600px;
            height: 600px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border-radius: 50%;
            filter: blur(120px);
            opacity: 0.1;
            z-index: -1;
            animation: move 25s infinite alternate ease-in-out;
        }

        @keyframes move {
            0% { transform: translate(-15%, -15%) scale(1); }
            100% { transform: translate(15%, 15%) scale(1.2); }
        }

        .hero-content {
            text-align: center;
            max-width: 900px;
            width: 100%;
        }

        .hero-logo-wrapper {
            font-size: 5rem;
            margin-bottom: 2rem;
            display: inline-block;
            filter: drop-shadow(0 0 20px var(--primary-glow));
            animation: pulse-glow 4s infinite;
            border-radius: 50%;
        }

        .hero-title {
            font-size: clamp(3rem, 10vw, 5.5rem);
            font-weight: 900;
            letter-spacing: -0.05em;
            line-height: 1;
            margin-bottom: 2rem;
        }

        .hero-subtitle {
            font-size: clamp(1rem, 4vw, 1.4rem);
            color: var(--gray-500);
            margin-bottom: 4rem;
            max-width: 650px;
            margin-left: auto;
            margin-right: auto;
            font-weight: 500;
        }

        .login-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2.5rem;
            max-width: 850px;
            margin: 0 auto;
        }

        .option-card {
            padding: 3.5rem 2rem;
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-xl);
            text-decoration: none;
            color: var(--gray-900);
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1.5rem;
            box-shadow: var(--shadow-lg);
        }

        .option-card:hover {
            transform: translateY(-15px);
            border-color: var(--primary);
            box-shadow: var(--shadow-xl);
        }

        .option-icon {
            font-size: 4rem;
            transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .option-card:hover .option-icon {
            transform: scale(1.2) rotate(5deg);
        }

        .option-title {
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .option-desc {
            font-size: 1rem;
            color: var(--gray-500);
            text-align: center;
            line-height: 1.5;
        }

        .nav-controls {
            position: fixed;
            top: 2rem;
            right: 2rem;
            z-index: 100;
        }

        @media (max-width: 768px) {
            .hero-title { margin-bottom: 1.5rem; }
            .hero-subtitle { margin-bottom: 3rem; }
            .login-options { gap: 1.5rem; }
            .option-card { padding: 2.5rem 1.5rem; }
        }
    </style>
</head>
<body>
    <div class="nav-controls">
        <button id="theme-toggle" class="btn btn-secondary" style="border-radius: 50%; width: 50px; height: 50px; padding: 0;">
            <span id="theme-icon">🌙</span>
        </button>
    </div>

    <div class="blob" style="top: -10%; left: -10%;"></div>
    <div class="blob" style="bottom: -10%; right: -10%; background: linear-gradient(135deg, var(--secondary) 0%, var(--info) 100%);"></div>

    <section class="hero">
        <div class="hero-content animate-up">
            <div class="hero-logo-wrapper">🌌</div>
            <h1 class="hero-title">
                <span class="text-gradient">ScholarSync</span><br>
                <span style="color: var(--gray-900)">Nexus</span>
            </h1>
            <p class="hero-subtitle">The next-generation academic operating system for institutions that value precision, insights, and growth.</p>
            
            <div class="login-options">
                <a href="admin/admin_login.php" class="option-card">
                    <div class="option-icon">👨‍💼</div>
                    <div class="option-title">Admin Console</div>
                    <p class="option-desc">Manage institutional records, faculty, and academic assets with absolute authority.</p>
                    <div class="btn btn-primary btn-sm btn-block-mobile">Access Authority</div>
                </a>

                <a href="student/student_login.php" class="option-card">
                    <div class="option-icon">🎓</div>
                    <div class="option-title">Student Portal</div>
                    <p class="option-desc">View your grades, track attendance, and access your study vault anytime, anywhere.</p>
                    <div class="btn btn-success btn-sm btn-block-mobile">Enter Workspace</div>
                </a>
            </div>
        </div>
    </section>

    <footer style="padding: 4rem 2rem; text-align: center; color: var(--gray-400); font-size: 0.9rem; font-weight: 500;">
        &copy; <?php echo date('Y'); ?> ScholarSync Nexus. Designed for Academic Excellence.
    </footer>
</body>
</html>

