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
$required_fields = ['name', 'matric', 'email', 'level', 'password', 'confirmPassword'];
foreach ($required_fields as $field) {
    if (empty($input[$field])) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit;
    }
}

$name = trim($input['name']);
$matric = trim($input['matric']);
$email = trim($input['email']);
$level = intval($input['level']);
$password = $input['password'];
$confirmPassword = $input['confirmPassword'];

// Validate password match
if ($password !== $confirmPassword) {
    echo json_encode(['success' => false, 'message' => 'Passwords do not match']);
    exit;
}

// Validate password length
if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']);
    exit;
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email format']);
    exit;
}

// Validate level
if (!in_array($level, [100, 200, 300, 400, 500])) {
    echo json_encode(['success' => false, 'message' => 'Invalid level selected']);
    exit;
}

// Get database connection
$conn = getDBConnection();

// Check if matric number already exists
$stmt = $conn->prepare("SELECT id FROM students WHERE matric_number = ?");
$stmt->bind_param("s", $matric);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Matric number already registered']);
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

// Check if email already exists
$stmt = $conn->prepare("SELECT id FROM students WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Email already registered']);
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert new student
$stmt = $conn->prepare("INSERT INTO students (full_name, matric_number, email, level, password) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssis", $name, $matric, $email, $level, $hashed_password);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true, 
        'message' => 'Account created successfully! Please login.'
    ]);
} else {
    echo json_encode([
        'success' => false, 
        'message' => 'Registration failed. Please try again.'
    ]);
}

$stmt->close();
$conn->close();
?>