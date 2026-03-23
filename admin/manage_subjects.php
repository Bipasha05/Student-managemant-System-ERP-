<?php
require_once '../database/db.php';

if (!is_admin_logged_in()) {
    redirect('admin_login.php');
}

$success = '';
$error = '';

// Handle Add Subject
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_subject'])) {
    $subject_name = sanitize_input($_POST['subject_name']);
    $subject_code = sanitize_input($_POST['subject_code']);
    $class = sanitize_input($_POST['class']);
    $max_marks = floatval($_POST['max_marks']);
    $pass_marks = floatval($_POST['pass_marks']);

    if (empty($subject_name) || empty($subject_code) || empty($class)) {
        $error = "Subject name, code, and class are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO subjects (subject_name, subject_code, class, max_marks, pass_marks) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssdd", $subject_name, $subject_code, $class, $max_marks, $pass_marks);
        if ($stmt->execute()) {
            $success = "New subject '$subject_name' added successfully!";
        } else {
            $error = "Error adding subject: " . $conn->error;
        }
        $stmt->close();
    }
}

// Handle Delete Subject
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($conn->query("DELETE FROM subjects WHERE subject_id = $id")) {
        $success = "Subject deleted successfully.";
    }
}

// Get all subjects
$subjects = $conn->query("SELECT * FROM subjects ORDER BY ABS(class), subject_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curriculum Management | SMS</title>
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

    <div class="container animate-up">
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
            <!-- Add Subject Form -->
            <div class="glass-card">
                <div class="card-header">
                    <h2>Add Subject</h2>
                </div>
                
                <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
                <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

                <form method="POST">
                    <input type="hidden" name="add_subject" value="1">
                    <div class="form-group">
                        <label>Subject Name</label>
                        <input type="text" name="subject_name" class="form-control" required placeholder="e.g. Advanced Physics">
                    </div>
                    <div class="form-group">
                        <label>Subject Code</label>
                        <input type="text" name="subject_code" class="form-control" required placeholder="e.g. PHY-401">
                    </div>
                    <div class="form-group">
                        <label>Target Class</label>
                        <select name="class" class="form-control" required>
                            <option value="">Select Academic Grade</option>
                            <?php for($i=1; $i<=12; $i++) echo "<option value='$i'>Class $i</option>"; ?>
                        </select>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label>Max Marks</label>
                            <input type="number" name="max_marks" class="form-control" value="100">
                        </div>
                        <div class="form-group">
                            <label>Pass Marks</label>
                            <input type="number" name="pass_marks" class="form-control" value="40">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block" style="margin-top: 1rem;">Create Subject</button>
                </form>
            </div>

            <!-- Subjects List -->
            <div class="glass-card">
                <div class="card-header">
                    <h2>Existing Curriculum</h2>
                    <span class="badge badge-primary"><?php echo $subjects->num_rows; ?> Total Subjects</span>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Grade</th>
                                <th>Subject Info</th>
                                <th>Criteria</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($subjects->num_rows > 0): ?>
                                <?php while ($row = $subjects->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <div class="badge badge-primary">Class <?php echo $row['class']; ?></div>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; color: var(--gray-900);"><?php echo htmlspecialchars($row['subject_name']); ?></div>
                                            <div style="font-size: 0.8rem; color: var(--gray-500);"><?php echo htmlspecialchars($row['subject_code']); ?></div>
                                        </td>
                                        <td>
                                            <div style="font-size: 0.9rem;">Pass: <strong><?php echo $row['pass_marks']; ?></strong> / <?php echo $row['max_marks']; ?></div>
                                        </td>
                                        <td>
                                            <a href="?delete=<?php echo $row['subject_id']; ?>" 
                                               class="btn btn-danger btn-sm" 
                                               onclick="return confirm('Archive this subject? This might affect existing marks records.')"
                                               style="padding: 0.4rem 0.8rem;">
                                                Archive
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align: center; padding: 4rem; color: var(--gray-400);">No subjects registered yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
