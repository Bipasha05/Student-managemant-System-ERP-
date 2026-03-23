<?php
require_once '../database/db.php';

if (!is_admin_logged_in()) {
    redirect('admin_login.php');
}

$success = '';
$error = '';
$students_list = [];

$class = isset($_POST['class']) ? sanitize_input($_POST['class']) : (isset($_GET['class']) ? sanitize_input($_GET['class']) : '');
$subject_id = isset($_POST['subject_id']) ? intval($_POST['subject_id']) : (isset($_GET['subject_id']) ? intval($_GET['subject_id']) : '');
$exam_type = isset($_POST['exam_type']) ? sanitize_input($_POST['exam_type']) : (isset($_GET['exam_type']) ? sanitize_input($_GET['exam_type']) : 'Final');
$academic_year = isset($_POST['academic_year']) ? sanitize_input($_POST['academic_year']) : (isset($_GET['academic_year']) ? sanitize_input($_GET['academic_year']) : date('Y') . '-' . (date('Y') + 1));
$exam_date = isset($_POST['exam_date']) ? sanitize_input($_POST['exam_date']) : date('Y-m-d');

// Get subjects for the selected class
$subjects = [];
if ($class) {
    $sub_query = $conn->prepare("SELECT * FROM subjects WHERE class = ? ORDER BY subject_name");
    $sub_query->bind_param("s", $class);
    $sub_query->execute();
    $subjects = $sub_query->get_result();
}

