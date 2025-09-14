<?php 
include '.././config/conn.php';

$farmers_name = $_POST['farmers_name'] ?? '';
$location = $_POST['location'] ?? '';
$crop_type = $_POST['crop_type'] ?? '';
$crop_variety = $_POST['crop_variety'] ?? '';
$area = $_POST['area'] ?? 0;
$planting_date = $_POST['planting_date'] ?? '';
$harvest_date = $_POST['harvest_date'] ?? '';
$yield_estimate = $_POST['yield_estimate'] ?? 0;
$soil_type = $_POST['soil_type'] ?? '';
$irrigation_type = $_POST['irrigation_type'] ?? '';
$fertilizer_used = $_POST['fertilizer_used'] ?? '';

$sql = "INSERT INTO farmer_data 
(farmers_name, location, crop_type, crop_variety, area, planting_date, harvest_date, yield_estimate, soil_type, irrigation_type, fertilizer_used) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssdsssdss", $farmers_name, $location, $crop_type, $crop_variety, $area, $planting_date, $harvest_date, $yield_estimate, $soil_type, $irrigation_type, $fertilizer_used);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "Database error: " . $stmt->error;
}


$stmt->close();
$conn->close();
?>