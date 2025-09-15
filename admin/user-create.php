<?php
include '../config/conn.php';
header('Content-Type: application/json');

// Expect POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit;
}

// Basic validation
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? 'Farmer';
$location = trim($_POST['location'] ?? '');
$status = $_POST['status'] ?? 'Active';

if ($name === '' || $email === '' || $password === '') {
    http_response_code(422);
    echo json_encode(['status' => 'error', 'message' => 'Name, email and password are required']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['status' => 'error', 'message' => 'Invalid email']);
    exit;
}

// Check duplicate email
$stmt = $conn->prepare('SELECT user_id FROM users WHERE email=?');
$stmt->bind_param('s', $email);
$stmt->execute();
$exists = $stmt->get_result()->fetch_assoc();
$stmt->close();
if ($exists) {
    http_response_code(409);
    echo json_encode(['status' => 'error', 'message' => 'Email already exists']);
    exit;
}

// Hash password
$hash = password_hash($password, PASSWORD_BCRYPT);

// Insert
$stmt = $conn->prepare('INSERT INTO users (name, email, password, role, location, status) VALUES (?, ?, ?, ?, ?, ?)');
$stmt->bind_param('ssssss', $name, $email, $hash, $role, $location, $status);
if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Failed to create user']);
    $stmt->close();
    exit;
}
$newId = $stmt->insert_id;
$stmt->close();

// Log activity
$action = 'User registered: ' . $name;
$stmt = $conn->prepare('INSERT INTO user_activity (user_id, action) VALUES (?, ?)');
$stmt->bind_param('is', $newId, $action);
$stmt->execute();
$stmt->close();

echo json_encode(['status' => 'success', 'message' => 'User created', 'user_id' => $newId]);

$conn->close();
?>