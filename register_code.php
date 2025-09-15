<?php
session_start();
require_once __DIR__ . '/config/conn.php';

// Basic validation
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($name === '' || $email === '' || $username === '' || $password === '') {
    $_SESSION['status'] = 'Missing fields';
    $_SESSION['status_text'] = 'Please complete all fields.';
    $_SESSION['status_code'] = 'error';
    $_SESSION['status_btn'] = 'OK';
    header('Location: admin-register.php');
    exit;
}

// Ensure username is unique in `admin`
$check = $conn->prepare('SELECT id FROM admin WHERE username = ? LIMIT 1');
$check->bind_param('s', $username);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    $check->close();
    $_SESSION['status'] = 'Username taken';
    $_SESSION['status_text'] = 'Please choose a different username.';
    $_SESSION['status_code'] = 'warning';
    $_SESSION['status_btn'] = 'Got it';
    header('Location: admin-register.php');
    exit;
}
$check->close();

// Hash password and insert into `admin`
$hash = password_hash($password, PASSWORD_DEFAULT);

$insertAdmin = $conn->prepare('INSERT INTO admin (username, password) VALUES (?, ?)');
$insertAdmin->bind_param('ss', $username, $hash);

if (!$insertAdmin->execute()) {
    $_SESSION['status'] = 'Registration failed';
    $_SESSION['status_text'] = 'Please try again.';
    $_SESSION['status_code'] = 'error';
    $_SESSION['status_btn'] = 'Retry';
    $insertAdmin->close();
    header('Location: admin-register.php');
    exit;
}
$insertAdmin->close();

$_SESSION['status'] = 'Account created';
$_SESSION['status_text'] = 'You can now log in.';
$_SESSION['status_code'] = 'success';
$_SESSION['status_btn'] = 'Proceed to login';
header('Location: admin-login.php');
exit;