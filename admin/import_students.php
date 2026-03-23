<?php
require_once '../database/db.php';

if (!is_admin_logged_in()) {
    redirect('admin_login.php');
}

$success_count = 0;
$error_logs = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['import'])) {
    if (isset($_FILES['student_csv']) && $_FILES['student_csv']['error'] == 0) {
        $file = $_FILES['student_csv']['tmp_name'];
        $handle = fopen($file, "r");
        
        // Skip header
        fgetcsv($handle);
        
        $default_password = password_hash('student123', PASSWORD_BCRYPT);
        
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            // Expected columns: RollNumber, FullName, Email, Phone, Class, Section
            if (count($data) >= 6) {
                $roll = sanitize_input($data[0]);
                $name = sanitize_input($data[1]);
                $email = sanitize_input($data[2]);
                $phone = sanitize_input($data[3]);
                $class = sanitize_input($data[4]);
                $section = sanitize_input($data[5]);
                
                $stmt = $conn->prepare("INSERT INTO students (roll_number, full_name, email, phone, class, section, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sssssss", $roll, $name, $email, $phone, $class, $section, $default_password);
                
                if ($stmt->execute()) {
                    $success_count++;
                } else {
                    $error_logs[] = "Error importing $roll: " . $conn->error;
                }
            }
        }
        fclose($handle);
        
        if ($success_count > 0) {
            log_activity('Admin', $_SESSION['admin_id'], 'Bulk Import', "Imported $success_count student entities.");
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulk Import Wizard | ScholarSync Nexus</title>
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
            <a href="import_students.php" class="sidebar-item active"><span class="sidebar-icon">⚡</span> Bulk Import</a>
            <div style="margin-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1rem;">
                <a href="../logout.php" class="sidebar-item" style="color: var(--danger);"><span class="sidebar-icon">🚪</span> Logout</a>
            </div>
        </div>
    </div>

    <div class="container animate-up">
        <header style="margin-bottom: 3.5rem;">
            <h1 class="text-gradient" style="font-size: 3rem; font-weight: 900;">Import Wizard</h1>
            <p style="color: var(--gray-500); font-size: 1.1rem; font-weight: 500;">Onboard hundreds of student entities instantly via CSV matrix.</p>
        </header>

        <div class="grid-main-side">
            <div class="card">
                <div class="card-header">
                    <h2>Import Protocol</h2>
                </div>
                
                <div style="background: var(--gray-100); padding: 2.5rem; border-radius: var(--radius-lg); text-align: center; border: 2px dashed var(--gray-300);">
                    <div style="font-size: 4rem; margin-bottom: 1.5rem;">📁</div>
                    <p style="color: var(--gray-500); margin-bottom: 2rem; font-weight: 500;">Select your CSV file containing student records.</p>
                    
                    <form method="POST" enctype="multipart/form-data">
                        <input type="file" name="student_csv" class="form-control" style="max-width: 400px; margin: 0 auto 1.5rem;" required>
                        <button type="submit" name="import" class="btn btn-primary">⚡ Initialize Bulk Ingestion</button>
                    </form>
                </div>

                <?php if ($success_count > 0): ?>
                    <div class="alert alert-success" style="margin-top: 2rem;">
                        <strong>Ingestion Complete!</strong> Successfully integrated <?php echo $success_count; ?> student entities into the Nexus.
                    </div>
                <?php endif; ?>

                <?php if (!empty($error_logs)): ?>
                    <div class="alert alert-danger" style="margin-top: 2rem;">
                        <strong>Exceptions Encountered:</strong>
                        <ul style="margin-top: 0.5rem; padding-left: 1.5rem;">
                            <?php foreach($error_logs as $err) echo "<li>$err</li>"; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>Matrix Template</h2>
                </div>
                <p style="font-size: 0.95rem; color: var(--gray-600); margin-bottom: 1.5rem;">Your CSV must strictly follow this skeletal structure for successful ingestion:</p>
                <div style="background: var(--gray-900); color: #10b981; padding: 1.5rem; border-radius: var(--radius-md); font-family: monospace; font-size: 0.85rem; line-height: 1.8;">
                    RollNumber,FullName,Email,Phone,Class,Section<br>
                    STU101,Aiden Pearce,aiden@nexus.io,555-0199,10,A<br>
                    STU102,Sombra,sombra@nexus.io,555-0200,10,B
                </div>
                <a href="#" class="btn btn-secondary btn-block" style="margin-top: 1.5rem;" onclick="alert('Template download logic would go here!')">📥 Download Template Matrix</a>
            </div>
        </div>
    </div>
</body>
</html>
