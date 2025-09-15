<?php
include '../config/conn.php';

// Set content type to JSON
header('Content-Type: application/json');

try {
    // Get total farmers count
    $farmers_sql = "SELECT COUNT(*) as total_farmers FROM farmers";
    $farmers_result = $conn->query($farmers_sql);
    $total_farmers = $farmers_result->fetch_assoc()['total_farmers'];

    // Get active crops count (farms with harvest_date in the future)
    $active_crops_sql = "SELECT COUNT(*) as active_crops FROM farms WHERE harvest_date > CURDATE()";
    $active_crops_result = $conn->query($active_crops_sql);
    $active_crops = $active_crops_result->fetch_assoc()['active_crops'];

    // Get market records count
    $market_sql = "SELECT COUNT(*) as market_records FROM market_prices";
    $market_result = $conn->query($market_sql);
    $market_records = $market_result->fetch_assoc()['market_records'];

    // Get data entries count (total farms)
    $data_entries_sql = "SELECT COUNT(*) as data_entries FROM farms";
    $data_entries_result = $conn->query($data_entries_sql);
    $data_entries = $data_entries_result->fetch_assoc()['data_entries'];

    // Get recent activity
    $activity_sql = "SELECT ua.*, u.name, u.role 
                     FROM user_activity ua 
                     LEFT JOIN users u ON ua.user_id = u.user_id 
                     ORDER BY ua.created_at DESC 
                     LIMIT 10";
    $activity_result = $conn->query($activity_sql);
    $recent_activity = [];
    while ($row = $activity_result->fetch_assoc()) {
        $recent_activity[] = $row;
    }

    // Get crop production data for charts
    $crop_production_sql = "SELECT 
                            crop_type, 
                            COUNT(*) as count,
                            SUM(area) as total_area,
                            AVG(yield_estimate) as avg_yield
                            FROM farms 
                            GROUP BY crop_type 
                            ORDER BY count DESC";
    $crop_production_result = $conn->query($crop_production_sql);
    $crop_production = [];
    while ($row = $crop_production_result->fetch_assoc()) {
        $crop_production[] = $row;
    }

    // Get monthly data entries for trend
    $monthly_entries_sql = "SELECT 
                            DATE_FORMAT(created_at, '%Y-%m') as month,
                            COUNT(*) as entries
                            FROM farms 
                            WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
                            GROUP BY DATE_FORMAT(created_at, '%Y-%m')
                            ORDER BY month";
    $monthly_entries_result = $conn->query($monthly_entries_sql);
    $monthly_entries = [];
    while ($row = $monthly_entries_result->fetch_assoc()) {
        $monthly_entries[] = $row;
    }

    // Get market prices for display
    $market_prices_sql = "SELECT * FROM market_prices ORDER BY updated_at DESC LIMIT 6";
    $market_prices_result = $conn->query($market_prices_sql);
    $market_prices = [];
    while ($row = $market_prices_result->fetch_assoc()) {
        $market_prices[] = $row;
    }

    // Calculate percentage changes
    $farmers_change = 0; // You can calculate this based on previous month data
    $crops_change = 0;
    $market_change = 0;
    $entries_change = 0;

    $response = [
        'status' => 'success',
        'data' => [
            'total_farmers' => $total_farmers,
            'active_crops' => $active_crops,
            'market_records' => $market_records,
            'data_entries' => $data_entries,
            'farmers_change' => $farmers_change,
            'crops_change' => $crops_change,
            'market_change' => $market_change,
            'entries_change' => $entries_change,
            'recent_activity' => $recent_activity,
            'crop_production' => $crop_production,
            'monthly_entries' => $monthly_entries,
            'market_prices' => $market_prices
        ]
    ];

    echo json_encode($response);

} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}

$conn->close();
?>
