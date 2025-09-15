<?php 
  include '../admin/includes/header.php';
  include '../config/conn.php';
?>

<main id="main" class="main">
    <!-- Page Title -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Market Prices</h2>
            <p class="text-muted mb-0">Real-time agricultural commodity prices across Antique markets</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <select class="form-select form-select-sm">
                <option>Last 7 days</option>
                <option>Last 30 days</option>
                <option>Last 6 months</option>
            </select>
            <button class="btn btn-success btn-sm">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </button>
        </div>
    </div>
    <section class="section dashboard">


        <!-- Market Prices Cards -->
        <div class="row g-3">
            <?php
// Fetch market prices from DB
$prices_sql = "SELECT commodity, unit, current_price, previous_price, market_location, updated_at FROM market_prices ORDER BY updated_at DESC";
$prices_res = $conn->query($prices_sql);
if ($prices_res && $prices_res->num_rows > 0) {
    while ($row = $prices_res->fetch_assoc()) {
        $commodity = htmlspecialchars($row['commodity'] ?? '');
        $unit = htmlspecialchars($row['unit'] ?? '');
        $current = (float)($row['current_price'] ?? 0);
        $previous = (float)($row['previous_price'] ?? 0);
        $location = htmlspecialchars($row['market_location'] ?? '');
        $updated_at = $row['updated_at'] ?? null;

        $change = ($previous > 0) ? (($current - $previous) / $previous) * 100 : 0;
        $is_up = $change >= 0;
        $badge_class = $is_up ? 'text-success' : 'text-danger';
        $arrow_icon = $is_up ? 'bi-arrow-up' : 'bi-arrow-down';

        // time ago
        $timeago = 'Updated recently';
        if ($updated_at) {
            $ts = strtotime($updated_at);
            $diff = time() - $ts;
            if ($diff < 3600) { $mins = floor($diff/60); $timeago = ($mins>0? $mins.' minutes ago' : 'Just now'); }
            elseif ($diff < 86400) { $hrs = floor($diff/3600); $timeago = $hrs.' hours ago'; }
            else { $days = floor($diff/86400); $timeago = $days.' days ago'; }
        }

        echo "\t\t\t<div class=\"col-md-4\">\n";
        echo "\t\t\t\t<div class=\"card\">\n";
        echo "\t\t\t\t\t<div class=\"card-body p-3\">\n"; // padding fix
        echo "\t\t\t\t\t\t<div class=\"d-flex justify-content-between align-items-start\">\n";
        echo "\t\t\t\t\t\t\t<h5 class=\"fw-bold\">{$commodity}</h5>\n";
        echo "\t\t\t\t\t\t\t<span class=\"{$badge_class} small fw-bold\"><i class=\"bi {$arrow_icon}\"></i> ".number_format(abs($change),1)."%</span>\n";
        echo "\t\t\t\t\t\t</div>\n";
        echo "\t\t\t\t\t\t<h3 class=\"fw-bold text-dark\">₱".number_format($current,2)."</h3>\n";
        echo "\t\t\t\t\t\t<p class=\"text-muted mb-1\">Previous Price: ₱".number_format($previous,2)."</p>\n";
        $unit_disp = $unit ? " per {$unit}" : '';
        echo "\t\t\t\t\t\t<small class=\"text-muted\">{$unit_disp} · {$location}</small><br>\n";
        echo "\t\t\t\t\t\t<small class=\"text-muted\">Updated {$timeago}</small>\n";
        echo "\t\t\t\t\t</div>\n";
        echo "\t\t\t\t</div>\n";
        echo "\t\t\t</div>\n";
    }
} else {
    echo "\t\t\t<div class=\"col-12\"><div class=\"alert alert-info\">No market prices found.</div></div>\n";
}
?>
        </div>

        <!-- Price Alerts -->
        <div class="card mt-4">
            <div class="card-body p-3">
                <h5 class="fw-bold mb-3">Price Alerts</h5>

                <div class="d-flex align-items-center mb-3 p-2 border rounded">
                    <span class="badge bg-success me-3"><i class="bi bi-arrow-up"></i></span>
                    <div class="flex-grow-1">
                        <strong>Rice</strong> - Price increased by 5% in the last 24 hours
                    </div>
                    <small class="text-muted">2 hours ago</small>
                </div>

                <div class="d-flex align-items-center mb-3 p-2 border rounded">
                    <span class="badge bg-danger me-3"><i class="bi bi-arrow-down"></i></span>
                    <div class="flex-grow-1">
                        <strong>Banana</strong> - Significant price drop detected (-9%)
                    </div>
                    <small class="text-muted">3 hours ago</small>
                </div>

                <div class="d-flex align-items-center p-2 border rounded">
                    <span class="badge bg-primary me-3"><i class="bi bi-graph-up"></i></span>
                    <div class="flex-grow-1">
                        <strong>Vegetables</strong> - Price reached target threshold of ₱55/kg
                    </div>
                    <small class="text-muted">1 hour ago</small>
                </div>
            </div>
        </div>

        <!-- Market Summary & Quick Actions -->
        <div class="row mt-4 g-3">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body p-3">
                        <h5 class="fw-bold mb-3">Market Summary</h5>
                        <p class="mb-1">Total Markets Tracked <span class="fw-bold float-end">12</span></p>
                        <p class="mb-1">Price Updates Today <span class="fw-bold float-end">47</span></p>
                        <p class="mb-1">Average Price Change <span class="fw-bold float-end text-success">+2.1%</span>
                        </p>
                        <p class="mb-0">Most Active Market <span class="fw-bold float-end">San Jose Public
                                Market</span></p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body p-3">
                        <h5 class="fw-bold mb-3">Quick Actions</h5>
                        <button class="btn btn-success w-100 mb-2" type="button" onclick="openMarketPriceModal()">Set
                            Price Alert</button>
                        <button class="btn btn-primary w-100 mb-2" type="button" onclick="openMarketPriceModal()">Update
                            Market Price</button>
                        <button class="btn btn-info w-100 mb-2">Export Price Report</button>
                        <button class="btn btn-warning w-100">View Price History</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php 
  include '../admin/includes/footer.php';
  // Include market price modal used also on dashboard
  include 'market-price-modal.php';
?>