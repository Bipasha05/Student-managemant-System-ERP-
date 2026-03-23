<?php
require_once 'database/db.php';

if (!is_student_logged_in()) {
    redirect('student/student_login.php');
}

$student_id = $_SESSION['student_id'];
// Get student class to filter resources
$student = $conn->query("SELECT class FROM students WHERE student_id = $student_id")->fetch_assoc();
$class = $student['class'];

// Fetch resources for this student's class
$resources = $conn->query("SELECT r.*, s.subject_name 
                          FROM study_resources r 
                          LEFT JOIN subjects s ON r.subject_id = s.subject_id 
                          WHERE r.target_class = '$class' 
                          ORDER BY r.uploaded_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Study Vault | ScholarSync Nexus</title>
    <link rel="stylesheet" href="style.css">
    <script src="theme.js"></script>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-content">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div id="hamburger" class="hamburger">
                    <span></span><span></span><span></span>
                </div>
                <a href="student/student_dashboard.php" class="navbar-brand">
                    <span style="background: var(--primary); color: white; padding: 0.2rem 0.6rem; border-radius: 8px; margin-right: 0.5rem; font-weight: 900;">SSN</span> ScholarSync Nexus
                </a>
            </div>
            <div class="navbar-menu">
                <button id="theme-toggle" class="btn btn-secondary btn-sm" style="padding: 0.5rem; border-radius: 12px; min-width: 40px; margin-left: 1rem;">
                    <span id="theme-icon">🌙</span>
                </button>
                <div style="margin-left: 1rem; padding-left: 1rem; border-left: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center; gap: 1rem;">
                    <span style="color: white; font-size: 0.85rem; font-weight: 500;">Student Portal</span>
                    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div id="sidebar-overlay" class="sidebar-overlay"></div>
    <div id="sidebar" class="sidebar">
        <div class="sidebar-header" style="border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 1.5rem; margin-bottom: 2rem;">
            <div>
                <h2 style="color: white; margin: 0; font-size: 1.2rem; letter-spacing: 0.1em; text-transform: uppercase;">ScholarSync Portal</h2>
                <span style="color: var(--primary); font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em;">Personalized Workspace</span>
            </div>
            <div id="close-sidebar" style="cursor: pointer; font-size: 1.5rem; color: rgba(255,255,255,0.5);">&times;</div>
        </div>
        <div class="sidebar-menu">
            <a href="student/student_dashboard.php" class="sidebar-item"><span class="sidebar-icon">📊</span> Dashboard</a>
            <a href="study_vault.php" class="sidebar-item active"><span class="sidebar-icon">📚</span> Study Vault</a>
            <a href="student/student_profile.php" class="sidebar-item"><span class="sidebar-icon">👤</span> My Profile</a>
            <a href="messages.php" class="sidebar-item"><span class="sidebar-icon">✉️</span> Messages</a>
            <div style="margin-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1rem;">
                <a href="logout.php" class="sidebar-item" style="color: var(--danger);"><span class="sidebar-icon">🚪</span> Logout</a>
            </div>
        </div>
    </div>

    <div class="container animate-up">
        <header style="margin-bottom: 3.5rem;">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 1.5rem;">
                <div>
                    <h1 class="text-gradient" style="font-size: clamp(2.5rem, 6vw, 4rem); font-weight: 900; letter-spacing: -0.05em; line-height: 1;">Study Vault</h1>
                    <p style="color: var(--gray-500); font-size: 1.1rem; margin-top: 1rem; font-weight: 500;">Access your curriculum resources, notes, and academic assets.</p>
                </div>
                <div class="glass-card" style="padding: 1rem 1.5rem; display: flex; align-items: center; gap: 1rem;">
                    <div style="font-size: 1.5rem;">📚</div>
                    <div>
                        <div style="font-size: 0.75rem; font-weight: 800; color: var(--gray-400); text-transform: uppercase;">Enrollment</div>
                        <div style="font-weight: 800; color: var(--gray-900);">Grade <?php echo $class; ?> Nexus</div>
                    </div>
                </div>
            </div>
        </header>

        <?php if ($resources->num_rows > 0): ?>
            <div class="dashboard-grid">
                <?php while ($r = $resources->fetch_assoc()): 
                    $icon = match($r['file_type']) {
                        'pdf' => '📕',
                        'doc', 'docx' => '📘',
                        'ppt', 'pptx' => '📙',
                        'jpg', 'png' => '🖼️',
                        'zip' => '📦',
                        default => '📄'
                    };
                ?>
                    <div class="card" style="display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem;">
                                <div style="font-size: 2.5rem;"><?php echo $icon; ?></div>
                                <span class="badge badge-primary"><?php echo strtoupper($r['file_type']); ?></span>
                            </div>
                            <h3 style="font-weight: 800; font-size: 1.25rem; color: var(--gray-900); margin-bottom: 0.5rem;"><?php echo htmlspecialchars($r['title']); ?></h3>
                            <p style="color: var(--gray-500); font-size: 0.9rem; line-height: 1.5; margin-bottom: 1.5rem;">
                                <?php echo htmlspecialchars($r['description'] ?: 'No description provided for this resource.'); ?>
                            </p>
                        </div>
                        
                        <div style="border-top: 1px solid var(--gray-100); pt-1.5; display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <div style="font-size: 0.7rem; font-weight: 800; color: var(--gray-400); text-transform: uppercase;">Subject</div>
                                <div style="font-weight: 700; color: var(--primary); font-size: 0.9rem;"><?php echo htmlspecialchars($r['subject_name']); ?></div>
                            </div>
                            <a href="<?php echo $r['file_path']; ?>" target="_blank" class="btn btn-primary btn-sm" style="padding: 0.6rem 1rem;">Download</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="card" style="text-align: center; padding: 6rem; background: var(--gray-100); border: none;">
                <div style="font-size: 5rem; margin-bottom: 2rem;">📭</div>
                <h2 style="font-weight: 900; color: var(--gray-900);">The Vault is Currently Quiet</h2>
                <p style="color: var(--gray-500); font-weight: 500; max-width: 500px; margin: 1rem auto;">It looks like no resources have been deployed for Grade <?php echo $class; ?> yet. Check back soon for updates!</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
