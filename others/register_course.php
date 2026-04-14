<?php
require_once 'config.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Check if user is logged in
if (!isset($_SESSION['student_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

// Validate input
if (empty($input['semester']) || !isset($input['courses'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request data']);
    exit;
}

$semester = $input['semester'];
$course_ids = $input['courses'];
$student_id = $_SESSION['student_id'];
$academic_year = '2024/2025'; // You can make this dynamic

// Validate semester
if (!in_array($semester, ['rain', 'harmattan'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid semester']);
    exit;
}

// Validate courses array
if (!is_array($course_ids) || count($course_ids) === 0) {
    echo json_encode(['success' => false, 'message' => 'Please select at least one course']);
    exit;
}

// Get database connection
$conn = getDBConnection();

// Start transaction
$conn->begin_transaction();

try {
    // Delete existing registrations for this semester
    $stmt = $conn->prepare("DELETE FROM registrations WHERE student_id = ? AND semester = ? AND academic_year = ?");
    $stmt->bind_param("iss", $student_id, $semester, $academic_year);
    $stmt->execute();
    $stmt->close();
    
    // Insert new registrations
    $stmt = $conn->prepare("INSERT INTO registrations (student_id, course_id, semester, academic_year) VALUES (?, ?, ?, ?)");
    
    foreach ($course_ids as $course_id) {
        $stmt->bind_param("iiss", $student_id, $course_id, $semester, $academic_year);
        $stmt->execute();
    }
    
    $stmt->close();
    
    // Commit transaction
    $conn->commit();
    
    // Get total units registered
    $placeholders = implode(',', array_fill(0, count($course_ids), '?'));
    $types = str_repeat('i', count($course_ids));
    
    $stmt = $conn->prepare("SELECT SUM(units) as total_units FROM courses WHERE id IN ($placeholders)");
    $stmt->bind_param($types, ...$course_ids);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $total_units = $row['total_units'];
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'message' => 'Registration successful!',
        'total_courses' => count($course_ids),
        'total_units' => $total_units
    ]);
    
} catch (Exception $e) {
    // Rollback on error
    $conn->rollback();
    echo json_encode([
        'success' => false,
        'message' => 'Registration failed. Please try again.'
    ]);
}

$conn->close();
?>