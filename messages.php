<?php
require_once 'database/db.php';

// Unified Messaging Inbox for Admins and Students
$user_id = 0;
$user_type = '';

if (is_admin_logged_in()) {
    $user_id = $_SESSION['admin_id'];
    $user_type = 'Admin';
} elseif (is_student_logged_in()) {
    $user_id = $_SESSION['student_id'];
    $user_type = 'Student';
} else {
    redirect('index.php');
}

$success = '';
$error = '';

// Handle Sending Message
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
    $receiver_id = intval($_POST['receiver_id']);
    $receiver_type = sanitize_input($_POST['receiver_type']);
    $subject = sanitize_input($_POST['subject']);
    $message = sanitize_input($_POST['message']);
    
    $stmt = $conn->prepare("INSERT INTO messages (sender_id, sender_type, receiver_id, receiver_type, subject, message) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isisss", $user_id, $user_type, $receiver_id, $receiver_type, $subject, $message);
    
    if ($stmt->execute()) {
        $success = "Message transmitted successfully through the Nexus.";
        log_activity($user_type, $user_id, 'Sent Message', "To $receiver_type ID: $receiver_id");
    } else {
        $error = "Transmission failure: " . $conn->error;
    }
}

// Fetch Inbox
$inbox = $conn->query("SELECT * FROM messages WHERE receiver_id = $user_id AND receiver_type = '$user_type' ORDER BY created_at DESC");

// Fetch Potential Receivers (Simplified: Admins see students, Students see admins)
if ($user_type == 'Admin') {
    $receivers = $conn->query("SELECT student_id as id, full_name as name, 'Student' as type FROM students WHERE status = 'Active'");
} else {
    $receivers = $conn->query("SELECT admin_id as id, full_name as name, 'Admin' as type FROM admins");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Communications | ScholarSync Nexus</title>
    <link rel="stylesheet" href="style.css">
    <script src="theme.js"></script>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-content">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div id="hamburger" class="hamburger">
                    <span></span><span></span><span></span>
                </div>
                <a href="<?php echo $user_type == 'Admin' ? 'admin/admin_dashboard.php' : 'student/student_dashboard.php'; ?>" class="navbar-brand">
                    <span style="background: var(--primary); color: white; padding: 0.2rem 0.6rem; border-radius: 8px; margin-right: 0.5rem; font-weight: 900;">SSN</span> ScholarSync Nexus
                </a>
            </div>
            <div class="navbar-menu">
                <button id="theme-toggle" class="btn btn-secondary btn-sm" style="padding: 0.5rem; border-radius: 12px; min-width: 40px;">
                    <span id="theme-icon">🌙</span>
                </button>
            </div>
        </div>
    </nav>

    <div id="sidebar-overlay" class="sidebar-overlay"></div>
    <div id="sidebar" class="sidebar">
        <div class="sidebar-header" style="border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 1.5rem; margin-bottom: 2rem;">
            <div>
                <h2 style="color: white; margin: 0; font-size: 1.2rem; letter-spacing: 0.1em; text-transform: uppercase;">ScholarSync Portal</h2>
                <span style="color: var(--primary); font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em;">Communications Hub</span>
            </div>
            <div id="close-sidebar" style="cursor: pointer; font-size: 1.5rem; color: rgba(255,255,255,0.5);">&times;</div>
        </div>
        <div class="sidebar-menu">
            <a href="<?php echo $user_type == 'Admin' ? 'admin/admin_dashboard.php' : 'student/student_dashboard.php'; ?>" class="sidebar-item"><span class="sidebar-icon">📊</span> Dashboard</a>
            <a href="messages.php" class="sidebar-item active"><span class="sidebar-icon">✉️</span> Messages</a>
            <div style="margin-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1rem;">
                <a href="logout.php" class="sidebar-item" style="color: var(--danger);"><span class="sidebar-icon">🚪</span> Logout</a>
            </div>
        </div>
    </div>

    <div class="container animate-up">
        <header style="margin-bottom: 3.5rem;">
            <h1 class="text-gradient" style="font-size: 3rem; font-weight: 900;">Nexus Comms</h1>
            <p style="color: var(--gray-500); font-size: 1.1rem; font-weight: 500;">Secure, encrypted internal communication channel.</p>
        </header>

        <div class="grid-main-side">
            <div class="card">
                <div class="card-header">
                    <h2>Incoming Transmissions</h2>
                    <span class="badge badge-primary"><?php echo $inbox->num_rows; ?> Messages</span>
                </div>

                <?php if ($inbox->num_rows > 0): ?>
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <?php while ($msg = $inbox->fetch_assoc()): ?>
                            <div class="glass-card" style="padding: 1.5rem; border-left: 4px solid var(--primary);">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                                    <div>
                                        <div style="font-size: 0.75rem; font-weight: 900; color: var(--primary); text-transform: uppercase;">From: <?php echo $msg['sender_type']; ?></div>
                                        <h3 style="font-weight: 800; color: var(--gray-900);"><?php echo htmlspecialchars($msg['subject']); ?></h3>
                                    </div>
                                    <div style="font-size: 0.8rem; color: var(--gray-400); font-weight: 600;"><?php echo date('M d, H:i', strtotime($msg['created_at'])); ?></div>
                                </div>
                                <p style="color: var(--gray-600); line-height: 1.6;"><?php echo nl2br(htmlspecialchars($msg['message'])); ?></p>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div style="text-align: center; padding: 4rem; color: var(--gray-400);">No incoming transmissions detected in your inbox.</div>
                <?php endif; ?>
            </div>

            <div class="card" style="position: sticky; top: 100px;">
                <div class="card-header">
                    <h2>Initialize Transmission</h2>
                </div>
                
                <?php if ($success): ?><div class="badge badge-success" style="width: 100%; margin-bottom: 1rem;"><?php echo $success; ?></div><?php endif; ?>
                <?php if ($error): ?><div class="badge badge-danger" style="width: 100%; margin-bottom: 1rem;"><?php echo $error; ?></div><?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label>Receiver Entity</label>
                        <select name="receiver_id" class="form-control" required>
                            <?php while ($r = $receivers->fetch_assoc()): ?>
                                <option value="<?php echo $r['id']; ?>"><?php echo htmlspecialchars($r['name']); ?> (<?php echo $r['type']; ?>)</option>
                            <?php endwhile; ?>
                        </select>
                        <input type="hidden" name="receiver_type" value="<?php echo $user_type == 'Admin' ? 'Student' : 'Admin'; ?>">
                    </div>
                    <div class="form-group">
                        <label>Protocol Subject</label>
                        <input type="text" name="subject" class="form-control" placeholder="Brief subject line..." required>
                    </div>
                    <div class="form-group">
                        <label>Transmission Content</label>
                        <textarea name="message" class="form-control" rows="5" placeholder="Compose your message here..." required></textarea>
                    </div>
                    <button type="submit" name="send_message" class="btn btn-primary btn-block">🚀 Transmit Signal</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
