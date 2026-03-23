<?php
require_once '../database/db.php';

if (!is_admin_logged_in()) {
    redirect('admin_login.php');
}

$success = '';
$error = '';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    redirect('view_all_students.php');
}

$student_id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM students WHERE student_id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    redirect('view_all_students.php');
}

$student = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $roll_number = sanitize_input($_POST['roll_number']);
    $full_name = sanitize_input($_POST['full_name']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    $class = sanitize_input($_POST['class']);
    $section = sanitize_input($_POST['section']);
    $date_of_birth = sanitize_input($_POST['date_of_birth']);
    $gender = sanitize_input($_POST['gender']);
    $status = sanitize_input($_POST['status']);
    $address = sanitize_input($_POST['address']);
    $parent_name = sanitize_input($_POST['parent_name']);
    $parent_phone = sanitize_input($_POST['parent_phone']);
    
    if (empty($roll_number) || empty($full_name) || empty($email) || empty($class)) {
        $error = "Required fields cannot be empty";
    } else {
        $check_stmt = $conn->prepare("SELECT student_id FROM students WHERE roll_number = ? AND student_id != ?");
        $check_stmt->bind_param("si", $roll_number, $student_id);
        $check_stmt->execute();
        if ($check_stmt->get_result()->num_rows > 0) {
            $error = "Roll number already assigned to another student";
        } else {
            $update_stmt = $conn->prepare("UPDATE students SET roll_number = ?, full_name = ?, email = ?, phone = ?, class = ?, section = ?, date_of_birth = ?, gender = ?, status = ?, address = ?, parent_name = ?, parent_phone = ? WHERE student_id = ?");
            $update_stmt->bind_param("ssssssssssssi", $roll_number, $full_name, $email, $phone, $class, $section, $date_of_birth, $gender, $status, $address, $parent_name, $parent_phone, $student_id);
            
            if ($update_stmt->execute()) {
                $success = "Profile for " . htmlspecialchars($full_name) . " updated successfully!";
                // Refresh data
                $stmt->execute();
                $student = $stmt->get_result()->fetch_assoc();
            } else {
                $error = "Database Error: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | SMS</title>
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
        <div class="glass-card">
            <div class="card-header">
                <h2>Modify Student Record</h2>
                <div class="badge badge-primary">ID: #<?php echo $student['student_id']; ?></div>
            </div>

            <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

            <form method="POST">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 3rem;">
                    <!-- Column 1 -->
                    <div>
                        <div class="form-group">
                            <label>Official Roll Number</label>
                            <input type="text" name="roll_number" class="form-control" value="<?php echo htmlspecialchars($student['roll_number']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Enrollment Status</label>
                            <select name="status" class="form-control" style="font-weight: 700;">
                                <option value="Active" <?php echo $student['status'] == 'Active' ? 'selected' : ''; ?>>Active</option>
                                <option value="Inactive" <?php echo $student['status'] == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                                <option value="Suspended" <?php echo $student['status'] == 'Suspended' ? 'selected' : ''; ?>>Suspended</option>
                            </select>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div class="form-group">
                                <label>Current Class</label>
                                <select name="class" class="form-control" required>
                                    <?php for($i=1; $i<=12; $i++) echo "<option value='$i' ".($student['class'] == $i ? 'selected' : '').">Class $i</option>"; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Section</label>
                                <select name="section" class="form-control">
                                    <?php foreach(['A', 'B', 'C', 'D'] as $sec) echo "<option value='$sec' ".($student['section'] == $sec ? 'selected' : '').">Section $sec</option>"; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Column 2 -->
                    <div>
                        <div class="form-group">
                            <label>Legal Full Name</label>
                            <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($student['full_name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($student['email']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Primary Phone</label>
                            <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($student['phone']); ?>">
                        </div>
                    </div>

                    <!-- Column 3 -->
                    <div>
                        <div class="form-group">
                            <label>Parent/Guardian</label>
                            <input type="text" name="parent_name" class="form-control" value="<?php echo htmlspecialchars($student['parent_name']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Guardian Contact</label>
                            <input type="tel" name="parent_phone" class="form-control" value="<?php echo htmlspecialchars($student['parent_phone']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Full Address</label>
                            <textarea name="address" class="form-control" rows="3"><?php echo htmlspecialchars($student['address']); ?></textarea>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid var(--gray-100); display: flex; gap: 1rem; justify-content: flex-end;">
                    <a href="view_all_students.php" class="btn btn-secondary">Discard Changes</a>
                    <button type="submit" class="btn btn-primary" style="padding: 1rem 4rem;">Update Record</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
