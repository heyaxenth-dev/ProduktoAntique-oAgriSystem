<?php 
include '../config/conn.php';

// Set content type to JSON for AJAX responses
header('Content-Type: application/json');

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    exit;
}

// Get form data
$farmers_name = trim($_POST['farmers_name'] ?? '');
$location = trim($_POST['location'] ?? '');
$crop_type = trim($_POST['crop_type'] ?? '');
$crop_variety = trim($_POST['crop_variety'] ?? '');
$area = floatval($_POST['area'] ?? 0);
$planting_date = $_POST['planting_date'] ?? '';
$harvest_date = $_POST['harvest_date'] ?? '';
$yield_estimate = floatval($_POST['yield_estimate'] ?? 0);
$soil_type = trim($_POST['soil_type'] ?? '');
$irrigation_type = trim($_POST['irrigation_type'] ?? '');
$fertilizer_used = trim($_POST['fertilizer_used'] ?? '');

// Validation
$errors = [];

if (empty($farmers_name)) {
    $errors[] = 'Farmer\'s name is required';
}

if (empty($location)) {
    $errors[] = 'Location is required';
}

if (empty($crop_type)) {
    $errors[] = 'Crop type is required';
}

if (empty($crop_variety)) {
    $errors[] = 'Crop variety is required';
}

if ($area <= 0) {
    $errors[] = 'Area must be greater than 0';
}

if (empty($planting_date)) {
    $errors[] = 'Planting date is required';
}

if (empty($harvest_date)) {
    $errors[] = 'Harvest date is required';
}

if ($yield_estimate < 0) {
    $errors[] = 'Yield estimate cannot be negative';
}

if (empty($soil_type)) {
    $errors[] = 'Soil type is required';
}

if (empty($irrigation_type)) {
    $errors[] = 'Irrigation type is required';
}

if (empty($fertilizer_used)) {
    $errors[] = 'Fertilizer used is required';
}

// If there are validation errors, return them
if (!empty($errors)) {
    echo json_encode(['status' => 'error', 'message' => implode(', ', $errors)]);
    exit;
}

// Start transaction
$conn->begin_transaction();

try {
    // Generate a unique email for the farmer (since email is required in users table)
    $base_email = strtolower(str_replace(' ', '.', $farmers_name)) . '@farmer.local';
    $email = $base_email;
    $counter = 1;
    
    // Check if email already exists and make it unique
    while (true) {
        $check_sql = "SELECT COUNT(*) as count FROM users WHERE email = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        $row = $result->fetch_assoc();
        $check_stmt->close();
        
        if ($row['count'] == 0) {
            break; // Email is unique
        }
        
        // Email exists, try with a number suffix
        $email = str_replace('@farmer.local', $counter . '@farmer.local', $base_email);
        $counter++;
    }
    
    // 1. Insert into users table
    $user_sql = "INSERT INTO users (name, email, password, role, location, status) VALUES (?, ?, ?, ?, ?, ?)";
    $hashed_password = password_hash('farmer123', PASSWORD_DEFAULT); // Default password
    $role = 'Farmer';
    $status = 'Active';
    
    $user_stmt = $conn->prepare($user_sql);
    $user_stmt->bind_param("ssssss", $farmers_name, $email, $hashed_password, $role, $location, $status);
    
    if (!$user_stmt->execute()) {
        throw new Exception("Error creating user: " . $user_stmt->error);
    }
    
    $user_id = $conn->insert_id;
    $user_stmt->close();
    
    // 2. Insert into farmers table
    $farmer_sql = "INSERT INTO farmers (user_id) VALUES (?)";
    $farmer_stmt = $conn->prepare($farmer_sql);
    $farmer_stmt->bind_param("i", $user_id);
    
    if (!$farmer_stmt->execute()) {
        throw new Exception("Error creating farmer: " . $farmer_stmt->error);
    }
    
    $farmer_id = $conn->insert_id;
    $farmer_stmt->close();
    
    // 3. Insert into farms table
    $farm_sql = "INSERT INTO farms (farmer_id, crop_type, crop_variety, area, planting_date, harvest_date, yield_estimate, soil_type, irrigation_type, fertilizer_used) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $farm_stmt = $conn->prepare($farm_sql);
    $farm_stmt->bind_param(
        "issdssdsss", 
        $farmer_id, 
        $crop_type, 
        $crop_variety, 
        $area, 
        $planting_date, 
        $harvest_date, 
        $yield_estimate, 
        $soil_type, 
        $irrigation_type, 
        $fertilizer_used
    );
    
    
    if (!$farm_stmt->execute()) {
        throw new Exception("Error creating farm: " . $farm_stmt->error);
    }
    
    $farm_stmt->close();
    
    // 4. Log user activity
    $activity_sql = "INSERT INTO user_activity (user_id, action) VALUES (?, ?)";
    $activity = "New farm data entry created";
    $activity_stmt = $conn->prepare($activity_sql);
    $activity_stmt->bind_param("is", $user_id, $activity);
    $activity_stmt->execute();
    $activity_stmt->close();
    
    // Commit transaction
    $conn->commit();
    
    echo json_encode([
        'status' => 'success', 
        'message' => 'Farm data successfully recorded!',
        'farmer_id' => $farmer_id,
        'user_id' => $user_id
    ]);
    
} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    
    echo json_encode([
        'status' => 'error', 
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}

$conn->close();
?>