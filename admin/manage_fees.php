<?php
require_once '../database/db.php';

if (!is_admin_logged_in()) {
    redirect('admin_login.php');
}

$success = '';
$error = '';

// Handle Adding/Updating Fee
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_fee'])) {
    $student_id = intval($_POST['student_id']);
    $amount_total = floatval($_POST['amount_total']);
    $amount_paid = floatval($_POST['amount_paid']);
    $due_date = sanitize_input($_POST['due_date']);
    
    $status = 'Pending';
    if ($amount_paid >= $amount_total) $status = 'Paid';
    elseif ($amount_paid > 0) $status = 'Partial';

    // Check if record exists
    $check = $conn->prepare("SELECT fee_id FROM fees WHERE student_id = ?");
    $check->bind_param("i", $student_id);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $stmt = $conn->prepare("UPDATE fees SET amount_total = ?, amount_paid = ?, due_date = ?, status = ? WHERE student_id = ?");
        $stmt->bind_param("ddssi", $amount_total, $amount_paid, $due_date, $status, $student_id);
    } else {
        $stmt = $conn->prepare("INSERT INTO fees (student_id, amount_total, amount_paid, due_date, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iddss", $student_id, $amount_total, $amount_paid, $due_date, $status);
    }

    if ($stmt->execute()) {
        $success = "Fee record updated successfully!";
        log_activity('Admin', $_SESSION['admin_id'], 'Updated Fees', "Student ID: $student_id, Total: $amount_total, Paid: $amount_paid");
    } else {
        $error = "Error: " . $conn->error;
    }
}

// Fetch class filter
$class_filter = isset($_GET['class']) ? sanitize_input($_GET['class']) : '';

// Fetch Students and their Fees
$query = "SELECT s.student_id, s.roll_number, s.full_name, s.class, f.amount_total, f.amount_paid, f.due_date, f.status 
          FROM students s 
          LEFT JOIN fees f ON s.student_id = f.student_id 
          WHERE s.status = 'Active'";

