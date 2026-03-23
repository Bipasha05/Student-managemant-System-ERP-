<!-- Global User Header -->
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
            <!-- Command Palette Button -->
            <div class="hide-mobile" style="position: relative;">
                <input type="text" id="global-search" class="form-control" placeholder="Search Command... (Ctrl+K)" style="padding: 0.5rem 1rem; font-size: 0.8rem; width: 200px; border-radius: 12px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white;">
                <span style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); font-size: 0.7rem; color: rgba(255,255,255,0.3); font-weight: 800; pointer-events: none;">⌘K</span>
            </div>

            <button id="theme-toggle" class="btn btn-secondary btn-sm" style="padding: 0.5rem; border-radius: 12px; min-width: 40px; margin-left: 1rem;">
                <span id="theme-icon">🌙</span>
            </button>
            <div style="margin-left: 1rem; padding-left: 1rem; border-left: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center; gap: 1rem;">
                <span class="hide-mobile" style="color: white; font-size: 0.85rem; font-weight: 500;">
                    <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin Authority'); ?>
                </span>
                <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </div>
</nav>
