<?php
require_once '../database/db.php';

// Check if admin is logged in
if (!is_admin_logged_in()) {
    redirect('admin_login.php');
}

// Get statistics
$stats = [];

// Total students
$result = $conn->query("SELECT COUNT(*) as total FROM students WHERE status = 'Active'");
$stats['total_students'] = $result->fetch_assoc()['total'];

// Total subjects
$result = $conn->query("SELECT COUNT(*) as total FROM subjects");
$stats['total_subjects'] = $result->fetch_assoc()['total'];

// Total classes
$result = $conn->query("SELECT COUNT(DISTINCT class) as total FROM students WHERE status = 'Active'");
$stats['total_classes'] = $result->fetch_assoc()['total'];

// Today's attendance count
$today = date('Y-m-d');
$result = $conn->query("SELECT COUNT(DISTINCT student_id) as total FROM attendance WHERE attendance_date = '$today'");
$stats['today_attendance'] = $result->fetch_assoc()['total'];

// Total Pending Fees
$result = $conn->query("SELECT SUM(amount_total - amount_paid) as total FROM fees");
$stats['pending_fees'] = $result->fetch_assoc()['total'] ?: 0;

// Recent students
$recent_students = $conn->query("SELECT student_id, roll_number, full_name, class, section, admission_date 
                                 FROM students 
                                 WHERE status = 'Active' 
                                 ORDER BY admission_date DESC 
                                 LIMIT 5");

// Get class-wise student count for Chart
$class_data_query = $conn->query("SELECT class, COUNT(*) as count FROM students WHERE status = 'Active' GROUP BY class ORDER BY class");
$class_labels = [];
$class_counts = [];
while($row = $class_data_query->fetch_assoc()){
    $class_labels[] = "Class " . $row['class'];
    $class_counts[] = $row['count'];
}

// Get attendance trends (last 7 days)
$attendance_trend_query = $conn->query("SELECT attendance_date, COUNT(*) as count FROM attendance GROUP BY attendance_date ORDER BY attendance_date DESC LIMIT 7");
$att_labels = [];
$att_counts = [];
while($row = $attendance_trend_query->fetch_assoc()){
    $att_labels[] = date('M d', strtotime($row['attendance_date']));
    $att_counts[] = $row['count'];
}
$att_labels = array_reverse($att_labels);
$att_counts = array_reverse($att_counts);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ScholarSync Nexus | Admin Authority</title>
    <link rel="stylesheet" href="../style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="../theme.js"></script>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>
    <?php require_once 'includes/sidebar.php'; ?>

    <div class="container animate-up">
        <?php show_breadcrumbs([], true); ?>
        <header style="margin-bottom: 3.5rem; display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 1.5rem;">
            <div>
                <h1 style="font-size: clamp(2rem, 5vw, 3.5rem); font-weight: 900; letter-spacing: -0.05em; line-height: 1.1;">
                    <span class="text-gradient">Welcome Back,</span><br>
                    <span style="color: var(--gray-900)">System Administrator</span>
                </h1>
                <p style="color: var(--gray-500); font-size: 1.1rem; margin-top: 1rem; font-weight: 500;">Institutional oversight at your fingertips.</p>
            </div>
            <div class="glass-card" style="padding: 1rem 1.5rem; display: flex; align-items: center; gap: 1rem;">
                <div style="width: 12px; height: 12px; background: var(--success); border-radius: 50%; box-shadow: 0 0 10px var(--success);"></div>
                <span style="font-weight: 700; font-size: 0.9rem; color: var(--gray-700);">SYSTEM OPERATIONAL</span>
            </div>
        </header>

        <!-- Statistics Cards -->
        <div class="dashboard-grid">
            <div class="stat-card primary">
                <span class="stat-label">Total Students</span>
                <div class="stat-value"><?php echo number_format($stats['total_students']); ?></div>
                <div style="font-size: 0.85rem; font-weight: 600; opacity: 0.8;">Active Enrollments</div>
            </div>
            
            <div class="stat-card success">
                <span class="stat-label">Total Subjects</span>
                <div class="stat-value"><?php echo number_format($stats['total_subjects']); ?></div>
                <div style="font-size: 0.85rem; font-weight: 600; opacity: 0.8;">Course Catalog</div>
            </div>
            
            <div class="stat-card warning">
                <span class="stat-label">Active Classes</span>
                <div class="stat-value"><?php echo $stats['total_classes']; ?></div>
                <div style="font-size: 0.85rem; font-weight: 600; opacity: 0.8;">Academic Grades</div>
            </div>
            
            <div class="stat-card info">
                <span class="stat-label">Pending Fees</span>
                <div class="stat-value">₹<?php echo number_format($stats['pending_fees'], 0); ?></div>
                <div style="font-size: 0.85rem; font-weight: 600; opacity: 0.8;">Accounts Receivable</div>
            </div>
        </div>

        <div class="grid-main-side" style="margin-bottom: 3rem;">
            <!-- Charts Section -->
            <div class="card">
                <div class="card-header">
                    <h2>Attendance Trends</h2>
                    <span class="badge badge-primary">Last 7 Days</span>
                </div>
                <canvas id="attendanceChart" height="280"></canvas>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>Class Distribution</h2>
                </div>
                <div style="height: 280px; display: flex; align-items: center; justify-content: center;">
                    <canvas id="classChart"></canvas>
                </div>
            </div>
        </div>

        <div class="grid-main-side">
            <!-- Recent Students -->
            <div class="card">
                <div class="card-header">
                    <h2>Recent Admissions</h2>
                    <a href="view_all_students.php" class="btn btn-secondary btn-sm">Manage All</a>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Roll Number</th>
                                <th>Student Name</th>
                                <th>Class & Section</th>
                                <th>Admission Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($recent_students->num_rows > 0): ?>
                                <?php while ($student = $recent_students->fetch_assoc()): ?>
                                    <tr>
                                        <td><span style="font-family: monospace; font-weight: 800; color: var(--primary);"><?php echo htmlspecialchars($student['roll_number']); ?></span></td>
                                        <td style="font-weight: 700;"><?php echo htmlspecialchars($student['full_name']); ?></td>
                                        <td>
                                            <span class="badge badge-primary">Class <?php echo htmlspecialchars($student['class']); ?>-<?php echo htmlspecialchars($student['section']); ?></span>
                                        </td>
                                        <td style="color: var(--gray-500);"><?php echo date('M d, Y', strtotime($student['admission_date'])); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align: center; padding: 4rem; color: var(--gray-400);">
                                        <div style="font-size: 3rem; margin-bottom: 1rem;">📂</div>
                                        No recent admissions found.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Quick Actions Sidebar -->
            <div class="card" style="background: var(--gray-900); border: none;">
                <div class="card-header" style="border-bottom-color: rgba(255,255,255,0.05);">
                    <h2 style="color: white;">Quick Authority</h2>
                </div>
                <div style="display: grid; gap: 1rem;">
                    <a href="add_student.php" class="btn btn-primary btn-block" style="justify-content: flex-start; padding: 1.25rem;">
                        <span style="font-size: 1.5rem;">👤</span>
                        <div style="text-align: left;">
                            <div style="font-weight: 700;">Add Student</div>
                            <div style="font-size: 0.75rem; opacity: 0.7;">New academic entry</div>
                        </div>
                    </a>
                    <a href="upload_marks.php" class="btn btn-success btn-block" style="justify-content: flex-start; padding: 1.25rem;">
                        <span style="font-size: 1.5rem;">📈</span>
                        <div style="text-align: left;">
                            <div style="font-weight: 700;">Upload Marks</div>
                            <div style="font-size: 0.75rem; opacity: 0.7;">Publish exam results</div>
                        </div>
                    </a>
                    <a href="upload_attendance.php" class="btn btn-primary btn-block" style="justify-content: flex-start; background: linear-gradient(135deg, #6366f1, #a855f7); padding: 1.25rem;">
                        <span style="font-size: 1.5rem;">📅</span>
                        <div style="text-align: left;">
                            <div style="font-weight: 700;">Mark Attendance</div>
                            <div style="font-size: 0.75rem; opacity: 0.7;">Daily presence check</div>
                        </div>
                    </a>
                    <a href="manage_notices.php" class="btn btn-primary btn-block" style="justify-content: flex-start; background: linear-gradient(135deg, #f59e0b, #ef4444); padding: 1.25rem;">
                        <span style="font-size: 1.5rem;">📢</span>
                        <div style="text-align: left;">
                            <div style="font-weight: 700;">Broadcast Notice</div>
                            <div style="font-size: 0.75rem; opacity: 0.7;">Post to digital board</div>
                        </div>
                    </a>
                    <a href="manage_fees.php" class="btn btn-primary btn-block" style="justify-content: flex-start; background: linear-gradient(135deg, #10b981, #059669); padding: 1.25rem;">
                        <span style="font-size: 1.5rem;">💰</span>
                        <div style="text-align: left;">
                            <div style="font-weight: 700;">Fee Ledger</div>
                            <div style="font-size: 0.75rem; opacity: 0.7;">Accounts management</div>
                        </div>
                    </a>
                    <a href="import_students.php" class="btn btn-secondary btn-block" style="justify-content: flex-start; background: rgba(255,255,255,0.05); color: white; padding: 1.25rem;">
                        <span style="font-size: 1.5rem;">⚡</span>
                        <div style="text-align: left;">
                            <div style="font-weight: 700;">Bulk Import</div>
                            <div style="font-size: 0.75rem; opacity: 0.7;">Import wizard tool</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>


    <script>
        const attCtx = document.getElementById('attendanceChart').getContext('2d');
        new Chart(attCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($att_labels); ?>,
                datasets: [{
                    label: 'Students Present',
                    data: <?php echo json_encode($att_counts); ?>,
                    borderColor: '#569DAA',
                    backgroundColor: 'rgba(86, 157, 170, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 4,
                    pointBackgroundColor: '#569DAA',
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { borderDash: [5, 5] } },
                    x: { grid: { display: false } }
                }
            }
        });

        // Class Distribution Chart
        const classCtx = document.getElementById('classChart').getContext('2d');
        new Chart(classCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($class_labels); ?>,
                datasets: [{
                    data: <?php echo json_encode($class_counts); ?>,
                    backgroundColor: [
                        '#569DAA', '#87CBB9', '#B9EDDD', '#577D86', '#475569', '#cbd5e1'
                    ],
                    borderWidth: 0,
                    hoverOffset: 25
                }]
            },
            options: {
                responsive: true,
                cutout: '75%',
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, padding: 30, font: { weight: 'bold' } } }
                }
            }
        });
    </script>
</body>
</html>