if ($class_filter) {
    $query = "SELECT s.student_id, s.roll_number, s.full_name, s.class, f.amount_total, f.amount_paid, f.due_date, f.status 
              FROM students s 
              LEFT JOIN fees f ON s.student_id = f.student_id 
              WHERE s.status = 'Active' AND s.class = '$class_filter'";
}
$query .= " ORDER BY s.roll_number";
$students = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Hub | ScholarSync Nexus</title>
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
            <a href="manage_fees.php" class="sidebar-item active"><span class="sidebar-icon">💰</span> Fee Management</a>
            <a href="manage_resources.php" class="sidebar-item"><span class="sidebar-icon">📚</span> Study Vault</a>
            <a href="audit_logs.php" class="sidebar-item"><span class="sidebar-icon">🛡️</span> Security Logs</a>
            <div style="margin-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1rem;">
                <a href="../logout.php" class="sidebar-item" style="color: var(--danger);"><span class="sidebar-icon">🚪</span> Logout</a>
            </div>
        </div>
    </div>

    <div class="container animate-up">
        <header style="margin-bottom: 3.5rem;">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 1.5rem;">
                <div>
                    <h1 class="text-gradient" style="font-size: clamp(2.5rem, 6vw, 4rem); font-weight: 900; letter-spacing: -0.05em; line-height: 1;">Financial Hub</h1>
                    <p style="color: var(--gray-500); font-size: 1.1rem; margin-top: 1rem; font-weight: 500;">Oversee institutional fiscal flow and student enrollment fees.</p>
                </div>
                <div class="glass-card" style="padding: 1.25rem 2rem; display: flex; align-items: center; gap: 1.5rem; border-color: var(--primary);">
                    <div style="text-align: right;">
                        <div style="font-size: 0.75rem; font-weight: 800; color: var(--gray-400); text-transform: uppercase;">Outstanding Liquidity</div>
                        <?php 
                        $total_pending = $conn->query("SELECT SUM(amount_total - amount_paid) as total FROM fees")->fetch_assoc()['total'] ?: 0;
                        ?>
                        <div style="font-size: 1.5rem; font-weight: 900; color: var(--danger);">$<?php echo number_format($total_pending, 2); ?></div>
                    </div>
                </div>
            </div>
        </header>

        <div class="card">
            <div class="card-header">
                <h2>Fee Matrix</h2>
                <form method="GET" style="display: flex; gap: 1rem; align-items: center;">
                    <label style="font-size: 0.8rem; font-weight: 800; color: var(--gray-400); text-transform: uppercase;">Academic Grade:</label>
                    <select name="class" class="form-control" style="width: 150px; padding: 0.5rem;" onchange="this.form.submit()">
                        <option value="">All Institutional Grades</option>
                        <?php for($i=1; $i<=12; $i++) echo "<option value='$i' ".($class_filter == $i ? 'selected' : '').">Grade $i</option>"; ?>
                    </select>
                </form>
            </div>

            <?php if ($success): ?><div class="badge badge-success" style="width: 100%; margin-bottom: 1.5rem; border-radius: 12px; padding: 1rem;"><?php echo $success; ?></div><?php endif; ?>
            <?php if ($error): ?><div class="badge badge-danger" style="width: 100%; margin-bottom: 1.5rem; border-radius: 12px; padding: 1rem;"><?php echo $error; ?></div><?php endif; ?>
            
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Student Identification</th>
                            <th>Total Assessment</th>
                            <th>Liquidated Amount</th>
                            <th>Arrears</th>
                            <th>Maturity Date</th>
                            <th>Fiscal Status</th>
                            <th style="text-align: right;">Authority Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($s = $students->fetch_assoc()): 
                            $balance = ($s['amount_total'] ?? 0) - ($s['amount_paid'] ?? 0);
                        ?>
                            <tr>
                                <td>
                                    <div style="font-weight: 800; color: var(--gray-900); font-size: 1.1rem;"><?php echo htmlspecialchars($s['full_name']); ?></div>
                                    <div style="font-size: 0.8rem; font-family: monospace; color: var(--primary); font-weight: 800;"><?php echo $s['roll_number']; ?> • Grade <?php echo $s['class']; ?></div>
                                </td>
                                <form method="POST">
                                    <input type="hidden" name="student_id" value="<?php echo $s['student_id']; ?>">
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                                            <span style="color: var(--gray-400);">$</span>
                                            <input type="number" name="amount_total" class="form-control btn-sm" value="<?php echo $s['amount_total'] ?: 0; ?>" style="width: 120px; font-weight: 700;">
                                        </div>
                                    </td>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                                            <span style="color: var(--gray-400);">$</span>
                                            <input type="number" name="amount_paid" class="form-control btn-sm" value="<?php echo $s['amount_paid'] ?: 0; ?>" style="width: 120px; font-weight: 700;">
                                        </div>
                                    </td>
                                    <td>
                                        <span style="font-weight: 900; font-size: 1.1rem; color: <?php echo $balance > 0 ? 'var(--danger)' : 'var(--success)'; ?>">
                                            <?php echo ($balance > 0 ? '-' : '') . '$' . number_format(abs($balance), 2); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <input type="date" name="due_date" class="form-control btn-sm" value="<?php echo $s['due_date']; ?>" style="font-weight: 600;">
                                    </td>
                                    <td>
                                        <span class="badge <?php 
                                            echo match($s['status']) {
                                                'Paid' => 'badge-success',
                                                'Partial' => 'badge-warning',
                                                default => 'badge-danger'
                                            };
                                        ?>" style="padding: 0.5rem 1rem;"><?php echo $s['status'] ?: 'Pending'; ?></span>
                                    </td>
                                    <td style="text-align: right;">
                                        <button type="submit" name="update_fee" class="btn btn-primary btn-sm" style="padding: 0.7rem 1.25rem;">📝 Finalize Log</button>
                                    </td>
                                </form>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
