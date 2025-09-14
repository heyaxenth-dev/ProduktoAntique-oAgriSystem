<?php 
  include '../admin/includes/header.php';
?>

<main id="main" class="main">
    <div class="pagetitle mb-2">
        <h1>Dashboard</h1>
        <p>Welcome to Produkto Antiqueños Agricultural Information System</p>
    </div>
    <!-- End Page Title -->

    <section class="section dashboard">
        <!-- Center Cards -->
        <div class="row">
            <!-- Total Farmers Card -->
            <div class="col-xxl-3 col-md-6">
                <div class="card info-card sales-card">
                    <div class="filter">
                        <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                            <li class="dropdown-header text-start">
                                <h6>Filter</h6>
                            </li>

                            <li><a class="dropdown-item" href="#">Today</a></li>
                            <li><a class="dropdown-item" href="#">This Month</a></li>
                            <li><a class="dropdown-item" href="#">This Year</a></li>
                        </ul>
                    </div>

                    <div class="card-body">
                        <h5 class="card-title">
                            Total Farmers <span>| This Month</span>
                        </h5>

                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-people"></i>
                            </div>
                            <div class="ps-3">
                                <h6>1,247</h6>
                                <span class="text-success small pt-1 fw-bold">12%</span>
                                <span class="text-muted small pt-2 ps-1">increase</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Total Farmers Card -->

            <!-- Active Crops Card -->
            <div class="col-xxl-3 col-md-6">
                <div class="card info-card revenue-card">
                    <div class="filter">
                        <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                            <li class="dropdown-header text-start">
                                <h6>Filter</h6>
                            </li>

                            <li><a class="dropdown-item" href="#">Today</a></li>
                            <li><a class="dropdown-item" href="#">This Month</a></li>
                            <li><a class="dropdown-item" href="#">This Year</a></li>
                        </ul>
                    </div>

                    <div class="card-body">
                        <h5 class="card-title">
                            Active Crops <span>| This Month</span>
                        </h5>

                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-flower1"></i>
                            </div>
                            <div class="ps-3">
                                <h6>23</h6>
                                <span class="text-success small pt-1 fw-bold">+3</span>
                                <span class="text-muted small pt-2 ps-1">from last month</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Active Crops Card -->

            <!-- Market Records Card -->
            <div class="col-xxl-3 col-md-6">
                <div class="card info-card customers-card">
                    <div class="filter">
                        <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                            <li class="dropdown-header text-start">
                                <h6>Filter</h6>
                            </li>

                            <li><a class="dropdown-item" href="#">Today</a></li>
                            <li><a class="dropdown-item" href="#">This Month</a></li>
                            <li><a class="dropdown-item" href="#">This Year</a></li>
                        </ul>
                    </div>

                    <div class="card-body">
                        <h5 class="card-title">
                            Market Records <span>| This Month</span>
                        </h5>

                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-graph-up"></i>
                            </div>
                            <div class="ps-3">
                                <h6>5,891</h6>
                                <span class="text-success small pt-1 fw-bold">8.2%</span>
                                <span class="text-muted small pt-2 ps-1">increase</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Market Records Card -->

            <!-- Data Entries Card -->
            <div class="col-xxl-3 col-md-6">
                <div class="card info-card sales-card">
                    <div class="filter">
                        <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                            <li class="dropdown-header text-start">
                                <h6>Filter</h6>
                            </li>

                            <li><a class="dropdown-item" href="#">Today</a></li>
                            <li><a class="dropdown-item" href="#">This Month</a></li>
                            <li><a class="dropdown-item" href="#">This Year</a></li>
                        </ul>
                    </div>

                    <div class="card-body">
                        <h5 class="card-title">
                            Data Entries <span>| This Month</span>
                        </h5>

                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-bar-chart"></i>
                            </div>
                            <div class="ps-3">
                                <h6>12,456</h6>
                                <span class="text-success small pt-1 fw-bold">15%</span>
                                <span class="text-muted small pt-2 ps-1">increase</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Data Entries Card -->
        </div>
        <!-- End Center Cards -->

        <div class="row">
            <!-- Left side columns -->
            <div class="col-lg-8">
                <div class="row">

                    <!-- Reports -->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Crop Production Overview</h5>

                                <!-- Crop Production Overview -->
                                <div id="barChart" style="min-height: 400px;" class="echart"></div>

                                <script>
                                document.addEventListener("DOMContentLoaded", () => {
                                    echarts.init(document.querySelector("#barChart")).setOption({
                                        xAxis: {
                                            type: 'category',
                                            data: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']
                                        },
                                        yAxis: {
                                            type: 'value'
                                        },
                                        series: [{
                                            data: [120, 200, 150, 80, 70, 110, 130],
                                            type: 'bar'
                                        }]
                                    });
                                });
                                </script>
                                <!-- End Crop Production Overview -->

                            </div>
                        </div>
                    </div>
                    <!-- End Reports -->

                    <!-- Recent Activity -->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body pb-0">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="card-title mb-0">Recent Activity</h5>
                                    <a href="#" class="text-success small">View All</a>
                                </div>

                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex justify-content-between align-items-start">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3 text-primary fs-4"><i class="bi bi-person-circle"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold">Juan Dela Cruz</div>
                                                <small class="text-muted">Added rice harvest data<br>Barangay San
                                                    Jose</small>
                                            </div>
                                        </div>
                                        <small class="text-muted">2 hours ago</small>
                                    </li>

                                    <li class="list-group-item d-flex justify-content-between align-items-start">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3 text-success fs-4"><i class="bi bi-gear-fill"></i></div>
                                            <div>
                                                <div class="fw-bold">System</div>
                                                <small class="text-muted">Market prices updated<br>Regional
                                                    Market</small>
                                            </div>
                                        </div>
                                        <small class="text-muted">4 hours ago</small>
                                    </li>

                                    <li class="list-group-item d-flex justify-content-between align-items-start">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3 text-warning fs-4"><i
                                                    class="bi bi-exclamation-triangle-fill"></i></div>
                                            <div>
                                                <div class="fw-bold">Weather Service</div>
                                                <small class="text-muted">Heavy rain alert
                                                    issued<br>Province-wide</small>
                                            </div>
                                        </div>
                                        <small class="text-muted">6 hours ago</small>
                                    </li>

                                    <li class="list-group-item d-flex justify-content-between align-items-start">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3 text-primary fs-4"><i class="bi bi-person-circle"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold">Maria Santos</div>
                                                <small class="text-muted">Updated corn production data<br>Barangay
                                                    Poblacion</small>
                                            </div>
                                        </div>
                                        <small class="text-muted">8 hours ago</small>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- End Recent Activity -->
                </div>
            </div>
            <!-- End Left side columns -->

            <!-- Right side columns -->
            <div class="col-lg-4">
                <!-- Weather Conditions -->
                <div class="card text-center p-4">
                    <div>
                        <div class="weather-icon">☁️</div>
                        <div class="temp">28°C</div>
                        <div class="weather-info">Partly Cloudy<br><small>Antique, Philippines</small></div>
                    </div>

                    <div class="details">
                        <div>
                            💧<br>Humidity<br><strong>75%</strong>
                        </div>
                        <div>
                            🌬️<br>Wind<br><strong>12 km/h</strong>
                        </div>
                        <div>
                            🌧️<br>Rainfall<br><strong>2.5 mm</strong>
                        </div>
                    </div>

                    <div class="forecast">
                        <strong>4-Day Forecast</strong>
                        <div class="forecast-item">
                            <span>Today</span> <span>☁️ 30° 24°</span>
                        </div>
                        <div class="forecast-item">
                            <span>Tomorrow</span> <span>🌧️ 27° 22°</span>
                        </div>
                        <div class="forecast-item">
                            <span>Wed</span> <span>☀️ 32° 25°</span>
                        </div>
                        <div class="forecast-item">
                            <span>Thu</span> <span>☁️ 29° 23°</span>
                        </div>
                    </div>
                </div>
                <!-- End Weather Conditions -->

                <!-- Quick ACtions -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Quick Actions</h5>
                        <div class="d-flex flex-column">
                            <button class="btn btn-success mb-2" type="button">
                                <i class="bi bi-plus"></i> Add New Farmer Crop Data
                            </button>
                            <button class="btn btn-secondary mb-2" type="button">
                                <i class="bi bi-pencil-square"></i> Update Market Prices
                            </button>
                            <button class="btn btn-primary mb-2" type="button">
                                <i class="bi bi-file-earmark-text"></i> Generate Report
                            </button>
                        </div>
                        <!-- End Quick Actions -->
                    </div>
                    <!-- End Right side columns -->
                </div>
            </div>
            <!-- End Right side columns -->
    </section>
</main>
<!-- End #main -->

<?php 
  // Include the footer from the admin dashboard
  // This will ensure that the footer is consistent with the admin theme
include '../admin/includes/footer.php';
?>