<?php
require_once '../database/db.php';

if (!is_admin_logged_in()) {
    redirect('admin_login.php');
}

$success = '';
$error = '';

// Handle File Upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['upload'])) {
    $title = sanitize_input($_POST['title']);
    $description = sanitize_input($_POST['description']);
    $subject_id = intval($_POST['subject_id']);
    $target_class = sanitize_input($_POST['target_class']);
    
    if (isset($_FILES['resource_file']) && $_FILES['resource_file']['error'] == 0) {
        $allowed = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'zip', 'jpg', 'png'];
        $filename = $_FILES['resource_file']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = uniqid() . '.' . $ext;
            $upload_path = '../uploads/resources/';
            
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, true);
            }
            
            if (move_uploaded_file($_FILES['resource_file']['tmp_name'], $upload_path . $new_filename)) {
                $file_db_path = 'uploads/resources/' . $new_filename;
                $admin_id = $_SESSION['admin_id'];
                
                $stmt = $conn->prepare("INSERT INTO study_resources (title, description, file_path, file_type, target_class, subject_id, uploaded_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sssssii", $title, $description, $file_db_path, $ext, $target_class, $subject_id, $admin_id);
                
                if ($stmt->execute()) {
                    $success = "Resource uploaded successfully to the vault!";
                    log_activity('Admin', $admin_id, 'Uploaded Resource', "Title: $title");
                } else {
                    $error = "Database error: " . $conn->error;
                }
            } else {
                $error = "Failed to move uploaded file.";
            }
        } else {
            $error = "Invalid file type. Allowed: PDF, DOC, PPT, ZIP, Images.";
        }
    } else {
        $error = "Please select a valid file.";
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $res_id = intval($_GET['delete']);
    // Get file path to delete from disk
    $res = $conn->query("SELECT file_path FROM study_resources WHERE resource_id = $res_id")->fetch_assoc();
    if ($res) {
        @unlink('../' . $res['file_path']);
        $conn->query("DELETE FROM study_resources WHERE resource_id = $res_id");
        $success = "Resource removed from the vault.";
    }
}

// Fetch subjects for dropdown
$subjects = $conn->query("SELECT * FROM subjects ORDER BY class, subject_name");

// Fetch existing resources
$resources = $conn->query("SELECT r.*, s.subject_name, a.full_name as admin_name 
                          FROM study_resources r 
                          LEFT JOIN subjects s ON r.subject_id = s.subject_id 
                          LEFT JOIN admins a ON r.uploaded_by = a.admin_id 
                          ORDER BY r.uploaded_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Study Vault Management | ScholarSync Nexus</title>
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
            <a href="manage_resources.php" class="sidebar-item active"><span class="sidebar-icon">📚</span> Study Vault</a>
            <a href="upload_marks.php" class="sidebar-item"><span class="sidebar-icon">📝</span> Upload Marks</a>
            <a href="upload_attendance.php" class="sidebar-item"><span class="sidebar-icon">📅</span> Attendance</a>
            <a href="manage_subjects.php" class="sidebar-item"><span class="sidebar-icon">📖</span> Subjects</a>
            <a href="manage_notices.php" class="sidebar-item"><span class="sidebar-icon">📢</span> Notice Board</a>
            <div style="margin-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1rem;">
                <a href="../logout.php" class="sidebar-item" style="color: var(--danger);"><span class="sidebar-icon">🚪</span> Logout</a>
            </div>
        </div>
    </div>

    <div class="container animate-up">
        <header style="margin-bottom: 3rem;">
            <h1 class="text-gradient" style="font-size: 3rem; font-weight: 900;">Study Vault</h1>
            <p style="color: var(--gray-500); font-size: 1.1rem; font-weight: 500;">Centralized repository for institutional knowledge and academic resources.</p>
        </header>

        <div class="grid-main-side">
            <div class="card">
                <div class="card-header">
                    <h2>Knowledge Assets</h2>
                    <span class="badge badge-primary"><?php echo $resources->num_rows; ?> Resources</span>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Resource Title</th>
                                <th>Subject/Class</th>
                                <th>Type</th>
                                <th>Uploaded By</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($resources->num_rows > 0): ?>
                                <?php while ($r = $resources->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <div style="font-weight: 800; color: var(--gray-900);"><?php echo htmlspecialchars($r['title']); ?></div>
                                            <div style="font-size: 0.8rem; color: var(--gray-400);"><?php echo date('M d, Y', strtotime($r['uploaded_at'])); ?></div>
                                        </td>
                                        <td>
                                            <span class="badge badge-primary"><?php echo htmlspecialchars($r['subject_name']); ?></span>
                                            <span style="font-size: 0.85rem; font-weight: 600; color: var(--gray-500); margin-left: 0.5rem;">Grade <?php echo htmlspecialchars($r['target_class']); ?></span>
                                        </td>
                                        <td>
                                            <span style="text-transform: uppercase; font-weight: 900; font-family: monospace; color: var(--primary);"><?php echo $r['file_type']; ?></span>
                                        </td>
                                        <td>
                                            <div style="font-size: 0.9rem; font-weight: 600; color: var(--gray-700);"><?php echo htmlspecialchars($r['admin_name']); ?></div>
                                        </td>
                                        <td>
                                            <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                                                <a href="../<?php echo $r['file_path']; ?>" target="_blank" class="btn btn-secondary btn-sm" style="min-width: 40px;">👁️</a>
                                                <a href="?delete=<?php echo $r['resource_id']; ?>" class="btn btn-danger btn-sm" style="min-width: 40px;" onclick="return confirm('Immediately Remove this asset from the vault?')">🗑️</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 4rem; color: var(--gray-400);">No resources found in the vault.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card" style="position: sticky; top: 100px;">
                <div class="card-header">
                    <h2>Deploy Resource</h2>
                </div>
                
                <?php if ($success): ?><div class="badge badge-success" style="width: 100%; margin-bottom: 1rem;"><?php echo $success; ?></div><?php endif; ?>
                <?php if ($error): ?><div class="badge badge-danger" style="width: 100%; margin-bottom: 1rem;"><?php echo $error; ?></div><?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Asset Title</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Calculus Chapter 1" required>
                    </div>
                    <div class="form-group">
                        <label>Categorize Subject</label>
                        <select name="subject_id" class="form-control" required>
                            <?php 
                            $subjects->data_seek(0);
                            while ($s = $subjects->fetch_assoc()): ?>
                                <option value="<?php echo $s['subject_id']; ?>">Class <?php echo $s['class']; ?> - <?php echo $s['subject_name']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Target Grade</label>
                        <input type="text" name="target_class" class="form-control" placeholder="e.g. 10" required>
                    </div>
                    <div class="form-group">
                        <label>Select File Asset</label>
                        <input type="file" name="resource_file" class="form-control" required>
                        <small style="color: var(--gray-400); margin-top: 0.5rem; display: block;">Allowed: PDF, DOC, PPT, ZIP up to 50MB.</small>
                    </div>
                    <div class="form-group">
                        <label>Description (Optional)</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Briefly explain the resource content..."></textarea>
                    </div>
                    <button type="submit" name="upload" class="btn btn-primary btn-block" style="margin-top: 1rem;">🚀 Initialize Deployment</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
