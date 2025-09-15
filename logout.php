<?php
session_start();

// If using admin auth, clear those session vars
if (isset($_SESSION['admin_id'])) {
    // Optional: record logout activity if tables exist
    // Safe to ignore failures if DB not available
    try {
        require_once __DIR__ . '/config/conn.php';
        $uid = (int)$_SESSION['admin_id'];
        $action = 'Admin logged out';
        if (isset($conn)) {
            $stmt = $conn->prepare('INSERT INTO user_activity (user_id, action) VALUES (?, ?)');
            if ($stmt) {
                $stmt->bind_param('is', $uid, $action);
                $stmt->execute();
                $stmt->close();
            }
        }
    } catch (Throwable $e) {
        // no-op
    }
}

// Clear all session data
$_SESSION = [];

// Delete session cookie
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}

// Destroy session
session_destroy();

// Optionally clear remember-me or auth cookies (if any)
// setcookie('remember_token', '', time() - 3600, '/');

// Redirect to login page
header('Location: index.php');
exit;
?>