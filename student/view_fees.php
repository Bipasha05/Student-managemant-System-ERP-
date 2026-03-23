<?php
require_once '../database/db.php';

if (!is_student_logged_in()) {
    redirect('student_login.php');
}

$student_id = $_SESSION['student_id'];

// Fetch individual fee record
$stmt = $conn->prepare("SELECT * FROM fees WHERE student_id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$fee = $stmt->get_result()->fetch_assoc();

if (!$fee) {
    $fee = ['amount_total' => 0, 'amount_paid' => 0, 'status' => 'No Records', 'due_date' => '-'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Center | ScholarSync Nexus</title>
    <link rel="stylesheet" href="../style.css">
    <script src="../theme.js"></script>
    <style>
        .fee-card {
            background: var(--white);
            border-radius: 24px;
            padding: 3rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
            border: 1px solid var(--gray-100);
            position: relative;
            overflow: hidden;
        }
        .fee-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 8px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
        }
        @media print {
            .navbar, .sidebar, .btn, .sidebar-overlay { display: none !important; }
            .container { padding: 0 !important; max-width: 100% !important; }
            .fee-card { border: 1px solid #eee !important; box-shadow: none !important; }
        }
    </style>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>
    <?php require_once 'includes/sidebar.php'; ?>

    <div class="container animate-up">
        <?php show_breadcrumbs(['Financial Center' => null]); ?>

        <div style="max-width: 900px; margin: 0 auto;">
            <div class="fee-card">
                <div class="card-header" style="margin-bottom: 3.5rem;">
                    <h2 class="text-gradient">Academic Fee Statement</h2>
                    <span class="badge <?php 
                        echo match($fee['status']) {
                            'Paid' => 'badge-primary',
                            'Partial' => 'badge-warning',
                            default => 'badge-danger'
                        };
                    ?>" style="font-size: 0.9rem; padding: 0.6rem 1.2rem; border-radius: 12px;"><?php echo strtoupper($fee['status']); ?></span>
                </div>

                <div class="dashboard-grid" style="grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 4rem;">
                    <div style="background: var(--gray-50); padding: 2.5rem; border-radius: 20px; border: 1px solid var(--gray-100);">
                        <div style="font-size: 0.75rem; font-weight: 800; color: var(--gray-400); letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 1rem;">Total Course Fees</div>
                        <div style="font-size: 2.5rem; font-weight: 900; color: var(--gray-900);">₹<?php echo number_format($fee['amount_total'], 0); ?></div>
                    </div>
                    <div style="background: var(--gray-50); padding: 2.5rem; border-radius: 20px; border: 1px solid var(--gray-100);">
                        <div style="font-size: 0.75rem; font-weight: 800; color: var(--gray-400); letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 1rem;">Settled Amount</div>
                        <div style="font-size: 2.5rem; font-weight: 900; color: var(--primary);">₹<?php echo number_format($fee['amount_paid'], 0); ?></div>
                    </div>
                </div>

                <div style="background: var(--gray-900); color: white; padding: 3rem; border-radius: 24px; margin-bottom: 3rem; display: flex; justify-content: space-between; align-items: center; position: relative;">
                    <div style="position: absolute; top: 0; right: 0; font-size: 8rem; opacity: 0.05; pointer-events: none;">💳</div>
                    <div>
                        <div style="font-size: 0.85rem; font-weight: 800; opacity: 0.5; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.5rem;">Outstanding Liability</div>
                        <div style="font-size: 3rem; font-weight: 900; color: var(--secondary);">₹<?php echo number_format($fee['amount_total'] - $fee['amount_paid'], 0); ?></div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 0.85rem; font-weight: 800; opacity: 0.5; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.5rem;">Payment Cycle Ends</div>
                        <div style="font-size: 1.5rem; font-weight: 700; color: var(--white);"><?php echo date('M d, Y', strtotime($fee['due_date'])); ?></div>
                    </div>
                </div>

                <div style="display: flex; gap: 2rem; align-items: center; padding-top: 2rem; border-top: 1px solid var(--gray-100);">
                    <div style="background: var(--primary-glow); color: var(--primary); width: 60px; height: 600px; max-height: 60px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">ℹ️</div>
                    <p style="color: var(--gray-500); font-weight: 500; font-size: 0.95rem; line-height: 1.5;">Account transactions are processed through the central bursar's office. Please maintain your digital invoices for institutional verification.</p>
                </div>

                <div style="margin-top: 4rem; display: flex; gap: 1.5rem; justify-content: center;">
                    <button class="btn btn-secondary" style="padding: 1.25rem 2.5rem; border-radius: 16px;" onclick="window.print()">🖨️ Export Invoice PDF</button>
                    <a href="../messages.php" class="btn btn-primary" style="padding: 1.25rem 2.5rem; border-radius: 16px;">💬 Dispute Transaction</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
