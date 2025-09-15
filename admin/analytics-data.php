<?php
include '../config/conn.php';
header('Content-Type: application/json');

try {
    // Average yield (kg/ha) if yield_estimate is kg and area is ha
    $avg_yield_sql = "SELECT ROUND(AVG(CASE WHEN area > 0 THEN (yield_estimate/area) END), 2) AS avg_yield_per_ha FROM farms";
    $avg_yield = ($conn->query($avg_yield_sql)->fetch_assoc()['avg_yield_per_ha']) ?? 0;

    // Production growth: compare total yield current year vs previous year
    $growth_sql = "SELECT 
        SUM(CASE WHEN YEAR(planting_date) = YEAR(CURDATE()) THEN yield_estimate ELSE 0 END) AS current_total,
        SUM(CASE WHEN YEAR(planting_date) = YEAR(CURDATE())-1 THEN yield_estimate ELSE 0 END) AS previous_total
        FROM farms";
    $growth_row = $conn->query($growth_sql)->fetch_assoc();
    $current_total = (float)($growth_row['current_total'] ?? 0);
    $previous_total = (float)($growth_row['previous_total'] ?? 0);
    $production_growth_pct = ($previous_total > 0) ? round((($current_total - $previous_total) / $previous_total) * 100, 1) : 0.0;

    // Top performing crop by total yield
    $top_crop_sql = "SELECT crop_type, SUM(yield_estimate) AS total_yield
                     FROM farms
                     GROUP BY crop_type
                     ORDER BY total_yield DESC
                     LIMIT 1";
    $top_crop_row = $conn->query($top_crop_sql)->fetch_assoc();
    $top_crop = $top_crop_row['crop_type'] ?? null;
    $top_crop_share_sql = "SELECT 
        (SUM(CASE WHEN crop_type = ? THEN yield_estimate ELSE 0 END) / NULLIF(SUM(yield_estimate),0)) * 100 AS pct
        FROM farms";
    $stmt = $conn->prepare($top_crop_share_sql);
    $pct_share = 0;
    if ($top_crop) {
        $stmt->bind_param('s', $top_crop);
        $stmt->execute();
        $pct_share = round(($stmt->get_result()->fetch_assoc()['pct']) ?? 0, 1);
        $stmt->close();
    }

    // Efficiency score heuristic: normalized ratio of yield/area vs median
    $efficiency_sql = "SELECT CASE WHEN area>0 THEN (yield_estimate/area) END AS ypha FROM farms WHERE area>0";
    $eff_res = $conn->query($efficiency_sql);
    $ypha = [];
    while ($r = $eff_res->fetch_assoc()) { $ypha[] = (float)$r['ypha']; }
    sort($ypha);
    $median = (count($ypha) ? $ypha[(int)floor(count($ypha)/2)] : 0);
    $efficiency_score = $median > 0 ? max(0, min(100, round(($avg_yield / $median) * 70 + 30))) : 0; // 30-100 scale

    // Production trends: last 6 months total yield
    $trend_sql = "SELECT DATE_FORMAT(planting_date, '%b') AS month_lbl,
                         DATE_FORMAT(planting_date, '%Y-%m') AS ym,
                         SUM(yield_estimate) AS total_yield
                  FROM farms
                  WHERE planting_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                  GROUP BY DATE_FORMAT(planting_date, '%Y-%m')
                  ORDER BY ym";
    $trend = [];
    $res = $conn->query($trend_sql);
    while ($row = $res->fetch_assoc()) { $trend[] = $row; }

    // Crop distribution by yield share
    $distribution_sql = "SELECT crop_type, SUM(yield_estimate) AS total_yield
                         FROM farms GROUP BY crop_type ORDER BY total_yield DESC";
    $distribution = [];
    $res2 = $conn->query($distribution_sql);
    while ($row = $res2->fetch_assoc()) { $distribution[] = $row; }

    // Regional comparison (by users.location joined via farmers->users)
    $regional_sql = "SELECT u.location AS region, 
                            SUM(f.yield_estimate) AS current_season,
                            SUM(CASE WHEN YEAR(f.planting_date) = YEAR(CURDATE())-1 THEN f.yield_estimate ELSE 0 END) AS previous_season
                     FROM farms f
                     JOIN farmers fa ON f.farmer_id = fa.farmer_id
                     JOIN users u ON fa.user_id = u.user_id
                     WHERE YEAR(f.planting_date) = YEAR(CURDATE())
                     GROUP BY u.location";
    $regional = [];
    $res3 = $conn->query($regional_sql);
    while ($row = $res3->fetch_assoc()) { $regional[] = $row; }

    echo json_encode([
        'status' => 'success',
        'data' => [
            'stats' => [
                'average_yield_per_ha' => (float)$avg_yield,
                'production_growth_pct' => (float)$production_growth_pct,
                'top_crop' => $top_crop,
                'top_crop_share_pct' => (float)$pct_share,
                'efficiency_score' => (int)$efficiency_score
            ],
            'trends' => $trend,
            'distribution' => $distribution,
            'regional' => $regional
        ]
    ]);

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
?>