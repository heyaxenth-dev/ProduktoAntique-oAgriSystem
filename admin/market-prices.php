<?php 
  include '../admin/includes/header.php';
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

            <!-- Rice Card -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <h5 class="fw-bold">Rice</h5>
                            <span class="text-success small fw-bold"><i class="bi bi-arrow-up"></i> +5.3%</span>
                        </div>
                        <h3 class="fw-bold text-dark">₱45.50</h3>
                        <p class="text-muted mb-1">Previous Price: ₱43.20</p>
                        <small class="text-muted">per kg · San Jose Public Market</small><br>
                        <small class="text-muted">Updated 2 hours ago</small>
                    </div>
                </div>
            </div>

            <!-- Corn Card -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <h5 class="fw-bold">Corn</h5>
                            <span class="text-danger small fw-bold"><i class="bi bi-arrow-down"></i> -4.5%</span>
                        </div>
                        <h3 class="fw-bold text-dark">₱28.75</h3>
                        <p class="text-muted mb-1">Previous Price: ₱30.10</p>
                        <small class="text-muted">per kg · Hamtic Central Market</small><br>
                        <small class="text-muted">Updated 3 hours ago</small>
                    </div>
                </div>
            </div>

            <!-- Coconut Card -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <h5 class="fw-bold">Coconut</h5>
                            <span class="text-success small fw-bold"><i class="bi bi-arrow-up"></i> +3%</span>
                        </div>
                        <h3 class="fw-bold text-dark">₱15.25</h3>
                        <p class="text-muted mb-1">Previous Price: ₱14.80</p>
                        <small class="text-muted">per piece · Sibalom Market</small><br>
                        <small class="text-muted">Updated 1 hour ago</small>
                    </div>
                </div>
            </div>

            <!-- Sugarcane Card -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <h5 class="fw-bold">Sugarcane</h5>
                            <span class="text-success small fw-bold"><i class="bi bi-arrow-up"></i> +5.9%</span>
                        </div>
                        <h3 class="fw-bold text-dark">₱1,250.00</h3>
                        <p class="text-muted mb-1">Previous Price: ₱1,180.00</p>
                        <small class="text-muted">per ton · Regional Trading Post</small><br>
                        <small class="text-muted">Updated 4 hours ago</small>
                    </div>
                </div>
            </div>

            <!-- Banana Card -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <h5 class="fw-bold">Banana</h5>
                            <span class="text-danger small fw-bold"><i class="bi bi-arrow-down"></i> -9.1%</span>
                        </div>
                        <h3 class="fw-bold text-dark">₱35.00</h3>
                        <p class="text-muted mb-1">Previous Price: ₱38.50</p>
                        <small class="text-muted">per kg · Culasi Market</small><br>
                        <small class="text-muted">Updated 2 hours ago</small>
                    </div>
                </div>
            </div>

            <!-- Vegetables Card -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <h5 class="fw-bold">Vegetables (Mixed)</h5>
                            <span class="text-success small fw-bold"><i class="bi bi-arrow-up"></i> +6.7%</span>
                        </div>
                        <h3 class="fw-bold text-dark">₱55.80</h3>
                        <p class="text-muted mb-1">Previous Price: ₱52.30</p>
                        <small class="text-muted">per kg · Tobias Fornier Market</small><br>
                        <small class="text-muted">Updated 1 hour ago</small>
                    </div>
                </div>
            </div>

        </div>

        <!-- Price Alerts -->
        <div class="card mt-4">
            <div class="card-body">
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
                    <div class="card-body">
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
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Quick Actions</h5>
                        <button class="btn btn-success w-100 mb-2">Set Price Alert</button>
                        <button class="btn btn-primary w-100 mb-2">Update Market Price</button>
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
?>