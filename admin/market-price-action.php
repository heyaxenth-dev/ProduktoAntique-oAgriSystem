<?php
include '../config/conn.php';

// Set content type to JSON
header('Content-Type: application/json');

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    exit;
}

// Get form data
$commodity = trim($_POST['commodity'] ?? '');
$unit = trim($_POST['unit'] ?? '');
$current_price = floatval($_POST['current_price'] ?? 0);
$previous_price = floatval($_POST['previous_price'] ?? 0);
$market_location = trim($_POST['market_location'] ?? '');

// Validation
$errors = [];

if (empty($commodity)) {
    $errors[] = 'Commodity is required';
}

if (empty($unit)) {
    $errors[] = 'Unit is required';
}

if ($current_price <= 0) {
    $errors[] = 'Current price must be greater than 0';
}

if ($previous_price < 0) {
    $errors[] = 'Previous price cannot be negative';
}

if (empty($market_location)) {
    $errors[] = 'Market location is required';
}

// If there are validation errors, return them
if (!empty($errors)) {
    echo json_encode(['status' => 'error', 'message' => implode(', ', $errors)]);
    exit;
}

try {
    // Check if a record for this commodity and market already exists
    $check_sql = "SELECT price_id, current_price FROM market_prices WHERE commodity = ? AND market_location = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ss", $commodity, $market_location);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    $existing_record = $result->fetch_assoc();
    $check_stmt->close();
    
    if ($existing_record) {
        // Update existing record
        $update_sql = "UPDATE market_prices SET 
                       unit = ?, 
                       previous_price = ?, 
                       current_price = ?, 
                       updated_at = CURRENT_TIMESTAMP 
                       WHERE price_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("sddi", $unit, $previous_price, $current_price, $existing_record['price_id']);
        
        if ($update_stmt->execute()) {
            // Log activity (only if we have a valid user_id)
            $activity_sql = "INSERT INTO user_activity (user_id, action) VALUES (?, ?)";
            $activity = "Updated market price for {$commodity} at {$market_location}";
            
            // Try to get the first admin user, or use NULL if none exists
            $user_check_sql = "SELECT user_id FROM users WHERE role = 'Admin' LIMIT 1";
            $user_check_result = $conn->query($user_check_sql);
            
            if ($user_check_result && $user_check_result->num_rows > 0) {
                $admin_user = $user_check_result->fetch_assoc();
                $user_id = $admin_user['user_id'];
            } else {
                $user_id = null;
            }
            
            if ($user_id) {
                $activity_stmt = $conn->prepare($activity_sql);
                $activity_stmt->bind_param("is", $user_id, $activity);
                $activity_stmt->execute();
                $activity_stmt->close();
            }
            
            echo json_encode([
                'status' => 'success', 
                'message' => 'Market price updated successfully!'
            ]);
        } else {
            throw new Exception("Error updating market price: " . $update_stmt->error);
        }
        $update_stmt->close();
    } else {
        // Insert new record
        $insert_sql = "INSERT INTO market_prices (commodity, unit, current_price, previous_price, market_location) VALUES (?, ?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("ssdds", $commodity, $unit, $current_price, $previous_price, $market_location);
        
        if ($insert_stmt->execute()) {
            // Log activity (only if we have a valid user_id)
            $activity_sql = "INSERT INTO user_activity (user_id, action) VALUES (?, ?)";
            $activity = "Added new market price for {$commodity} at {$market_location}";
            
            // Try to get the first admin user, or use NULL if none exists
            $user_check_sql = "SELECT user_id FROM users WHERE role = 'Admin' LIMIT 1";
            $user_check_result = $conn->query($user_check_sql);
            
            if ($user_check_result && $user_check_result->num_rows > 0) {
                $admin_user = $user_check_result->fetch_assoc();
                $user_id = $admin_user['user_id'];
            } else {
                $user_id = null;
            }
            
            if ($user_id) {
                $activity_stmt = $conn->prepare($activity_sql);
                $activity_stmt->bind_param("is", $user_id, $activity);
                $activity_stmt->execute();
                $activity_stmt->close();
            }
            
            echo json_encode([
                'status' => 'success', 
                'message' => 'Market price added successfully!'
            ]);
        } else {
            throw new Exception("Error adding market price: " . $insert_stmt->error);
        }
        $insert_stmt->close();
    }
    
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error', 
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}

$conn->close();
?>