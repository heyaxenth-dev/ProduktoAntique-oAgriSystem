<?php
include '../config/conn.php';

// Check if admin user already exists
$check_sql = "SELECT COUNT(*) as count FROM users WHERE role = 'Admin'";
$check_result = $conn->query($check_sql);
$admin_exists = $check_result->fetch_assoc()['count'] > 0;

if (!$admin_exists) {
    // Create default admin user
    $admin_sql = "INSERT INTO users (name, email, password, role, location, status) VALUES (?, ?, ?, ?, ?, ?)";
    $name = "System Administrator";
    $email = "admin@paa-apisda.local";
    $password = password_hash("admin123", PASSWORD_DEFAULT);
    $role = "Admin";
    $location = "Antique Province";
    $status = "Active";
    
    $stmt = $conn->prepare($admin_sql);
    $stmt->bind_param("ssssss", $name, $email, $password, $role, $location, $status);
    
    if ($stmt->execute()) {
        echo "Default admin user created successfully!<br>";
        echo "Email: admin@paa-apisda.local<br>";
        echo "Password: admin123<br>";
    } else {
        echo "Error creating admin user: " . $stmt->error;
    }
    $stmt->close();
} else {
    echo "Admin user already exists.";
}

$conn->close();
?>