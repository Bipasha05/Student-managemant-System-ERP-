<!-- Global Student Header -->
<nav class="navbar">
    <div class="navbar-content">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <div id="hamburger" class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <a href="student_dashboard.php" class="navbar-brand">
                <span style="background: var(--primary); color: white; padding: 0.2rem 0.6rem; border-radius: 8px; margin-right: 0.5rem; font-weight: 900;">SSN</span> ScholarSync Nexus
            </a>
        </div>
        <div class="navbar-menu">
            <button id="theme-toggle" class="btn btn-secondary btn-sm" style="padding: 0.5rem; border-radius: 12px; min-width: 40px; margin-left: 1rem;">
                <span id="theme-icon">🌙</span>
            </button>
            <div style="margin-left: 1rem; padding-left: 1rem; border-left: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center; gap: 1rem;">
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <div style="width: 35px; height: 35px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.8rem; border: 1.5px solid rgba(255,255,255,0.3);">
                        <?php echo strtoupper(substr($_SESSION['student_name'] ?? 'S', 0, 1)); ?>
                    </div>
                    <span class="hide-mobile" style="color: white; font-size: 0.85rem; font-weight: 600; letter-spacing: -0.01em;">
                        <?php echo htmlspecialchars($_SESSION['student_name'] ?? 'Student Portal'); ?>
                    </span>
                </div>
                <a href="../logout.php" class="btn btn-danger btn-sm" style="padding: 0.4rem 0.8rem; font-size: 0.75rem;">Sign Out</a>
            </div>
        </div>
    </div>
</nav>
