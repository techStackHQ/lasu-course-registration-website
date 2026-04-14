<?php
require_once 'config.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

// Validate input
if (empty($input['matric']) || empty($input['password'])) {
    echo json_encode(['success' => false, 'message' => 'Matric number and password are required']);
    exit;
}

$matric = trim($input['matric']);
$password = $input['password'];

// Get database connection
$conn = getDBConnection();

// Check if student exists
$stmt = $conn->prepare("SELECT id, full_name, matric_number, email, level, password FROM students WHERE matric_number = ?");
$stmt->bind_param("s", $matric);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid matric number or password']);
    $stmt->close();
    $conn->close();
    exit;
}

$student = $result->fetch_assoc();
$stmt->close();

// Verify password
if (!password_verify($password, $student['password'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid matric number or password']);
    $conn->close();
    exit;
}

// Set session variables
$_SESSION['student_id'] = $student['id'];
$_SESSION['student_name'] = $student['full_name'];
$_SESSION['matric_number'] = $student['matric_number'];
$_SESSION['level'] = $student['level'];

// Return success with student data
echo json_encode([
    'success' => true,
    'message' => 'Login successful',
    'student' => [
        'id' => $student['id'],
        'name' => $student['full_name'],
        'matric' => $student['matric_number'],
        'email' => $student['email'],
        'level' => $student['level']
    ]
]);

$conn->close();
?>