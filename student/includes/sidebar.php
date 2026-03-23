<!-- Global Student Sidebar -->
<?php $current_page = basename($_SERVER['PHP_SELF']); ?>

<div id="sidebar-overlay" class="sidebar-overlay"></div>
<aside id="sidebar" class="sidebar">
    <div style="font-size: 1.5rem; font-weight: 800; margin-bottom: 3rem; display: flex; align-items: center; gap: 1rem;">
        <span style="font-size: 2rem;">🎓</span> Student Hub
    </div>

    <nav>
        <a href="student_dashboard.php" class="sidebar-item <?php echo ($current_page == 'student_dashboard.php') ? 'active' : ''; ?>">
            <span style="font-size: 1.25rem;">🏠</span> My Dashboard
        </a>
        <a href="view_attendance.php" class="sidebar-item <?php echo ($current_page == 'view_attendance.php') ? 'active' : ''; ?>">
            <span style="font-size: 1.25rem;">📅</span> Attendance View
        </a>
        <a href="view_marks.php" class="sidebar-item <?php echo ($current_page == 'view_marks.php') ? 'active' : ''; ?>">
            <span style="font-size: 1.25rem;">📝</span> Academic Marks
        </a>
        <a href="view_fees.php" class="sidebar-item <?php echo ($current_page == 'view_fees.php') ? 'active' : ''; ?>">
            <span style="font-size: 1.25rem;">💳</span> Financial Center
        </a>
        <a href="view_student_profile.php" class="sidebar-item <?php echo ($current_page == 'view_student_profile.php') ? 'active' : ''; ?>">
            <span style="font-size: 1.25rem;">👤</span> Personal Details
        </a>

        <div style="margin-top: 4rem; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1);">
            <div style="font-size: 0.75rem; font-weight: 800; text-transform: uppercase; color: rgba(255,255,255,0.4); margin-bottom: 1.5rem; letter-spacing: 0.1em;">
                Academic Support
            </div>
            <a href="#" class="sidebar-item" style="font-size: 0.9rem; opacity: 0.7;">
                <span>📚</span> Learning Vault
            </a>
            <a href="#" class="sidebar-item" style="font-size: 0.9rem; opacity: 0.7;">
                <span>📢</span> Campus News
            </a>
        </div>
    </nav>
</aside>
