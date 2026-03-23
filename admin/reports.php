<?php
require_once '../database/db.php';

if (!is_admin_logged_in()) {
    redirect('admin_login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Admin Dashboard</title>
    <link rel="stylesheet" href="../style.css">
    <script src="../theme.js"></script>
</head>
<body class="hero-animate">
    <div style="position: fixed; top: -150px; left: -150px; width: 600px; height: 600px; background: radial-gradient(circle, var(--primary) 0%, transparent 70%); border-radius: 50%; filter: blur(120px); opacity: 0.1; z-index: -1; pointer-events: none;"></div>
    <div style="position: fixed; bottom: -150px; right: -150px; width: 600px; height: 600px; background: radial-gradient(circle, var(--secondary) 0%, transparent 70%); border-radius: 50%; filter: blur(120px); opacity: 0.1; z-index: -1; pointer-events: none;"></div>
    
    <nav class="navbar">
        <div class="navbar-content">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div id="hamburger" class="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                <a href="admin_dashboard.php" class="navbar-brand">
                    <span style="background: var(--primary); color: white; padding: 0.2rem 0.6rem; border-radius: 8px; margin-right: 0.5rem; font-weight: 900;">SSN</span> ScholarSync Nexus
                </a>
            </div>
            <div class="navbar-menu">
                <button id="theme-toggle" class="btn btn-secondary btn-sm" style="padding: 0.5rem; border-radius: 12px; min-width: 40px; margin-left: 1rem;">
                    <span id="theme-icon">🌙</span>
                </button>
                <div style="margin-left: 1rem; padding-left: 1rem; border-left: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center; gap: 1rem;">
                    <span style="color: white; font-size: 0.85rem; font-weight: 500;">Admin Console</span>
                    <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div id="sidebar-overlay" class="sidebar-overlay"></div>
    <div id="sidebar" class="sidebar">
        <div class="sidebar-header" style="border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 1.5rem; margin-bottom: 2rem;">
            <div>
                <h2 style="color: white; margin: 0; font-size: 1.2rem; letter-spacing: 0.1em; text-transform: uppercase;">ScholarSync Console</h2>
                <span style="color: var(--primary); font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em;">Nexus System Authority</span>
            </div>
            <div id="close-sidebar" style="cursor: pointer; font-size: 1.5rem; color: rgba(255,255,255,0.5);">&times;</div>
        </div>
        <div class="sidebar-menu">
            <a href="admin_dashboard.php" class="sidebar-item">📊 Dashboard</a>
            <a href="view_all_students.php" class="sidebar-item">👨‍🎓 Students List</a>
            <a href="manage_fees.php" class="sidebar-item">💰 Fee Management</a>
            <a href="upload_marks.php" class="sidebar-item">📝 Upload Marks</a>
            <a href="upload_attendance.php" class="sidebar-item">📅 Attendance</a>
            <a href="manage_subjects.php" class="sidebar-item">📖 Subjects</a>
            <a href="manage_notices.php" class="sidebar-item">📢 Notice Board</a>
            <a href="../messages.php" class="sidebar-item">✉️ Messages</a>
            <div style="margin-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1rem;">
                <a href="../logout.php" class="sidebar-item" style="color: var(--danger);">🚪 Logout</a>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="glass-card">
            <div class="card-header">
                <h2>Reports</h2>
            </div>
            
            <div class="dashboard-grid">
                <div class="stat-card">
                    <h3>Student Report</h3>
                    <div class="stat-label">View detailed student reports</div>
                    <a href="view_all_students.php" class="btn btn-primary btn-sm mt-2">View</a>
                </div>
                <div class="stat-card">
                    <h3>Marks Report</h3>
                    <div class="stat-label">View marks distribution</div>
                    <a href="upload_marks.php" class="btn btn-primary btn-sm mt-2">View</a>
                </div>
                <div class="stat-card">
                    <h3>Attendance Report</h3>
                    <div class="stat-label">View attendance statistics</div>
                    <a href="upload_attendance.php" class="btn btn-primary btn-sm mt-2">View</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
