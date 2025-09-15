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
                                <h6 id="totalFarmers">0</h6>
                                <span class="text-success small pt-1 fw-bold" id="farmersChange">0%</span>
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
                                <h6 id="activeCrops">0</h6>
                                <span class="text-success small pt-1 fw-bold" id="cropsChange">+0</span>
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
                                <h6 id="marketRecords">0</h6>
                                <span class="text-success small pt-1 fw-bold" id="marketChange">0%</span>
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
                                <h6 id="dataEntries">0</h6>
                                <span class="text-success small pt-1 fw-bold" id="entriesChange">0%</span>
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
                                    // Load chart data from backend
                                    loadChartData();
                                });

                                function loadChartData() {
                                    fetch('dashboard-data.php')
                                        .then(response => response.json())
                                        .then(data => {
                                            if (data.status === 'success') {
                                                const cropData = data.data.crop_production;
                                                const cropTypes = cropData.map(item => item.crop_type);
                                                const cropCounts = cropData.map(item => item.count);

                                                echarts.init(document.querySelector("#barChart")).setOption({
                                                    title: {
                                                        text: 'Crop Production Distribution',
                                                        left: 'center'
                                                    },
                                                    tooltip: {
                                                        trigger: 'axis',
                                                        axisPointer: {
                                                            type: 'shadow'
                                                        }
                                                    },
                                                    xAxis: {
                                                        type: 'category',
                                                        data: cropTypes,
                                                        axisLabel: {
                                                            rotate: 45
                                                        }
                                                    },
                                                    yAxis: {
                                                        type: 'value',
                                                        name: 'Number of Farms'
                                                    },
                                                    series: [{
                                                        data: cropCounts,
                                                        type: 'bar',
                                                        itemStyle: {
                                                            color: '#28a745'
                                                        }
                                                    }]
                                                });
                                            }
                                        })
                                        .catch(error => {
                                            console.error('Error loading chart data:', error);
                                        });
                                }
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

                                <ul class="list-group list-group-flush" id="recentActivityList">
                                    <li class="list-group-item d-flex justify-content-center align-items-center">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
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
                        <div class="weather-icon" id="weatherIcon">☁️</div>
                        <div class="temp" id="weatherTemp">--</div>
                        <div class="weather-info" id="weatherInfo">Loading...<br><small>Antique, Philippines</small>
                        </div>
                    </div>

                    <div class="details">
                        <div>
                            💧<br>Humidity<br><strong id="weatherHumidity">--</strong>
                        </div>
                        <div>
                            🌬️<br>Wind<br><strong id="weatherWind">--</strong>
                        </div>
                        <div>
                            🌧️<br>Rainfall<br><strong id="weatherRain">--</strong>
                        </div>
                    </div>

                    <div class="forecast">
                        <strong>4-Day Forecast</strong>
                        <div id="weatherForecast">
                            <div class="forecast-item">
                                <span>Loading</span> <span>…</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Weather Conditions -->

                <!-- Quick ACtions -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Quick Actions</h5>
                        <div class="d-flex flex-column">
                            <a href="data-entry.php" class="btn btn-success mb-2">
                                <i class="bi bi-plus"></i> Add New Farmer Crop Data
                            </a>
                            <button class="btn btn-secondary mb-2" type="button" onclick="openMarketPriceModal()">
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

<!-- Include Market Price Modal -->
<?php include 'market-price-modal.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load dashboard data
    loadDashboardData();
    // Load weather data
    loadWeather();
});

function loadDashboardData() {
    fetch('dashboard-data.php')
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // Update dashboard cards
                document.getElementById('totalFarmers').textContent = data.data.total_farmers;
                document.getElementById('activeCrops').textContent = data.data.active_crops;
                document.getElementById('marketRecords').textContent = data.data.market_records;
                document.getElementById('dataEntries').textContent = data.data.data_entries;

                // Update percentage changes
                document.getElementById('farmersChange').textContent = data.data.farmers_change + '%';
                document.getElementById('cropsChange').textContent = '+' + data.data.crops_change;
                document.getElementById('marketChange').textContent = data.data.market_change + '%';
                document.getElementById('entriesChange').textContent = data.data.entries_change + '%';

                // Update recent activity
                updateRecentActivity(data.data.recent_activity);

                // Reload chart data
                loadChartData();
            } else {
                console.error('Error loading dashboard data:', data.message);
            }
        })
        .catch(error => {
            console.error('Error loading dashboard data:', error);
        });
}

