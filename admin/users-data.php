<?php
include '../config/conn.php';
header('Content-Type: application/json');

try {
    // Counts
    $total_users = (int)($conn->query("SELECT COUNT(*) c FROM users")->fetch_assoc()['c'] ?? 0);
    $active_farmers = (int)($conn->query("SELECT COUNT(*) c FROM users WHERE role='Farmer' AND status='Active'")->fetch_assoc()['c'] ?? 0);
    $coop_leaders = (int)($conn->query("SELECT COUNT(*) c FROM users WHERE role='Cooperative Leader'")->fetch_assoc()['c'] ?? 0);
    $agri_officers = (int)($conn->query("SELECT COUNT(*) c FROM users WHERE role='Agricultural Officer'")->fetch_assoc()['c'] ?? 0);

    // Users list (recent)
    $users_sql = "SELECT user_id, name, email, role, location, status, last_login FROM users ORDER BY created_at DESC LIMIT 50";
    $users_res = $conn->query($users_sql);
    $users = [];
    while ($row = $users_res->fetch_assoc()) { $users[] = $row; }

    // Recent activity
    $activity_sql = "SELECT ua.action, ua.created_at, u.name FROM user_activity ua LEFT JOIN users u ON ua.user_id = u.user_id ORDER BY ua.created_at DESC LIMIT 10";
    $activity_res = $conn->query($activity_sql);
    $recent = [];
    while ($row = $activity_res->fetch_assoc()) { $recent[] = $row; }

    // Distribution by role
    $dist_sql = "SELECT role, COUNT(*) c FROM users GROUP BY role";
    $dist_res = $conn->query($dist_sql);
    $distribution = [];
    while ($row = $dist_res->fetch_assoc()) { $distribution[] = $row; }

    echo json_encode([
        'status' => 'success',
        'data' => [
            'counts' => [
                'total_users' => $total_users,
                'active_farmers' => $active_farmers,
                'coop_leaders' => $coop_leaders,
                'agri_officers' => $agri_officers
            ],
            'users' => $users,
            'recent' => $recent,
            'distribution' => $distribution
        ]
    ]);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
?>