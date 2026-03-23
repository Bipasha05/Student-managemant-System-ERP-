<?php
require_once '../database/db.php';

if (!is_student_logged_in()) {
    redirect('student_login.php');
}

$student_id = $_SESSION['student_id'];

// Get student statistics
$stats = [];

// Total subjects
$result = $conn->query("SELECT COUNT(DISTINCT subject_id) as total FROM marks WHERE student_id = $student_id");
$stats['total_subjects'] = $result->fetch_assoc()['total'];

// Average marks
$result = $conn->query("SELECT AVG((marks_obtained/max_marks)*100) as avg FROM marks WHERE student_id = $student_id");
$avg_result = $result->fetch_assoc();
$stats['average_marks'] = $avg_result['avg'] ? round($avg_result['avg'], 2) : 0;

// Attendance percentage
$result = $conn->query("SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present
    FROM attendance WHERE student_id = $student_id");
$att_data = $result->fetch_assoc();
$stats['attendance_pct'] = $att_data['total'] > 0 ? round(($att_data['present'] / $att_data['total']) * 100, 2) : 0;

// Recent marks for Chart
$marks_chart_query = $conn->query("SELECT m.marks_obtained, m.max_marks, s.subject_name 
                                  FROM marks m 
                                  JOIN subjects s ON m.subject_id = s.subject_id 
                                  WHERE m.student_id = $student_id 
                                  ORDER BY m.exam_date DESC LIMIT 6");
$subj_labels = [];
$subj_marks = [];
while($row = $marks_chart_query->fetch_assoc()){
    $subj_labels[] = $row['subject_name'];
    $subj_marks[] = ($row['marks_obtained'] / $row['max_marks']) * 100;
}
$subj_labels = array_reverse($subj_labels);
$subj_marks = array_reverse($subj_marks);

// Student info
$student_info = $conn->query("SELECT full_name, email, class, section, roll_number, admission_date FROM students WHERE student_id = $student_id")->fetch_assoc();

// Get Latest Notices
$notices = $conn->query("SELECT * FROM notices ORDER BY created_at DESC LIMIT 3");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ScholarSync Nexus | Student Portal</title>
    <link rel="stylesheet" href="../style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="../theme.js"></script>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>
    <?php require_once 'includes/sidebar.php'; ?>

    <main class="container animate-up">
        <!-- New Welcome Strategy Card -->
        <div class="glass-card" style="padding: 3rem; margin-bottom: 3rem; border-radius: var(--radius-xl); background: linear-gradient(135deg, var(--primary), var(--secondary)); color: white; border: none; box-shadow: 0 20px 40px rgba(86, 157, 170, 0.2);">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 2rem;">
                <div>
                    <?php
                    $hour = date('H');
                    $greeting = "Welcome Back";
                    if ($hour < 12) $greeting = "Good Morning ☀️";
                    else if ($hour < 17) $greeting = "Good Afternoon ⛅";
                    else $greeting = "Good Evening 🌙";
                    $name = explode(' ', $student_info['full_name'])[0];
                    ?>
                    <h1 class="hero-text" style="color: white; margin-bottom: 0.5rem;"><?php echo $greeting; ?>, <?php echo $name; ?>!</h1>
                    <p class="sub-text">Ready to conquer your academic goals today? Your current attendance stands at <span style="font-weight: 900; background: rgba(255,255,255,0.2); padding: 2px 8px; border-radius: 4px;"><?php echo $stats['attendance_pct']; ?>%</span>.</p>
                </div>
                <div class="hide-mobile" style="font-size: 5rem; opacity: 0.8; filter: drop-shadow(0 10px 15px rgba(0,0,0,0.1));">💪</div>
            </div>
        </div>

    <div class="container animate-up">
        <?php show_breadcrumbs(['Dashboard' => null]); ?>
        <!-- Dashboard Content -->

        <!-- Stats Grid -->
        <div class="dashboard-grid">
            <div class="stat-card primary">
                <span class="label-text" style="color: white; opacity: 0.8;">Academic Standing</span>
                <div class="stat-value"><?php echo $stats['average_marks']; ?>%</div>
                <div style="font-size: var(--font-size-xs); font-weight: 600; opacity: 0.8;">Overall Performance</div>
            </div>
            
            <div class="stat-card success">
                <span class="label-text" style="color: white; opacity: 0.8;">Attendance Rate</span>
                <div class="stat-value"><?php echo $stats['attendance_pct']; ?>%</div>
                <div style="font-size: var(--font-size-xs); font-weight: 600; opacity: 0.8;"><?php echo $stats['attendance_pct'] >= 75 ? 'Excellent Presence' : 'Requires Attention'; ?></div>
            </div>
            
            <div class="stat-card info">
                <span class="stat-label">Active Units</span>
                <div class="stat-value"><?php echo $stats['total_subjects']; ?></div>
                <div style="font-size: 0.85rem; font-weight: 600; opacity: 0.8;">Subjects Enrolled</div>
            </div>
        </div>

        <!-- Notice Board -->
        <?php if ($notices->num_rows > 0): ?>
            <div class="card" style="border: 2px solid var(--primary-glow); background: var(--gray-50);">
                <div class="card-header">
                    <h2 style="display: flex; align-items: center; gap: 1rem;">
                        <span style="font-size: 2rem;">📢</span> Institutional Notices
                    </h2>
                    <span class="badge badge-primary">Latest Updates</span>
                </div>
                <div class="dashboard-grid" style="margin-bottom: 0;">
                    <?php while ($n = $notices->fetch_assoc()): ?>
                        <div class="glass-card" style="padding: 2rem; background: var(--white);">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 1.5rem; align-items: center;">
                                <span class="badge <?php 
                                    echo match($n['type']) {
                                        'Urgent' => 'badge-danger',
                                        'Holiday' => 'badge-warning',
                                        'Exam' => 'badge-primary',
                                        default => 'badge-success'
                                    };
                                ?>"><?php echo $n['type']; ?></span>
                                <span style="font-size: 0.85rem; color: var(--gray-400); font-weight: 600;"><?php echo date('M d', strtotime($n['created_at'])); ?></span>
                            </div>
                            <h3 style="font-size: 1.25rem; font-weight: 800; margin-bottom: 1rem; color: var(--gray-900);"><?php echo htmlspecialchars($n['title']); ?></h3>
                            <p style="font-size: 0.95rem; color: var(--gray-500); line-height: 1.6; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                <?php echo htmlspecialchars($n['content']); ?>
                            </p>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="grid-main-side">
            <!-- Performance Chart -->
            <div class="card">
                <div class="card-header">
                    <h2>Performance Analysis</h2>
                    <span class="badge badge-success">Academic Insights</span>
                </div>
                <div style="padding: 1rem 0;">
                    <canvas id="performanceChart" height="300"></canvas>
                </div>
            </div>

            <!-- Quick Operation Workspace -->
            <div class="card">
                <div class="card-header">
                    <h2>Operation Hub</h2>
                </div>
                <div style="display: grid; grid-template-columns: repeat(minmax(120px, 1fr), 2); gap: 1rem; padding-top: 1rem;">
                    <a href="view_attendance.php" class="glass-card" style="padding: 1.5rem; text-decoration: none; text-align: center; background: var(--gray-50); border: 1.5px solid var(--gray-100);">
                        <div style="font-size: 1.75rem; margin-bottom: 0.75rem;">📅</div>
                        <div class="label-text" style="color: var(--primary); font-size: 0.7rem;">Attendance</div>
                    </a>
                    <a href="view_marks.php" class="glass-card" style="padding: 1.5rem; text-decoration: none; text-align: center; background: var(--gray-50); border: 1.5px solid var(--gray-100);">
                        <div style="font-size: 1.75rem; margin-bottom: 0.75rem;">📊</div>
                        <div class="label-text" style="color: var(--primary); font-size: 0.7rem;">Analytics</div>
                    </a>
                    <a href="view_fees.php" class="glass-card" style="padding: 1.5rem; text-decoration: none; text-align: center; background: var(--gray-50); border: 1.5px solid var(--gray-100);">
                        <div style="font-size: 1.75rem; margin-bottom: 0.75rem;">💳</div>
                        <div class="label-text" style="color: var(--primary); font-size: 0.7rem;">Finance</div>
                    </a>
                    <a href="view_student_profile.php" class="glass-card" style="padding: 1.5rem; text-decoration: none; text-align: center; background: var(--gray-50); border: 1.5px solid var(--gray-100);">
                        <div style="font-size: 1.75rem; margin-bottom: 0.75rem;">👤</div>
                        <div class="label-text" style="color: var(--primary); font-size: 0.7rem;">Registry</div>
                    </a>
                </div>
                <div style="margin-top: 2rem; padding: 1.5rem; background: var(--gray-900); border-radius: 16px; color: white;">
                    <span class="label-text" style="color: rgba(255,255,255,0.4); margin-bottom: 0.5rem; display: block;">Active Portal</span>
                    <div style="font-weight: 700; font-size: 1.1rem;"><?php echo htmlspecialchars($student_info['full_name']); ?></div>
                    <div style="font-size: 0.8rem; opacity: 0.6; margin-top: 0.2rem;"><?php echo htmlspecialchars($student_info['email']); ?></div>
                </div>
            </div>
        </div>
    </div>


    <script>
        const perfCtx = document.getElementById('performanceChart').getContext('2d');
        new Chart(perfCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($subj_labels); ?>,
                datasets: [{
                    label: 'Academic Growth (%)',
                    data: <?php echo json_encode($subj_marks); ?>,
                    borderColor: '#569DAA',
                    backgroundColor: 'rgba(86, 157, 170, 0.1)',
                    fill: true,
                    tension: 0.45,
                    borderWidth: 4,
                    pointBackgroundColor: '#569DAA',
                    pointRadius: 6,
                    pointHoverRadius: 9
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { 
                        beginAtZero: true, 
                        max: 100,
                        grid: { borderDash: [6, 6] } 
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
</body>
</html>