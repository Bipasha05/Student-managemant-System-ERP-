<?php
require_once '../database/db.php';

if (!is_admin_logged_in()) {
    redirect('admin_login.php');
}

$success = '';
$error = '';

// Handle Add/Delete Notice
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_notice'])) {
    $title = sanitize_input($_POST['title']);
    $content = sanitize_input($_POST['content']);
    $type = sanitize_input($_POST['type']);
    $admin_id = $_SESSION['admin_id'];

    if (empty($title) || empty($content)) {
        $error = "Title and content are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO notices (title, content, type, created_by) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $title, $content, $type, $admin_id);
        if ($stmt->execute()) {
            $success = "Notice published successfully!";
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM notices WHERE notice_id = $id");
    redirect('manage_notices.php?success=Notice removed');
}

$notices = $conn->query("SELECT n.*, a.full_name as author FROM notices n JOIN admins a ON n.created_by = a.admin_id ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Notices | ScholarSync Admin</title>
    <link rel="stylesheet" href="../style.css">
    <script src="../theme.js"></script>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>
    <?php require_once 'includes/sidebar.php'; ?>
    
    <div class="container animate-up">
        <?php show_breadcrumbs(['Manage Notices' => null], true); ?>

        <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 2rem;">
            <!-- Create Notice -->
            <div class="glass-card" style="padding: 2.5rem;">
                <div class="card-header">
                    <h2 class="text-gradient">Quick Broadcast</h2>
                </div>
                <?php if ($success || isset($_GET['success'])): ?>
                    <div class="badge badge-success" style="width: 100%; margin-bottom: 2rem; padding: 1rem; border-radius: 12px; text-transform: none;">
                        ✅ <?php echo $success ?: $_GET['success']; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" id="notice-form">
                    <input type="hidden" name="add_notice" value="1">
                    <div class="form-group">
                        <label>Notice Title</label>
                        <input type="text" id="title" name="title" class="form-control" required placeholder="e.g. Exam Schedule Update">
                    </div>
                    <div class="form-group">
                        <label>Severity Category</label>
                        <select name="type" class="form-control">
                            <option value="General">Normal Announcement</option>
                            <option value="Urgent">🔴 Urgent Priority</option>
                            <option value="Holiday">🌴 Holiday/Break</option>
                            <option value="Exam">📝 Exam Related</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Broadcast Message</label>
                        <textarea id="content" name="content" class="form-control" rows="5" required placeholder="Enter the detailed announcement here..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block" style="padding: 1.1rem;">Broadcast to Students</button>
                </form>
            </div>

            <!-- Existing View -->
            <div class="glass-card" style="padding: 2.5rem;">
                <div class="card-header">
                    <h2 class="text-gradient">Active Broadcasts</h2>
                </div>
                <div style="display: grid; gap: 1rem;">
                    <?php if ($notices->num_rows > 0): ?>
                        <?php while ($n = $notices->fetch_assoc()): ?>
                            <div style="padding: 1.5rem; border: 1px solid var(--gray-100); border-radius: 16px; background: var(--white); transition: var(--transition);" class="hover-glow">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                                    <?php 
                                        $badgeClass = match($n['type']) {
                                            'Urgent' => 'badge-danger',
                                            'Holiday' => 'badge-warning',
                                            'Exam' => 'badge-primary',
                                            default => 'badge-success'
                                        };
                                    ?>
                                    <span class="badge <?php echo $badgeClass; ?>"><?php echo $n['type']; ?></span>
                                    <a href="?delete=<?php echo $n['notice_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Archive this broadcast permanently?')" style="padding: 0.4rem; min-width: 35px;">🗑️</a>
                                </div>
                                <h3 style="font-size: 1.15rem; font-weight: 800; margin-bottom: 0.75rem; color: var(--gray-900);"><?php echo htmlspecialchars($n['title']); ?></h3>
                                <p style="font-size: 0.95rem; color: var(--gray-600); line-height: 1.5; margin-bottom: 1.5rem;">
                                    <?php echo nl2br(htmlspecialchars($n['content'])); ?>
                                </p>
                                <div style="padding-top: 1rem; border-top: 1px solid var(--gray-100); font-size: 0.8rem; color: var(--gray-400); font-weight: 600; display: flex; justify-content: space-between;">
                                    <span>AUTHORED BY: <?php echo htmlspecialchars($n['author']); ?></span>
                                    <span><?php echo date('M d, Y', strtotime($n['created_at'])); ?></span>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div style="text-align: center; padding: 5rem 2rem; color: var(--gray-400);">
                            <div style="font-size: 4rem; margin-bottom: 1.5rem;">🔕</div>
                            <h3 style="font-weight: 800; color: var(--gray-300);">No Active Broadcasts</h3>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Real-time Form Validation using Toast System -->
    <script>
        document.getElementById('notice-form').addEventListener('submit', function(e) {
            const title = document.getElementById('title').value;
            const content = document.getElementById('content').value;

            if (title.length < 5) {
                e.preventDefault();
                window.showToast("Security: Title is too short for a public broadcast", "danger");
                return;
            }

            if (content.length < 10) {
                e.preventDefault();
                window.showToast("Security: Message content is insufficient", "danger");
                return;
            }

            // If valid, the form continues to submit normally
        });
    </script>
</body>
</html>
