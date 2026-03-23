<?php
require_once '../database/db.php';

if (!is_admin_logged_in()) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$class_filter = isset($_GET['class']) ? sanitize_input($_GET['class']) : '';

$query = "SELECT student_id, roll_number, full_name, class, section, email, phone, status, admission_date FROM students WHERE 1=1";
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

$stmt = $conn->prepare($query);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$students = [];

while ($row = $result->fetch_assoc()) {
    $row['admission_date_formatted'] = date('M d, Y', strtotime($row['admission_date']));
    $students[] = $row;
}

header('Content-Type: application/json');
echo json_encode($students);