// Fetch students for the selected class
if ($class && $subject_id) {
    $stmt = $conn->prepare("SELECT s.student_id, s.roll_number, s.full_name, m.marks_obtained 
                            FROM students s 
                            LEFT JOIN marks m ON s.student_id = m.student_id 
                                AND m.subject_id = ? AND m.exam_type = ? AND m.academic_year = ?
                            WHERE s.class = ? AND s.status = 'Active' 
                            ORDER BY s.roll_number");
    $stmt->bind_param("isss", $subject_id, $exam_type, $academic_year, $class);
    $stmt->execute();
    $students_list = $stmt->get_result();
}

// Handle Marks Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_marks'])) {
    $marks_data = $_POST['marks'];
    $success_count = 0;
    
    // Get max marks for the subject
    $sub_stmt = $conn->prepare("SELECT max_marks FROM subjects WHERE subject_id = ?");
    $sub_stmt->bind_param("i", $subject_id);
    $sub_stmt->execute();
    $max_marks = $sub_stmt->get_result()->fetch_assoc()['max_marks'];

    foreach ($marks_data as $student_id => $marks_obtained) {
        if ($marks_obtained === '') continue;
        
        $marks_obtained = floatval($marks_obtained);
        
        // Check if marks exist
        $check = $conn->prepare("SELECT mark_id FROM marks WHERE student_id = ? AND subject_id = ? AND exam_type = ? AND academic_year = ?");
        $check->bind_param("iiss", $student_id, $subject_id, $exam_type, $academic_year);
        $check->execute();
        $exists = $check->get_result()->num_rows > 0;

        if ($exists) {
            $upd = $conn->prepare("UPDATE marks SET marks_obtained = ?, exam_date = ?, uploaded_by = ? WHERE student_id = ? AND subject_id = ? AND exam_type = ? AND academic_year = ?");
            $upd->bind_param("dsiiiss", $marks_obtained, $exam_date, $_SESSION['admin_id'], $student_id, $subject_id, $exam_type, $academic_year);
            if ($upd->execute()) $success_count++;
        } else {
            $ins = $conn->prepare("INSERT INTO marks (student_id, subject_id, exam_type, marks_obtained, max_marks, exam_date, academic_year, uploaded_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $ins->bind_param("iisdissi", $student_id, $subject_id, $exam_type, $marks_obtained, $max_marks, $exam_date, $academic_year, $_SESSION['admin_id']);
            if ($ins->execute()) $success_count++;
        }
    }
    $success = "Successfully updated marks for $success_count students!";
    // Refresh list
    header("Location: upload_marks.php?class=$class&subject_id=$subject_id&exam_type=$exam_type&academic_year=$academic_year&exam_date=$exam_date&success=" . urlencode($success));
    exit();
}

if (isset($_GET['success'])) $success = $_GET['success'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Marks | SMS</title>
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
                <h2>Grade Book & Result Management</h2>
                <div class="badge badge-primary">Bulk Upload Mode</div>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <!-- Selection Filters -->
            <form method="GET" action="" style="background: var(--gray-50); padding: 2rem; border-radius: 20px; margin-bottom: 2rem;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; align-items: end;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Target Class</label>
                        <select name="class" class="form-control" onchange="this.form.submit()">
                            <option value="">Select Class</option>
                            <?php for($i=1; $i<=12; $i++) echo "<option value='$i' ".($class == $i ? 'selected' : '').">Class $i</option>"; ?>
                        </select>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Subject</label>
                        <select name="subject_id" class="form-control" onchange="this.form.submit()" <?php echo !$class ? 'disabled' : ''; ?>>
                            <option value="">Select Subject</option>
                            <?php if ($subjects) {
                                while($s = $subjects->fetch_assoc()) {
                                    echo "<option value='{$s['subject_id']}' ".($subject_id == $s['subject_id'] ? 'selected' : '').">{$s['subject_name']} ({$s['subject_code']})</option>";
                                }
                            } ?>
                        </select>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Exam Type</label>
                        <select name="exam_type" class="form-control" onchange="this.form.submit()">
                            <?php foreach(['Unit Test 1', 'Unit Test 2', 'Mid Term', 'Final', 'Special'] as $et) echo "<option value='$et' ".($exam_type == $et ? 'selected' : '').">$et</option>"; ?>
                        </select>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Exam Date</label>
                        <input type="date" name="exam_date" class="form-control" value="<?php echo $exam_date; ?>" onchange="this.form.submit()">
                    </div>
                </div>
            </form>

            <?php if ($class && $subject_id): ?>
                <form method="POST">
                    <input type="hidden" name="class" value="<?php echo $class; ?>">
                    <input type="hidden" name="subject_id" value="<?php echo $subject_id; ?>">
                    <input type="hidden" name="exam_type" value="<?php echo $exam_type; ?>">
                    <input type="hidden" name="academic_year" value="<?php echo $academic_year; ?>">
                    <input type="hidden" name="exam_date" value="<?php echo $exam_date; ?>">
                    <input type="hidden" name="save_marks" value="1">

                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th style="width: 150px;">Roll Number</th>
                                    <th>Student Name</th>
                                    <th style="width: 250px;">Marks Obtained</th>
                                    <th>Status Preview</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($students_list->num_rows > 0): ?>
                                    <?php while ($s = $students_list->fetch_assoc()): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($s['roll_number']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($s['full_name']); ?></td>
                                            <td>
                                                <input type="number" step="0.5" min="0" 
                                                       name="marks[<?php echo $s['student_id']; ?>]" 
                                                       class="form-control" 
                                                       style="font-weight: 700; color: var(--primary);"
                                                       value="<?php echo $s['marks_obtained']; ?>" 
                                                       placeholder="Enter Marks">
                                            </td>
                                            <td>
                                                <?php if($s['marks_obtained'] !== null): ?>
                                                    <span class="badge badge-success">Recorded</span>
                                                <?php else: ?>
                                                    <span class="badge badge-warning">Pending</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" style="text-align: center; padding: 3rem; color: var(--gray-400);">No active students found for this class.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div style="margin-top: 2rem; display: flex; justify-content: flex-end; gap: 1rem;">
                        <button type="submit" class="btn btn-primary" style="padding: 1rem 4rem;">Save Grade Sheet</button>
                    </div>
                </form>
            <?php else: ?>
                <div style="text-align: center; padding: 5rem 2rem; color: var(--gray-400);">
                    <div style="font-size: 4rem; margin-bottom: 1.5rem;">📝</div>
                    <h3>Ready to upload?</h3>
                    <p>Select a <strong>Class</strong> and <strong>Subject</strong> above to start entering marks.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>