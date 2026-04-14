<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['student_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

// Get student level
$student_level = $_SESSION['level'];
$student_id = $_SESSION['student_id'];

// Get database connection
$conn = getDBConnection();

// Get courses for student's level
$stmt = $conn->prepare("SELECT id, course_code, course_title, units, semester FROM courses WHERE level = ? ORDER BY semester, course_code");
$stmt->bind_param("i", $student_level);
$stmt->execute();
$result = $stmt->get_result();

$courses = [
    'rain' => [],
    'harmattan' => []
];

while ($row = $result->fetch_assoc()) {
    $courses[$row['semester']][] = [
        'id' => $row['id'],
        'code' => $row['course_code'],
        'title' => $row['course_title'],
        'units' => $row['units']
    ];
}

$stmt->close();

// Get already registered courses for current academic year
$academic_year = '2024/2025'; // You can make this dynamic
$stmt = $conn->prepare("SELECT course_id, semester FROM registrations WHERE student_id = ? AND academic_year = ?");
$stmt->bind_param("is", $student_id, $academic_year);
$stmt->execute();
$result = $stmt->get_result();

$registered = [
    'rain' => [],
    'harmattan' => []
];

while ($row = $result->fetch_assoc()) {
    $registered[$row['semester']][] = $row['course_id'];
}

$stmt->close();
$conn->close();

echo json_encode([
    'success' => true,
    'courses' => $courses,
    'registered' => $registered
]);
?>