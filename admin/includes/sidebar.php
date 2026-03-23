<!-- Modular Sidebar Controller -->
<div id="sidebar-overlay" class="sidebar-overlay"></div>
<div id="sidebar" class="sidebar">
    <div class="sidebar-header" style="border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 1.5rem; margin-bottom: 2rem;">
        <div>
            <h2 style="color: white; margin: 0; font-size: 1.2rem; letter-spacing: 0.1em; text-transform: uppercase;">ScholarSync Console</h2>
            <span style="color: var(--primary); font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em;">Nexus System Authority</span>
        </div>
        <div id="close-sidebar" style="cursor: pointer; font-size: 1.5rem; color: rgba(255,255,255,0.5);">&times;</div>
    </div>
    
    <div class="sidebar-search" style="margin-bottom: 2rem;">
        <input type="text" class="form-control" style="background: rgba(255,255,255,0.02); border-color: rgba(255,255,255,0.1); color: white; padding: 0.75rem; border-radius: var(--radius-md); font-size: 0.8rem;" placeholder="Quick Navigation...">
    </div>

    <div class="sidebar-menu">
        <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
        
        <a href="admin_dashboard.php" class="sidebar-item <?php echo $current_page == 'admin_dashboard.php' ? 'active' : ''; ?>">
            <span class="sidebar-icon">📊</span> Dashboard
        </a>
        <a href="view_all_students.php" class="sidebar-item <?php echo $current_page == 'view_all_students.php' ? 'active' : ''; ?>">
            <span class="sidebar-icon">👨‍🎓</span> Students List
        </a>
        <a href="manage_fees.php" class="sidebar-item <?php echo $current_page == 'manage_fees.php' ? 'active' : ''; ?>">
            <span class="sidebar-icon">💰</span> Fee Management
        </a>
        <a href="manage_resources.php" class="sidebar-item <?php echo $current_page == 'manage_resources.php' ? 'active' : ''; ?>">
            <span class="sidebar-icon">📚</span> Study Vault
        </a>
        <a href="upload_marks.php" class="sidebar-item <?php echo $current_page == 'upload_marks.php' ? 'active' : ''; ?>">
            <span class="sidebar-icon">📝</span> Upload Marks
        </a>
        <a href="upload_attendance.php" class="sidebar-item <?php echo $current_page == 'upload_attendance.php' ? 'active' : ''; ?>">
            <span class="sidebar-icon">📅</span> Attendance
        </a>
        <a href="manage_subjects.php" class="sidebar-item <?php echo $current_page == 'manage_subjects.php' ? 'active' : ''; ?>">
            <span class="sidebar-icon">📖</span> Subjects
        </a>
        <a href="manage_notices.php" class="sidebar-item <?php echo $current_page == 'manage_notices.php' ? 'active' : ''; ?>">
            <span class="sidebar-icon">📢</span> Notice Board
        </a>
        <a href="../messages.php" class="sidebar-item <?php echo $current_page == 'messages.php' ? 'active' : ''; ?>">
            <span class="sidebar-icon">✉️</span> Messages
        </a>
        <a href="audit_logs.php" class="sidebar-item <?php echo $current_page == 'audit_logs.php' ? 'active' : ''; ?>">
            <span class="sidebar-icon">🛡️</span> Security Logs
        </a>
        <a href="import_students.php" class="sidebar-item <?php echo $current_page == 'import_students.php' ? 'active' : ''; ?>">
            <span class="sidebar-icon">⚡</span> Bulk Import
        </a>
        
        <div style="margin-top: 2rem; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 1rem;">
            <a href="../logout.php" class="sidebar-item" style="color: var(--danger);">
                <span class="sidebar-icon">🚪</span> Logout
            </a>
        </div>
    </div>
</div>
