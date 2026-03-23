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
$attendance_date = isset($_POST['attendance_date']) ? sanitize_input($_POST['attendance_date']) : (isset($_GET['attendance_date']) ? sanitize_input($_GET['attendance_date']) : date('Y-m-d'));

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
    $stmt = $conn->prepare("SELECT s.student_id, s.roll_number, s.full_name, a.status, a.remarks 
                            FROM students s 
                            LEFT JOIN attendance a ON s.student_id = a.student_id 
                                AND a.subject_id = ? AND a.attendance_date = ?
                            WHERE s.class = ? AND s.status = 'Active' 
                            ORDER BY s.roll_number");
    $stmt->bind_param("iss", $subject_id, $attendance_date, $class);
    $stmt->execute();
    $students_list = $stmt->get_result();
}

// Handle Attendance Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['mark_attendance'])) {
    $attendance_data = $_POST['attendance'];
    $remarks_data = $_POST['remarks'];
    $success_count = 0;

    foreach ($attendance_data as $student_id => $status) {
        $remarks = isset($remarks_data[$student_id]) ? sanitize_input($remarks_data[$student_id]) : '';
        
        // Check if attendance exists
        $check = $conn->prepare("SELECT attendance_id FROM attendance WHERE student_id = ? AND subject_id = ? AND attendance_date = ?");
        $check->bind_param("iis", $student_id, $subject_id, $attendance_date);
        $check->execute();
        $exists = $check->get_result()->num_rows > 0;

        if ($exists) {
            $upd = $conn->prepare("UPDATE attendance SET status = ?, remarks = ?, marked_by = ? WHERE student_id = ? AND subject_id = ? AND attendance_date = ?");
            $upd->bind_param("ssiiis", $status, $remarks, $_SESSION['admin_id'], $student_id, $subject_id, $attendance_date);
            if ($upd->execute()) $success_count++;
        } else {
            $ins = $conn->prepare("INSERT INTO attendance (student_id, subject_id, attendance_date, status, remarks, marked_by) VALUES (?, ?, ?, ?, ?, ?)");
            $ins->bind_param("iisssi", $student_id, $subject_id, $attendance_date, $status, $remarks, $_SESSION['admin_id']);
            if ($ins->execute()) $success_count++;
        }
    }
    $success = "Successfully marked attendance for $success_count students!";
    header("Location: upload_attendance.php?class=$class&subject_id=$subject_id&attendance_date=$attendance_date&success=" . urlencode($success));
    exit();
}

if (isset($_GET['success'])) $success = $_GET['success'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Attendance | SMS</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .radio-group {
            display: flex;
            gap: 0.5rem;
        }
        .radio-item {
            flex: 1;
        }
        .radio-item input {
            display: none;
        }
        .radio-item label {
            display: block;
            padding: 0.5rem;
            text-align: center;
            border-radius: 10px;
            border: 1.5px solid var(--gray-200);
            cursor: pointer;
            font-size: 0.8rem;
            font-weight: 600;
            transition: all 0.2s ease;
            background: var(--white);
            margin-bottom: 0;
        }
        .radio-item input:checked + label[for*="Present"] { background: #dcfce7; border-color: #166534; color: #166534; }
        .radio-item input:checked + label[for*="Absent"] { background: #fee2e2; border-color: #991b1b; color: #991b1b; }
        .radio-item input:checked + label[for*="Late"] { background: #fef3c7; border-color: #92400e; color: #92400e; }
        .radio-item input:checked + label[for*="Excused"] { background: #dbeafe; border-color: #1e40af; color: #1e40af; }
    </style>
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
                <h2>Roll Call & Daily Attendance</h2>
                <div class="badge badge-success">Live Tracking</div>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <form method="GET" action="" style="background: var(--gray-50); padding: 2rem; border-radius: 20px; margin-bottom: 2rem;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; align-items: end;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Select Class</label>
                        <select name="class" class="form-control" onchange="this.form.submit()">
                            <option value="">Choose Class</option>
                            <?php for($i=1; $i<=12; $i++) echo "<option value='$i' ".($class == $i ? 'selected' : '').">Class $i</option>"; ?>
                        </select>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Subject Session</label>
                        <select name="subject_id" class="form-control" onchange="this.form.submit()" <?php echo !$class ? 'disabled' : ''; ?>>
                            <option value="">Choose Subject</option>
                            <?php if ($subjects) {
                                while($s = $subjects->fetch_assoc()) {
                                    echo "<option value='{$s['subject_id']}' ".($subject_id == $s['subject_id'] ? 'selected' : '').">{$s['subject_name']}</option>";
                                }
                            } ?>
                        </select>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Attendance Date</label>
                        <input type="date" name="attendance_date" class="form-control" value="<?php echo $attendance_date; ?>" onchange="this.form.submit()">
                    </div>
                </div>
            </form>

            <?php if ($class && $subject_id): ?>
                <form method="POST">
                    <input type="hidden" name="class" value="<?php echo $class; ?>">
                    <input type="hidden" name="subject_id" value="<?php echo $subject_id; ?>">
                    <input type="hidden" name="attendance_date" value="<?php echo $attendance_date; ?>">
                    <input type="hidden" name="mark_attendance" value="1">

                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th style="width: 120px;">Roll No</th>
                                    <th>Student Details</th>
                                    <th style="width: 400px; text-align: center;">Status Selection</th>
                                    <th>Remarks (Optional)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($students_list->num_rows > 0): ?>
                                    <?php while ($s = $students_list->fetch_assoc()): 
                                        $current_status = $s['status'] ?: 'Present';
                                        $id = $s['student_id'];
                                    ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($s['roll_number']); ?></strong></td>
                                            <td><div style="font-weight: 600;"><?php echo htmlspecialchars($s['full_name']); ?></div></td>
                                            <td>
                                                <div class="radio-group">
                                                    <?php foreach(['Present', 'Absent', 'Late', 'Excused'] as $status): ?>
                                                        <div class="radio-item">
                                                            <input type="radio" name="attendance[<?php echo $id; ?>]" id="<?php echo $status.$id; ?>" value="<?php echo $status; ?>" <?php echo $current_status == $status ? 'checked' : ''; ?>>
                                                            <label for="<?php echo $status.$id; ?>"><?php echo $status; ?></label>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="text" name="remarks[<?php echo $id; ?>]" class="form-control btn-sm" placeholder="Reason..." value="<?php echo htmlspecialchars($s['remarks'] ?: ''); ?>">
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
                        <button type="submit" class="btn btn-primary" style="padding: 1rem 4rem;">Lock Attendance Records</button>
                    </div>
                </form>
            <?php else: ?>
                <div style="text-align: center; padding: 5rem 2rem; color: var(--gray-400);">
                    <div style="font-size: 4rem; margin-bottom: 1.5rem;">📅</div>
                    <h3>Start taking attendance</h3>
                    <p>Select a <strong>Class</strong> and <strong>Subject</strong> session to begin the roll call.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>