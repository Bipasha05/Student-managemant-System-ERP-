<?php
require_once '../database/db.php';

if (!is_admin_logged_in()) {
    redirect('admin_login.php');
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && verify_csrf_token($_POST['csrf_token'] ?? '')) {
    // Sanitize and validate inputs
    $roll_number = sanitize_input($_POST['roll_number']);
    $password = $_POST['password'];
    $full_name = sanitize_input($_POST['full_name']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    $class = sanitize_input($_POST['class']);
    $section = sanitize_input($_POST['section']);
    $date_of_birth = sanitize_input($_POST['date_of_birth']);
    $gender = sanitize_input($_POST['gender']);
    $address = sanitize_input($_POST['address']);
    $parent_name = sanitize_input($_POST['parent_name']);
    $parent_phone = sanitize_input($_POST['parent_phone']);

    if (empty($roll_number) || empty($password) || empty($full_name) || empty($email) || empty($class)) {
        $error = "Please fill in all required fields";
    } else {
        // Check if roll number exists
        $check_stmt = $conn->prepare("SELECT student_id FROM students WHERE roll_number = ?");
        $check_stmt->bind_param("s", $roll_number);
        $check_stmt->execute();
        if ($check_stmt->get_result()->num_rows > 0) {
            $error = "Roll number already exists";
        } else {
            $hashed_password = hash_password($password);
            $stmt = $conn->prepare("INSERT INTO students (roll_number, password, full_name, email, phone, class, section, date_of_birth, gender, address, parent_name, parent_phone) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssssssss", $roll_number, $hashed_password, $full_name, $email, $phone, $class, $section, $date_of_birth, $gender, $address, $parent_name, $parent_phone);

            if ($stmt->execute()) {
                $success = "Student " . htmlspecialchars($full_name) . " has been successfully registered!";
                log_activity('Admin', $_SESSION['admin_id'], 'Add Student', "Added student $full_name ($roll_number)");
                $_POST = array(); // Clear form
            } else {
                $error = "Error adding student: " . $conn->error;
            }
            $stmt->close();
        }
        $check_stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrol Student | ScholarSync Nexus</title>
    <link rel="stylesheet" href="../style.css">
    <script src="../theme.js"></script>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>
    <?php require_once 'includes/sidebar.php'; ?>

    <main class="container animate-up">
        <?php show_breadcrumbs(['Students List' => 'view_all_students.php', 'New Enrolment' => null], true); ?>

        <div class="glass-card" style="padding: 3rem;">
            <div class="card-header" style="margin-bottom: 3rem;">
                <h2 class="text-gradient">Student Enrolment Wizard</h2>
                <a href="view_all_students.php" class="btn btn-secondary btn-sm">Return to Registry</a>
            </div>

            <?php if ($success): ?>
                <div class="badge badge-success" style="width: 100%; margin-bottom: 2rem; padding: 1.25rem; font-size: 1rem; text-transform: none;">
                    ✅ <?php echo $success; ?>
                </div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="badge badge-danger" style="width: 100%; margin-bottom: 2rem; padding: 1.25rem; font-size: 1rem; text-transform: none;">
                    ⚠️ <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" id="registration-form">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 3rem;">
                    <!-- Academic Info -->
                    <div>
                        <h3 style="margin-bottom: 2rem; color: var(--primary); font-size: 1rem; font-weight: 900; text-transform: uppercase; letter-spacing: 0.1em; display: flex; align-items: center; gap: 0.75rem;">
                            <span style="font-size: 1.5rem;">🎓</span> Institutional Data
                        </h3>
                        <div class="form-group">
                            <label>Identification (Roll No.) *</label>
                            <input type="text" id="roll_number" name="roll_number" class="form-control" required placeholder="e.g. SN-2024-001" value="<?php echo isset($_POST['roll_number']) ? htmlspecialchars($_POST['roll_number']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label>Assigned Class *</label>
                            <select name="class" class="form-control" required>
                                <option value="">Select Level</option>
                                <?php for($i=1; $i<=12; $i++) echo "<option value='$i'>Grade $i</option>"; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Section Assignment</label>
                            <select name="section" class="form-control">
                                <?php foreach(['A', 'B', 'C', 'D'] as $s) echo "<option value='$s'>Section $s</option>"; ?>
                            </select>
                        </div>
                        <div class="form-group" style="margin-top: 2rem;">
                            <label>Access Password *</label>
                            <input type="password" id="password" name="password" class="form-control" required placeholder="Min 6 characters">
                            <small style="color: var(--gray-400); font-weight: 600;">System will hash this for security.</small>
                        </div>
                    </div>

                    <!-- Personal Info -->
                    <div>
                        <h3 style="margin-bottom: 2rem; color: var(--primary); font-size: 1rem; font-weight: 900; text-transform: uppercase; letter-spacing: 0.1em; display: flex; align-items: center; gap: 0.75rem;">
                            <span style="font-size: 1.5rem;">👤</span> Personal Identity
                        </h3>
                        <div class="form-group">
                            <label>Full Legal Name *</label>
                            <input type="text" id="full_name" name="full_name" class="form-control" required placeholder="John Doe" value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label>Digital Mail (Email) *</label>
                            <input type="email" id="email" name="email" class="form-control" required placeholder="student@nexus.edu" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label>Contact Number</label>
                            <input type="tel" name="phone" class="form-control" placeholder="+91 XXX-XXX-XXXX">
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                            <div class="form-group">
                                <label>Gender</label>
                                <select name="gender" class="form-control">
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Date of Birth</label>
                                <input type="date" name="date_of_birth" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- Parent Info -->
                    <div>
                        <h3 style="margin-bottom: 2rem; color: var(--primary); font-size: 1rem; font-weight: 900; text-transform: uppercase; letter-spacing: 0.1em; display: flex; align-items: center; gap: 0.75rem;">
                            <span style="font-size: 1.5rem;">🛡️</span> Guardian Overseer
                        </h3>
                        <div class="form-group">
                            <label>Parent/Guardian Full Name</label>
                            <input type="text" name="parent_name" class="form-control" placeholder="Guardian's Name">
                        </div>
                        <div class="form-group">
                            <label>Emergency Contact No.</label>
                            <input type="tel" name="parent_phone" class="form-control" placeholder="Primary phone">
                        </div>
                        <div class="form-group">
                            <label>Residential Domicile Address</label>
                            <textarea name="address" class="form-control" rows="4" placeholder="Full residential details..."></textarea>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 4rem; padding-top: 2rem; border-top: 1px solid var(--gray-100); display: flex; gap: 1.5rem; justify-content: flex-end; align-items: center;">
                    <div class="hide-mobile" style="font-size: 0.85rem; color: var(--gray-400); font-weight: 700; text-transform: uppercase;">Review all fields before submission</div>
                    <button type="reset" class="btn btn-secondary">Discard</button>
                    <button type="submit" class="btn btn-primary" style="padding: 1.25rem 4rem; font-size: 1.1rem; border-radius: 16px;">Finalize Enrolment</button>
                </div>
            </form>
        </div>
    </main>

    <script>
        document.getElementById('registration-form').addEventListener('submit', function(e) {
            const roll = document.getElementById('roll_number').value;
            const pass = document.getElementById('password').value;
            const name = document.getElementById('full_name').value;
            const email = document.getElementById('email').value;

            if (roll.length < 3) {
                e.preventDefault();
                window.showToast("Validation Error: Identification code too short", "danger");
                return;
            }

            if (pass.length < 6) {
                e.preventDefault();
                window.showToast("Security Alert: Password must be at least 6 characters", "warning");
                return;
            }

            if (name.split(' ').length < 2) {
                e.preventDefault();
                window.showToast("Compliance: Please enter student's full legal name", "info");
                return;
            }

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                window.showToast("Network Error: Invalid institutional email format", "danger");
                return;
            }

            // If valid, show success preemptively or just let it submit
            window.showToast("Processing enrolment request...", "info");
        });
    </script>
</body>
</html>