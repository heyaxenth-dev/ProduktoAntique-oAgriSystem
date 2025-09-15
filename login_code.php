<?php
session_start();
require_once __DIR__ . '/config/conn.php';

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($username === '' || $password === '') {
	$_SESSION['status'] = 'Missing fields';
	$_SESSION['status_text'] = 'Username and password are required.';
	$_SESSION['status_code'] = 'error';
	$_SESSION['status_btn'] = 'OK';
	header('Location: admin-login.php');
	exit;
}

$stmt = $conn->prepare('SELECT id, username, password FROM admin WHERE username = ? LIMIT 1');
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
	if (password_verify($password, $row['password'])) {
		$_SESSION['admin_id'] = (int)$row['id'];
		$_SESSION['admin_username'] = $row['username'];

		$_SESSION['status'] = 'Welcome';
		$_SESSION['status_text'] = 'Login successful.';
		$_SESSION['status_code'] = 'success';
		$_SESSION['status_btn'] = 'Continue';

		header('Location: admin/dashboard.php');
		exit;
	}
}

$_SESSION['status'] = 'Login failed';
$_SESSION['status_text'] = 'Invalid username or password.';
$_SESSION['status_code'] = 'error';
$_SESSION['status_btn'] = 'Try again';
header('Location: admin-login.php');
exit;
?>