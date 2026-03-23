<?php
require_once '../database/db.php';

if (!is_admin_logged_in()) {
    redirect('admin_login.php');
}

$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$class_filter = isset($_GET['class']) ? sanitize_input($_GET['class']) : '';

$query = "SELECT * FROM students WHERE 1=1";
$params = [];
$types = "";

if ($search) {
    $query .= " AND (roll_number LIKE ? OR full_name LIKE ? OR email LIKE ?)";
    $like_search = "%$search%";
    $params = array_merge($params, [$like_search, $like_search, $like_search]);
    $types .= "sss";
}

if ($class_filter) {
    $query .= " AND class = ?";
    $params[] = $class_filter;
    $types .= "s";
}

$query .= " ORDER BY roll_number";

if ($types) {
    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $students = $stmt->get_result();
} else {
    $students = $conn->query($query);
}

$classes_result = $conn->query("SELECT DISTINCT class FROM students ORDER BY ABS(class)");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students | SMS</title>
    <link rel="stylesheet" href="../style.css">
    <script src="../theme.js"></script>
</head>
<body class="hero-animate">
    <div style="position: fixed; top: -150px; left: -150px; width: 600px; height: 600px; background: radial-gradient(circle, var(--primary) 0%, transparent 70%); border-radius: 50%; filter: blur(120px); opacity: 0.1; z-index: -1; pointer-events: none;"></div>
    <div style="position: fixed; bottom: -150px; right: -150px; width: 600px; height: 600px; background: radial-gradient(circle, var(--secondary) 0%, transparent 70%); border-radius: 50%; filter: blur(120px); opacity: 0.1; z-index: -1; pointer-events: none;"></div>
    
    <?php require_once 'includes/header.php'; ?>
    <?php require_once 'includes/sidebar.php'; ?>

    <div class="container animate-up">
        <header style="margin-bottom: 3.5rem; display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 1.5rem;">
            <div>
                <h1 style="font-size: clamp(2rem, 5vw, 3rem); font-weight: 900; letter-spacing: -0.05em; line-height: 1.1;">
                    <span class="text-gradient">Student Registry</span>
                </h1>
                <p style="color: var(--gray-500); font-size: 1.1rem; margin-top: 0.5rem; font-weight: 500;">Manage and oversee all institutional enrollments.</p>
            </div>
            <a href="add_student.php" class="btn btn-primary">
                <span style="font-size: 1.2rem;">+</span> Enroll New Student
            </a>
        </header>

        <!-- Advanced Filters -->
        <div class="card" style="background: var(--gray-100); border: none; padding: 2rem; margin-bottom: 3rem;">
            <form method="GET" id="search-form" class="grid-main-side" style="grid-template-columns: 2fr 1fr 150px; align-items: flex-end;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label style="font-size: 0.75rem; text-transform: uppercase; color: var(--gray-500); font-weight: 800; letter-spacing: 0.1em;">Search Parameters</label>
                    <input type="text" name="search" id="search-input" class="form-control" placeholder="Search by name, roll, or email..." value="<?php echo htmlspecialchars($search); ?>" autocomplete="off">
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label style="font-size: 0.75rem; text-transform: uppercase; color: var(--gray-500); font-weight: 800; letter-spacing: 0.1em;">Academic Class</label>
                    <select name="class" id="class-filter" class="form-control">
                        <option value="">All Institutional Grades</option>
                        <?php 
                        $classes_result->data_seek(0);
                        while ($c = $classes_result->fetch_assoc()): ?>
                            <option value="<?php echo $c['class']; ?>" <?php echo $class_filter == $c['class'] ? 'selected' : ''; ?>>
                                Grade <?php echo $c['class']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                    <a href="view_all_students.php" class="btn btn-secondary" style="background: var(--white); width: 100%;">Reset</a>
                </div>
            </form>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Roll Identification</th>
                            <th>Student Information</th>
                            <th>Academic Placement</th>
                            <th>Contact Channels</th>
                            <th>Status</th>
                            <th style="text-align: right;">Authority Actions</th>
                        </tr>
                    </thead>
                    <tbody id="students-table-body">
                        <?php if ($students->num_rows > 0): ?>
                            <?php while ($student = $students->fetch_assoc()): ?>
                                <tr>
                                    <td data-label="Roll Identification">
                                        <span style="font-family: monospace; font-weight: 900; color: var(--primary); font-size: 1.1rem;"><?php echo htmlspecialchars($student['roll_number']); ?></span>
                                    </td>
                                    <td data-label="Student Information">
                                        <div style="font-weight: 800; font-size: 1.1rem; color: var(--gray-900);"><?php echo htmlspecialchars($student['full_name']); ?></div>
                                        <div style="font-size: 0.8rem; color: var(--gray-400); font-weight: 600;">ENROLLED: <?php echo date('M d, Y', strtotime($student['admission_date'])); ?></div>
                                    </td>
                                    <td data-label="Academic Placement">
                                        <span class="badge badge-primary" style="font-size: 0.8rem; padding: 0.5rem 1rem;">
                                             Grade <?php echo htmlspecialchars($student['class']); ?> • Sec <?php echo htmlspecialchars($student['section']); ?>
                                         </span>
                                    </td>
                                    <td data-label="Contact Channels">
                                        <div style="font-weight: 600; font-size: 0.95rem; color: var(--gray-700);"><?php echo htmlspecialchars($student['email']); ?></div>
                                        <div style="font-size: 0.85rem; color: var(--gray-500);"><?php echo htmlspecialchars($student['phone'] ?: 'No Phone Recorded'); ?></div>
                                    </td>
                                    <td data-label="Status">
                                        <?php 
                                            $status_class = match($student['status']) {
                                                'Active' => 'badge-success',
                                                'Inactive' => 'badge-danger',
                                                default => 'badge-warning'
                                            };
                                        ?>
                                        <span class="badge <?php echo $status_class; ?>"><?php echo $student['status']; ?></span>
                                    </td>
                                    <td data-label="Authority Actions">
                                        <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                                            <a href="../view_student_profile.php?id=<?php echo $student['student_id']; ?>" class="btn btn-primary btn-sm" style="padding: 0.5rem; min-width: 40px;" title="Profile">👁️</a>
                                            <a href="edit_student.php?id=<?php echo $student['student_id']; ?>" class="btn btn-secondary btn-sm" style="padding: 0.5rem; min-width: 40px;" title="Edit">✏️</a>
                                            <a href="delete_student.php?id=<?php echo $student['student_id']; ?>" class="btn btn-danger btn-sm" style="padding: 0.5rem; min-width: 40px;" title="Delete" onclick="return confirm('Immediate Action Required: Delete this student record permanently?')">🗑️</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 6rem 1rem; color: var(--gray-400);">
                                    <div style="font-size: 4rem; margin-bottom: 1.5rem;">🔎</div>
                                    <h3 style="font-weight: 800; color: var(--gray-900);">No Academic Matches</h3>
                                    <p style="font-weight: 500;">Your current search parameters returned no results from the registry.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    </div>

    <script>
        const searchInput = document.getElementById('search-input');
        const classFilter = document.getElementById('class-filter');
        const tableBody = document.getElementById('students-table-body');

        function createSkeletonRows() {
            let html = '';
            for(let i=0; i<5; i++) {
                html += `
                <tr>
                    <td><div class="skeleton skeleton-text" style="width: 60px;"></div></td>
                    <td>
                        <div class="skeleton skeleton-text" style="width: 150px;"></div>
                        <div class="skeleton skeleton-text" style="width: 100px; height: 0.6rem;"></div>
                    </td>
                    <td><div class="skeleton skeleton-badge"></div></td>
                    <td>
                        <div class="skeleton skeleton-text" style="width: 130px;"></div>
                        <div class="skeleton skeleton-text" style="width: 110px; height: 0.7rem;"></div>
                    </td>
                    <td><div class="skeleton skeleton-badge" style="width: 70px;"></div></td>
                    <td><div class="skeleton skeleton-text" style="width: 100px;"></div></td>
                </tr>`;
            }
            return html;
        }

        let debounceTimer;
        function fetchStudents() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                const query = searchInput.value;
                const classVal = classFilter.value;
                
                tableBody.innerHTML = createSkeletonRows();

                fetch(`search_students_api.php?search=${encodeURIComponent(query)}&class=${encodeURIComponent(classVal)}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.length === 0) {
                            tableBody.innerHTML = `
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 6rem 1rem; color: var(--gray-400);">
                                        <div style="font-size: 4rem; margin-bottom: 1.5rem;">🔎</div>
                                        <h3 style="font-weight: 800; color: var(--gray-900);">No Academic Matches</h3>
                                        <p style="font-weight: 500;">No students found matching your search.</p>
                                    </td>
                                </tr>`;
                            return;
                        }

                        let html = '';
                        data.forEach(student => {
                            const statusClass = student.status === 'Active' ? 'badge-success' : (student.status === 'Inactive' ? 'badge-danger' : 'badge-warning');
                            html += `
                                <tr>
                                    <td data-label="Roll Identification">
                                        <span style="font-family: monospace; font-weight: 900; color: var(--primary); font-size: 1.1rem;">${student.roll_number}</span>
                                    </td>
                                    <td data-label="Student Information">
                                        <div style="font-weight: 800; font-size: 1.1rem; color: var(--gray-900);">${student.full_name}</div>
                                        <div style="font-size: 0.8rem; color: var(--gray-400); font-weight: 600;">ENROLLED: ${student.admission_date_formatted}</div>
                                    </td>
                                    <td data-label="Academic Placement">
                                        <span class="badge badge-primary" style="font-size: 0.8rem; padding: 0.5rem 1rem;">
                                            Grade ${student.class} • Sec ${student.section}
                                        </span>
                                    </td>
                                    <td data-label="Contact Channels">
                                        <div style="font-weight: 600; font-size: 0.95rem; color: var(--gray-700);">${student.email}</div>
                                        <div style="font-size: 0.85rem; color: var(--gray-500);">${student.phone || 'No Phone Recorded'}</div>
                                    </td>
                                    <td data-label="Status">
                                        <span class="badge ${statusClass}">${student.status}</span>
                                    </td>
                                    <td data-label="Authority Actions">
                                        <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                                            <a href="../view_student_profile.php?id=${student.student_id}" class="btn btn-primary btn-sm" style="padding: 0.5rem; min-width: 40px;" title="Profile">👁️</a>
                                            <a href="edit_student.php?id=${student.student_id}" class="btn btn-secondary btn-sm" style="padding: 0.5rem; min-width: 40px;" title="Edit">✏️</a>
                                            <a href="delete_student.php?id=${student.student_id}" class="btn btn-danger btn-sm" style="padding: 0.5rem; min-width: 40px;" title="Delete" onclick="return confirm('DANGER: Delete this student record permanently?')">🗑️</a>
                                        </div>
                                    </td>
                                </tr>`;
                        });
                        tableBody.innerHTML = html;
                    })
                    .catch(err => {
                        console.error(err);
                        window.showToast("Failed to fetch students", "danger");
                    });
            }, 300);
        }

        searchInput.addEventListener('input', fetchStudents);
        classFilter.addEventListener('change', fetchStudents);
    </script>
</body>
</html>
