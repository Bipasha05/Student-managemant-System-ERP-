<?php
require_once '../database/db.php';

if (!is_admin_logged_in()) {
    redirect('admin_login.php');
}

// Fetch logs with limit
$logs = $conn->query("SELECT * FROM audit_logs ORDER BY created_at DESC LIMIT 100");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Audit Trail | SMS Admin</title>
    <link rel="stylesheet" href="../style.css">
    <script src="../theme.js"></script>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-content">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div id="hamburger" class="hamburger">
                    <span></span><span></span><span></span>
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
            <a href="admin_dashboard.php" class="sidebar-item"><span class="sidebar-icon">📊</span> Dashboard</a>
            <a href="view_all_students.php" class="sidebar-item"><span class="sidebar-icon">👨‍🎓</span> Students List</a>
            <a href="manage_fees.php" class="sidebar-item"><span class="sidebar-icon">💰</span> Fee Management</a>
            <a href="manage_resources.php" class="sidebar-item"><span class="sidebar-icon">📚</span> Study Vault</a>
            <a href="upload_marks.php" class="sidebar-item"><span class="sidebar-icon">📝</span> Upload Marks</a>
            <a href="audit_logs.php" class="sidebar-item active"><span class="sidebar-icon">🛡️</span> Security Logs</a>
            <div style="margin-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1rem;">
                <a href="../logout.php" class="sidebar-item" style="color: var(--danger);"><span class="sidebar-icon">🚪</span> Logout</a>
            </div>
        </div>
    </div>

    <div class="container animate-up">
        <header style="margin-bottom: 3rem; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h1 class="text-gradient" style="font-size: 3rem; font-weight: 900;">Security Audit Trail</h1>
                <p style="color: var(--gray-500); font-size: 1.1rem; font-weight: 500;">Immutable ledger of system activities and security events.</p>
            </div>
            <div class="glass-card" style="padding: 1rem; text-align: center; border-color: var(--primary);">
                <div style="font-size: 0.7rem; font-weight: 900; color: var(--primary); text-transform: uppercase;">Integrity Status</div>
                <div style="font-weight: 800; color: var(--gray-900);">ENCRYPTED LOGS</div>
            </div>
        </header>

        <div class="card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Nexus Timestamp</th>
                            <th>Identity Type</th>
                            <th>Action Performed</th>
                            <th>Terminal IP</th>
                            <th>Activity Context</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($log = $logs->fetch_assoc()): ?>
                            <tr>
                                <td style="font-family: monospace; font-weight: 700; color: var(--gray-600);">
                                    <?php echo date('Y-m-d H:i:s', strtotime($log['created_at'])); ?>
                                </td>
                                <td>
                                    <?php if($log['user_type'] == 'Admin'): ?>
                                        <span class="badge badge-danger">SYSTEM RECTOR</span>
                                    <?php else: ?>
                                        <span class="badge badge-primary">STUDENT ENTITY</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div style="font-weight: 800; color: var(--gray-900);"><?php echo htmlspecialchars($log['action']); ?></div>
                                </td>
                                <td style="font-size: 0.85rem; font-family: monospace; color: var(--gray-500);">
                                    <?php echo $log['ip_address']; ?>
                                </td>
                                <td>
                                    <div style="font-size: 0.85rem; color: var(--gray-600); max-width: 300px;"><?php echo htmlspecialchars($log['details']); ?></div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
