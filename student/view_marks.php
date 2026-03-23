<?php
require_once '../database/db.php';

if (!is_student_logged_in()) {
    redirect('student_login.php');
}

$student_id = $_SESSION['student_id'];
$academic_year = isset($_GET['academic_year']) ? sanitize_input($_GET['academic_year']) : (date('Y') . '-' . (date('Y') + 1));
$exam_type = isset($_GET['exam_type']) ? sanitize_input($_GET['exam_type']) : 'Final';

// Get marks
$stmt = $conn->prepare("SELECT m.*, s.subject_name, s.subject_code, s.pass_marks 
                        FROM marks m 
                        JOIN subjects s ON m.subject_id = s.subject_id 
                        WHERE m.student_id = ? AND m.academic_year = ? AND m.exam_type = ?
                        ORDER BY s.subject_name");
$stmt->bind_param("iss", $student_id, $academic_year, $exam_type);
$stmt->execute();
$marks_result = $stmt->get_result();

// Summary stats
$total_obtained = 0;
$total_max = 0;
$count = 0;
$passed = 0;
$marks_data = [];
while ($row = $marks_result->fetch_assoc()) {
    $marks_data[] = $row;
    $total_obtained += $row['marks_obtained'];
    $total_max += $row['max_marks'];
    if ($row['marks_obtained'] >= $row['pass_marks']) $passed++;
    $count++;
}

$percentage = $total_max > 0 ? round(($total_obtained / $total_max) * 100, 2) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Results | ScholarSync</title>
    <link rel="stylesheet" href="../style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="../theme.js"></script>
    <style>
        @media print {
            .navbar, form, .btn, #marksRadarChart, .sidebar, .sidebar-overlay { display: none !important; }
            .container { padding: 0 !important; max-width: 100% !important; margin: 0 !important; }
            .glass-card { box-shadow: none !important; border: 1px solid #eee !important; background: white !important; }
            body { background: white !important; }
            .badge { border: 1px solid #000 !important; color: black !important; }
            .text-gradient { background: none !important; color: black !important; -webkit-text-fill-color: initial !important; }
        }
    </style>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>
    <?php require_once 'includes/sidebar.php'; ?>

    <div class="container animate-up">
        <?php show_breadcrumbs(['Academic Results' => null]); ?>

        <div class="glass-card" style="padding: 2.5rem;">
            <div class="card-header" style="margin-bottom: 2.5rem;">
                <h2 class="text-gradient">Performance Summary</h2>
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <span class="badge badge-primary"><?php echo $academic_year; ?></span>
                    <button onclick="window.print()" class="btn btn-secondary btn-sm" style="padding: 0.5rem 1rem;">🖨️ Generate Report</button>
                </div>
            </div>

            <!-- Enhanced Filters -->
            <form method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; margin-bottom: 3rem; background: var(--gray-50); padding: 2rem; border-radius: 20px; border: 1px solid var(--gray-100);">
                <div class="form-group" style="margin-bottom: 0;">
                    <label style="font-weight: 800; color: var(--gray-500); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; display: block; margin-bottom: 0.75rem;">Session Year</label>
                    <select name="academic_year" class="form-control" onchange="this.form.submit()" style="background: white;">
                        <option value="2023-2024" <?php echo $academic_year == '2023-2024' ? 'selected' : ''; ?>>2023-2024</option>
                        <option value="2024-2025" <?php echo $academic_year == '2024-2025' ? 'selected' : ''; ?>>2024-2025</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label style="font-weight: 800; color: var(--gray-500); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; display: block; margin-bottom: 0.75rem;">Term/Cycle</label>
                    <select name="exam_type" class="form-control" onchange="this.form.submit()" style="background: white;">
                        <?php foreach(['Unit Test 1', 'Unit Test 2', 'Mid Term', 'Final'] as $et) echo "<option value='$et' ".($exam_type == $et ? 'selected' : '').">$et</option>"; ?>
                    </select>
                </div>
            </form>

            <?php if ($count > 0): ?>
                <div class="dashboard-grid" style="margin-bottom: 3rem;">
                    <div class="stat-card" style="background: var(--primary); color: white;">
                        <div style="font-size: 0.75rem; font-weight: 800; opacity: 0.8; letter-spacing: 0.1em;">AGGREGATE SCORE</div>
                        <div style="font-size: 2rem; font-weight: 900; margin-top: 0.5rem;"><?php echo $total_obtained; ?> / <?php echo $total_max; ?></div>
                    </div>
                    <div class="stat-card" style="background: var(--secondary); color: white;">
                        <div style="font-size: 0.75rem; font-weight: 800; opacity: 0.8; letter-spacing: 0.1em;">PERCENTILE RANK</div>
                        <div style="font-size: 2rem; font-weight: 900; margin-top: 0.5rem;"><?php echo $percentage; ?>%</div>
                    </div>
                    <div class="stat-card" style="background: <?php echo $passed == $count ? 'var(--info)' : 'var(--danger)'; ?>; color: white;">
                        <div style="font-size: 0.75rem; font-weight: 800; opacity: 0.8; letter-spacing: 0.1em;">FINAL STANCE</div>
                        <div style="font-size: 2rem; font-weight: 900; margin-top: 0.5rem;"><?php echo $passed == $count ? 'QUALIFIED' : 'PROMOTED'; ?></div>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1.2fr 1.8fr; gap: 3rem; align-items: start;">
                    <div class="glass-card" style="padding: 1.5rem; border: 1px solid var(--gray-100); box-shadow: none;">
                        <h4 style="text-align: center; margin-bottom: 1.5rem; color: var(--gray-400); font-size: 0.8rem; font-weight: 900; text-transform: uppercase;">Aptitude Radar</h4>
                        <canvas id="marksRadarChart"></canvas>
                    </div>

                    <div class="table-responsive">
                        <table style="border-collapse: separate; border-spacing: 0 10px; margin-top: -10px;">
                            <thead>
                                <tr style="background: none;">
                                    <th style="background: none; color: var(--gray-400); font-size: 0.75rem;">SUBJECT UNIT</th>
                                    <th style="background: none; color: var(--gray-400); font-size: 0.75rem;">SCORE</th>
                                    <th style="background: none; color: var(--gray-400); font-size: 0.75rem;">CAP</th>
                                    <th style="background: none; color: var(--gray-400); font-size: 0.75rem;">OUTCOME</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($marks_data as $m): 
                                    $is_pass = $m['marks_obtained'] >= $m['pass_marks'];
                                ?>
                                    <tr style="background: var(--white); box-shadow: 0 4px 15px rgba(0,0,0,0.02); transition: transform 0.2s;" class="hover-up">
                                        <td style="border-radius: 12px 0 0 12px; padding: 1.5rem;">
                                            <div style="font-weight: 800; color: var(--gray-800);"><?php echo htmlspecialchars($m['subject_name']); ?></div>
                                            <div style="font-size: 0.7rem; color: var(--primary); font-weight: 700; opacity: 0.6; margin-top: 0.2rem;"><?php echo $m['subject_code']; ?></div>
                                        </td>
                                        <td style="font-weight: 900; font-size: 1.15rem; color: <?php echo $is_pass ? 'var(--primary)' : 'var(--danger)'; ?>;">
                                            <?php echo $m['marks_obtained']; ?>
                                        </td>
                                        <td style="color: var(--gray-400); font-weight: 600;"><?php echo $m['max_marks']; ?></td>
                                        <td style="border-radius: 0 12px 12px 0;">
                                            <span class="badge <?php echo $is_pass ? 'badge-primary' : 'badge-danger'; ?>" style="width: 70px; text-align: center; padding: 0.5rem;">
                                                <?php echo $is_pass ? 'PASS' : 'FAIL'; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 8rem 2rem; color: var(--gray-400); background: var(--gray-50); border-radius: 24px; border: 2px dashed var(--gray-200);">
                    <div style="font-size: 5rem; margin-bottom: 1.5rem; opacity: 0.5;">📉</div>
                    <h3 style="font-weight: 900; color: var(--gray-300);">Metrics Pending Publication</h3>
                    <p style="font-weight: 600;">The academic council has not yet uploaded results for <strong><?php echo $exam_type; ?></strong>.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        <?php if ($count > 0): ?>
        const radarCtx = document.getElementById('marksRadarChart').getContext('2d');
        new Chart(radarCtx, {
            type: 'radar',
            data: {
                labels: <?php echo json_encode(array_column($marks_data, 'subject_name')); ?>,
                datasets: [{
                    label: 'Score Intensity',
                    data: <?php echo json_encode(array_map(function($m) { return ($m['marks_obtained']/$m['max_marks'])*100; }, $marks_data)); ?>,
                    backgroundColor: 'rgba(86, 157, 170, 0.2)',
                    borderColor: '#569DAA',
                    pointBackgroundColor: '#569DAA',
                    pointRadius: 4,
                    borderWidth: 3
                }]
            },
            options: {
                scales: {
                    r: {
                        beginAtZero: true,
                        max: 100,
                        angleLines: { color: 'rgba(0,0,0,0.05)' },
                        grid: { color: 'rgba(0,0,0,0.05)' },
                        ticks: { display: false }
                    }
                },
                plugins: { legend: { display: false } }
            }
        });
        <?php endif; ?>
    </script>
</body>
</html>