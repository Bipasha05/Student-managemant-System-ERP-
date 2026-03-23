<?php
require_once '../database/db.php';

if (!is_student_logged_in()) {
    redirect('student_login.php');
}

$student_id = $_SESSION['student_id'];

// Fetch Basic Details
$stmt = $conn->prepare("SELECT * FROM students WHERE student_id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

// Fetch Marks Summary
$marks = $conn->query("SELECT m.*, s.subject_name FROM marks m JOIN subjects s ON m.subject_id = s.subject_id WHERE m.student_id = $student_id ORDER BY m.exam_date DESC LIMIT 5");

// Fetch Attendance Stats
$att_stats = $conn->query("SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present
    FROM attendance WHERE student_id = $student_id")->fetch_assoc();
$att_pct = $att_stats['total'] > 0 ? round(($att_stats['present'] / $att_stats['total']) * 100, 2) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Personal Profile | ScholarSync</title>
    <link rel="stylesheet" href="../style.css">
    <script src="../theme.js"></script>
    <style>
        .profile-hero {
            background: linear-gradient(135deg, var(--gray-900), var(--primary));
            border-radius: 32px;
            padding: 4rem 3rem;
            color: white;
            display: flex;
            align-items: center;
            gap: 3rem;
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
        }
        .profile-avatar {
            width: 150px;
            height: 150px;
            background: var(--white);
            color: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            font-weight: 900;
            border: 8px solid rgba(255,255,255,0.1);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        @media (max-width: 768px) {
            .profile-hero { flex-direction: column; text-align: center; padding: 3rem 1.5rem; }
            .profile-avatar { width: 120px; height: 120px; font-size: 3rem; }
        }
    </style>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>
    <?php require_once 'includes/sidebar.php'; ?>

    <main class="container animate-up">
        <?php show_breadcrumbs(['Digital Registry' => null]); ?>

        <div class="profile-hero">
            <div class="profile-avatar">
                <?php echo strtoupper(substr($student['full_name'], 0, 1)); ?>
            </div>
            <div>
                <h1 class="hero-text" style="color: white; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($student['full_name']); ?></h1>
                <p class="sub-text" style="opacity: 0.7;">Institutional ID: <span style="color: var(--secondary); font-weight: 900;"><?php echo $student['roll_number']; ?></span> • Active Enrollment</p>
                <div style="margin-top: 1.5rem; display: flex; gap: 1rem; flex-wrap: wrap;">
                    <span class="badge" style="background: rgba(255,255,255,0.1); color: white; border-color: rgba(255,255,255,0.2);">Class <?php echo $student['class']; ?></span>
                    <span class="badge" style="background: rgba(255,255,255,0.1); color: white; border-color: rgba(255,255,255,0.2);">Section <?php echo $student['section']; ?></span>
                    <span class="badge" style="background: var(--secondary); color: var(--gray-900);">Scholar Level</span>
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 3rem;">
            <div class="glass-card" style="padding: 3rem;">
                <h2 class="text-gradient" style="margin-bottom: 2.5rem;">Registry Particulars</h2>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;">
                    <div>
                        <div class="label-text">Digital Post</div>
                        <div style="font-weight: 700; font-size: 1.1rem; margin-top: 0.5rem;"><?php echo $student['email']; ?></div>
                    </div>
                    <div>
                        <div class="label-text">Contact Link</div>
                        <div style="font-weight: 700; font-size: 1.1rem; margin-top: 0.5rem;"><?php echo $student['phone'] ?: 'Not Provided'; ?></div>
                    </div>
                    <div>
                        <div class="label-text">Guardian Overseer</div>
                        <div style="font-weight: 700; font-size: 1.1rem; margin-top: 0.5rem;"><?php echo $student['parent_name']; ?></div>
                    </div>
                    <div>
                        <div class="label-text">Emergency Contact</div>
                        <div style="font-weight: 700; font-size: 1.1rem; margin-top: 0.5rem;"><?php echo $student['parent_phone'] ?: 'N/A'; ?></div>
                    </div>
                </div>

                <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid var(--gray-100);">
                    <div class="label-text">Domicile Address</div>
                    <div style="font-weight: 600; line-height: 1.6; margin-top: 0.5rem; color: var(--gray-600);"><?php echo nl2br(htmlspecialchars($student['address'])); ?></div>
                </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 2rem;">
                <div class="card" style="background: var(--gray-50); border: 2px dashed var(--gray-200); text-align: center; padding: 2rem;">
                    <div style="font-size: 2.5rem; margin-bottom: 1rem;">🛡️</div>
                    <h3 style="font-size: 1rem; color: var(--gray-800);">Privacy Protocols</h3>
                    <p style="font-size: 0.85rem; color: var(--gray-500); margin-top: 0.5rem;">Personal records are managed by the Registrar. Contact administration for profile updates.</p>
                    <a href="../messages.php" class="btn btn-secondary btn-sm" style="margin-top: 1.5rem; width: 100%;">Request Edit</a>
                </div>

                <div class="card" style="padding: 2rem;">
                    <h3 style="font-size: 0.9rem; font-weight: 900; text-transform: uppercase; letter-spacing: 0.1em; color: var(--gray-400); margin-bottom: 2rem;">Quick Metrics</h3>
                    <div style="display: grid; gap: 1.5rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-weight: 700; color: var(--gray-600);">Attendance</span>
                            <span style="font-weight: 900; color: var(--primary);"><?php echo $att_pct; ?>%</span>
                        </div>
                        <div style="height: 6px; background: var(--gray-100); border-radius: 3px; overflow: hidden;">
                            <div style="width: <?php echo $att_pct; ?>%; height: 100%; background: var(--primary);"></div>
                        </div>
                        
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 0.5rem;">
                            <span style="font-weight: 700; color: var(--gray-600);">Academic Cycle</span>
                            <span style="font-weight: 900; color: var(--primary);">2024-25</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
