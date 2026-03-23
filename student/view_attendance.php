<?php
require_once '../database/db.php';

if (!is_student_logged_in()) {
    redirect('student_login.php');
}

$student_id = $_SESSION['student_id'];
$month = isset($_GET['month']) ? sanitize_input($_GET['month']) : date('Y-m');

// Get attendance logs
$stmt = $conn->prepare("SELECT a.*, s.subject_name 
                        FROM attendance a 
                        JOIN subjects s ON a.subject_id = s.subject_id 
                        WHERE a.student_id = ? AND a.attendance_date LIKE ? 
                        ORDER BY a.attendance_date ASC");
$month_search = "$month%";
$stmt->bind_param("is", $student_id, $month_search);
$stmt->execute();
$attendance_result = $stmt->get_result();

$logs = [];
$heatmap_data = [];
$stats = ['Present' => 0, 'Absent' => 0, 'Late' => 0, 'Excused' => 0];
while ($row = $attendance_result->fetch_assoc()) {
    $logs[] = $row;
    $stats[$row['status']]++;
    $day = date('j', strtotime($row['attendance_date']));
    $heatmap_data[$day] = $row['status'];
}
$total = array_sum($stats);
$attendance_pct = $total > 0 ? round(($stats['Present'] / $total) * 100, 2) : 0;

// Calendar calculations
$timestamp = strtotime($month . '-01');
$days_in_month = date('t', $timestamp);
$month_name = date('F Y', $timestamp);
$start_day = date('w', $timestamp);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Analytics | ScholarSync</title>
    <link rel="stylesheet" href="../style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="../theme.js"></script>
    <style>
        .heatmap-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 12px;
            margin-top: 2rem;
        }
        .heatmap-day {
            aspect-ratio: 1;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.9rem;
            position: relative;
            background: var(--gray-50);
            border: 1px solid var(--gray-100);
            transition: var(--transition);
        }
        .day-header {
            color: var(--gray-400);
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 900;
            letter-spacing: 0.1em;
            text-align: center;
            padding-bottom: 1rem;
        }
        .status-Present { background: var(--success); color: white; border: none; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.2); }
        .status-Absent { background: var(--danger); color: white; border: none; box-shadow: 0 4px 10px rgba(239, 68, 68, 0.2); }
        .status-Late { background: var(--secondary); color: white; border: none; box-shadow: 0 4px 10px rgba(135, 203, 185, 0.2); }
    </style>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>
    <?php require_once 'includes/sidebar.php'; ?>
    
    <div class="container animate-up">
        <?php show_breadcrumbs(['Attendance Log' => null]); ?>

        <div class="grid-main-side">
            <div class="glass-card" style="padding: 2.5rem;">
                <div class="card-header">
                    <h2 class="text-gradient"><?php echo $month_name; ?> Heatmap</h2>
                    <form method="GET" id="monthForm">
                        <input type="month" name="month" value="<?php echo $month; ?>" class="form-control" onchange="this.form.submit()" style="padding: 0.5rem 1rem; border-radius: 12px; width: 200px;">
                    </form>
                </div>

                <div class="heatmap-grid">
                    <?php 
                    $days = ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'];
                    foreach ($days as $d) echo "<div class='day-header'>$d</div>";
                    
                    for ($i = 0; $i < $start_day; $i++) echo "<div></div>";
                    
                    for ($d = 1; $d <= $days_in_month; $d++) {
                        $status = $heatmap_data[$d] ?? 'Empty';
                        echo "<div class='heatmap-day status-$status'>$d</div>";
                    }
                    ?>
                </div>

                <div style="margin-top: 3rem; display: flex; gap: 2rem; justify-content: center; font-size: 0.85rem; font-weight: 700;">
                    <div style="display: flex; align-items: center; gap: 0.5rem;"><div style="width: 15px; height: 15px; background: var(--success); border-radius: 4px;"></div> Present</div>
                    <div style="display: flex; align-items: center; gap: 0.5rem;"><div style="width: 15px; height: 15px; background: var(--danger); border-radius: 4px;"></div> Absent</div>
                    <div style="display: flex; align-items: center; gap: 0.5rem;"><div style="width: 15px; height: 15px; background: var(--secondary); border-radius: 4px;"></div> Late</div>
                </div>
            </div>

            <div class="glass-card" style="padding: 2.5rem;">
                <div class="card-header">
                    <h2 class="text-gradient">Quick Snapshot</h2>
                </div>
                <div style="text-align: center; margin-bottom: 2rem;">
                    <div style="width: 140px; height: 140px; border-radius: 50%; border: 12px solid var(--primary); display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 1.75rem; font-weight: 900; color: var(--primary);">
                        <?php echo $attendance_pct; ?>%
                    </div>
                    <p style="font-weight: 700; color: var(--gray-600); margin-bottom: 2rem;">Consistent Academic Presence</p>
                </div>

                <div style="display: grid; gap: 1rem;">
                    <div class="stat-card" style="padding: 1.25rem; background: var(--gray-50); border: 1px solid var(--gray-100);">
                        <div style="font-size: 0.75rem; font-weight: 800; color: var(--gray-400);">TOTAL PRESENT</div>
                        <div style="font-size: 1.5rem; font-weight: 800; color: var(--success);"><?php echo $stats['Present']; ?> Days</div>
                    </div>
                    <div class="stat-card" style="padding: 1.25rem; background: var(--gray-50); border: 1px solid var(--gray-100);">
                        <div style="font-size: 0.75rem; font-weight: 800; color: var(--gray-400);">TOTAL ABSENT</div>
                        <div style="font-size: 1.5rem; font-weight: 800; color: var(--danger);"><?php echo $stats['Absent']; ?> Days</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="glass-card" style="margin-top: 3rem; padding: 2.5rem;">
            <div class="card-header">
                <h2 class="text-gradient">Detailed Presence Log</h2>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Sequence</th>
                            <th>Date of Attendance</th>
                            <th>Subject Unit</th>
                            <th>Status Badge</th>
                            <th>Academic Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_reverse($logs) as $index => $log): ?>
                            <tr>
                                <td style="color: var(--gray-400); font-family: monospace;">#<?php echo count($logs) - $index; ?></td>
                                <td style="font-weight: 700;"><?php echo date('M d, Y (D)', strtotime($log['attendance_date'])); ?></td>
                                <td style="font-weight: 600; color: var(--primary);"><?php echo htmlspecialchars($log['subject_name']); ?></td>
                                <td>
                                    <?php 
                                        $cls = match($log['status']) {
                                            'Present' => 'badge-success',
                                            'Absent' => 'badge-danger',
                                            'Late' => 'badge-warning',
                                            default => 'badge-primary'
                                        };
                                    ?>
                                    <span class="badge <?php echo $cls; ?>" style="min-width: 80px; text-align: center;"><?php echo $log['status']; ?></span>
                                </td>
                                <td style="font-size: 0.9rem; color: var(--gray-500);">
                                    <?php echo htmlspecialchars($log['remarks'] ?: 'No institutional remarks provided'); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($logs)): ?>
                            <tr><td colspan="5" style="text-align: center; padding: 5rem; color: var(--gray-300);">No academic records found for this period.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>