function updateRecentActivity(activities) {
    const activityList = document.getElementById('recentActivityList');

    if (activities.length === 0) {
        activityList.innerHTML = '<li class="list-group-item text-center text-muted">No recent activity</li>';
        return;
    }

    activityList.innerHTML = activities.map(activity => {
        const timeAgo = getTimeAgo(activity.created_at);
        const iconClass = getActivityIcon(activity.action);
        const iconColor = getActivityColor(activity.action);

        return `
            <li class="list-group-item d-flex justify-content-between align-items-start">
                <div class="d-flex align-items-center">
                    <div class="me-3 ${iconColor} fs-4"><i class="${iconClass}"></i></div>
                    <div>
                        <div class="fw-bold">${activity.name || 'System'}</div>
                        <small class="text-muted">${activity.action}</small>
                    </div>
                </div>
                <small class="text-muted">${timeAgo}</small>
            </li>
        `;
    }).join('');
}

function getActivityIcon(action) {
    if (action.includes('farm') || action.includes('crop')) {
        return 'bi bi-person-circle';
    } else if (action.includes('market') || action.includes('price')) {
        return 'bi bi-graph-up';
    } else if (action.includes('weather') || action.includes('alert')) {
        return 'bi bi-exclamation-triangle-fill';
    } else {
        return 'bi bi-gear-fill';
    }
}

function getActivityColor(action) {
    if (action.includes('farm') || action.includes('crop')) {
        return 'text-primary';
    } else if (action.includes('market') || action.includes('price')) {
        return 'text-success';
    } else if (action.includes('weather') || action.includes('alert')) {
        return 'text-warning';
    } else {
        return 'text-info';
    }
}

function getTimeAgo(dateString) {
    const now = new Date();
    const date = new Date(dateString);
    const diffInSeconds = Math.floor((now - date) / 1000);

    if (diffInSeconds < 60) {
        return 'Just now';
    } else if (diffInSeconds < 3600) {
        const minutes = Math.floor(diffInSeconds / 60);
        return `${minutes} minute${minutes > 1 ? 's' : ''} ago`;
    } else if (diffInSeconds < 86400) {
        const hours = Math.floor(diffInSeconds / 3600);
        return `${hours} hour${hours > 1 ? 's' : ''} ago`;
    } else {
        const days = Math.floor(diffInSeconds / 86400);
        return `${days} day${days > 1 ? 's' : ''} ago`;
    }
}

function loadWeather() {
    fetch('weather.php')
        .then(r => r.json())
        .then(res => {
            if (res.status !== 'success') return;
            const d = res.data;
            document.getElementById('weatherIcon').textContent = d.current.icon;
            const tempC = d.current.temperature_c != null ? Math.round(d.current.temperature_c) + '°C' : '--';
            document.getElementById('weatherTemp').textContent = tempC;
            document.getElementById('weatherInfo').innerHTML = 'Current conditions<br><small>' + d.location +
                '</small>';
            document.getElementById('weatherHumidity').textContent = (d.current.humidity != null ? d.current
                .humidity + '%' : '--');
            document.getElementById('weatherWind').textContent = (d.current.wind_kmh != null ? d.current.wind_kmh +
                ' km/h' : '--');
            document.getElementById('weatherRain').textContent = (d.current.precip_mm != null ? d.current
                .precip_mm + ' mm' : '--');

            const container = document.getElementById('weatherForecast');
            const formatter = new Intl.DateTimeFormat(undefined, {
                weekday: 'short'
            });
            container.innerHTML = (d.forecast || []).map((f, idx) => {
                const date = new Date(f.date);
                const label = idx === 0 ? 'Today' : (idx === 1 ? 'Tomorrow' : formatter.format(date));
                const tmax = f.tmax != null ? Math.round(f.tmax) + '°' : '--';
                const tmin = f.tmin != null ? Math.round(f.tmin) + '°' : '--';
                return `
                    <div class="forecast-item">
                        <span>${label}</span> <span>${f.icon} ${tmax} ${tmin}</span>
                    </div>
                `;
            }).join('');
        })
        .catch(err => {
            console.error('Weather load failed', err);
        });
}

// Function to open market price modal (defined in market-price-modal.php)
function openMarketPriceModal() {
    const modal = new bootstrap.Modal(document.getElementById('marketPriceModal'));
    modal.show();
}
</script>

<?php 
  // Include the footer from the admin dashboard
  // This will ensure that the footer is consistent with the admin theme
include '../admin/includes/footer.php';
?>