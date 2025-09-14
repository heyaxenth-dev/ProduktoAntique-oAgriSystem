<?php 
  include '../admin/includes/header.php';
?>

<main id="main" class="main">
    <div class="pagetitle mb-2">
        <h1>Analytics Dashboard</h1>
        <p>Comprehensive data analysis and insights for agricultural production</p>
    </div>
    <!-- End Page Title -->

    <section class="section dashboard">
        <!-- Top Stats Cards -->
        <div class="row">
            <!-- Average Yield Card -->
            <div class="col-xxl-3 col-md-6">
                <div class="card info-card sales-card">
                    <div class="card-body">
                        <h5 class="card-title">Average Yield</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-bar-chart-line"></i>
                            </div>
                            <div class="ps-3">
                                <h6>4,250 kg/ha</h6>
                                <span class="text-success small fw-bold">↑ 8.5%</span>
                                <span class="text-muted small">from last season</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Average Yield Card -->

            <!-- Production Growth Card -->
            <div class="col-xxl-3 col-md-6">
                <div class="card info-card revenue-card">
                    <div class="card-body">
                        <h5 class="card-title">Production Growth</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-graph-up-arrow"></i>
                            </div>
                            <div class="ps-3">
                                <h6>12.3%</h6>
                                <span class="text-success small fw-bold">↑</span>
                                <span class="text-muted small">Compared to last year</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Production Growth Card -->

            <!-- Top Performing Crop Card -->
            <div class="col-xxl-3 col-md-6">
                <div class="card info-card customers-card">
                    <div class="card-body">
                        <h5 class="card-title">Top Performing Crop</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-clock-history"></i>
                            </div>
                            <div class="ps-3">
                                <h6>Rice</h6>
                                <span class="text-muted small">35% of total production</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Top Performing Crop Card -->

            <!-- Efficiency Score Card -->
            <div class="col-xxl-3 col-md-6">
                <div class="card info-card sales-card">
                    <div class="card-body">
                        <h5 class="card-title">Efficiency Score</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-speedometer2"></i>
                            </div>
                            <div class="ps-3">
                                <h6>87%</h6>
                                <span class="text-success small fw-bold">↑ 5%</span>
                                <span class="text-muted small">improvement</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Efficiency Score Card -->
        </div>
        <!-- End Top Stats Cards -->

        <div class="row">
            <!-- Left Column -->
            <div class="col-lg-8">
                <!-- Production Trends -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Production Trends</h5>
                        <div id="lineChart" style="min-height: 400px;" class="echart"></div>
                    </div>
                </div>

                <!-- Regional Yield Comparison -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Regional Yield Comparison</h5>
                        <div id="barChart" style="min-height: 400px;" class="echart"></div>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-lg-4">
                <!-- Crop Distribution -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Crop Distribution</h5>
                        <div id="pieChart" style="min-height: 350px;" class="echart"></div>
                    </div>
                </div>

                <!-- Key Insights -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Key Insights</h5>
                        <ul class="list-unstyled">
                            <li>✅ <strong>Rice Production Leading:</strong> Rice dominates with 35% of production.</li>
                            <li>🌽 <strong>Corn Growth:</strong> Corn production increased by 15% vs last season.</li>
                            <li>📊 <strong>Regional Performance:</strong> Hamtic region has the highest yield.</li>
                            <li>📅 <strong>Seasonal Trends:</strong> Peaks during dry season (Mar–May).</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Scripts -->
        <script>
        document.addEventListener("DOMContentLoaded", () => {
            // Line Chart
            echarts.init(document.querySelector("#lineChart")).setOption({
                tooltip: {
                    trigger: 'axis'
                },
                legend: {
                    data: ['Rice', 'Corn', 'Coconut']
                },
                xAxis: {
                    type: 'category',
                    data: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun']
                },
                yAxis: {
                    type: 'value'
                },
                series: [{
                        name: 'Rice',
                        type: 'line',
                        data: [4500, 4700, 4900, 5100, 5300, 5500]
                    },
                    {
                        name: 'Corn',
                        type: 'line',
                        data: [3000, 3100, 3200, 3300, 3400, 3500]
                    },
                    {
                        name: 'Coconut',
                        type: 'line',
                        data: [2000, 2000, 2100, 2200, 2300, 2400]
                    }
                ]
            });

            // Pie Chart
            echarts.init(document.querySelector("#pieChart")).setOption({
                tooltip: {
                    trigger: 'item'
                },
                legend: {
                    top: '5%',
                    left: 'center'
                },
                series: [{
                    name: 'Crop Share',
                    type: 'pie',
                    radius: ['40%', '70%'],
                    data: [{
                            value: 35,
                            name: 'Rice'
                        },
                        {
                            value: 25,
                            name: 'Corn'
                        },
                        {
                            value: 20,
                            name: 'Coconut'
                        },
                        {
                            value: 12,
                            name: 'Sugarcane'
                        },
                        {
                            value: 8,
                            name: 'Others'
                        }
                    ]
                }]
            });

            // Bar Chart
            echarts.init(document.querySelector("#barChart")).setOption({
                tooltip: {
                    trigger: 'axis'
                },
                legend: {
                    data: ['Current Season', 'Previous Season']
                },
                xAxis: {
                    type: 'category',
                    data: ['Hamtic', 'San Jose', 'Sibalom', 'Culasi', 'Tobias Fornier']
                },
                yAxis: {
                    type: 'value'
                },
                series: [{
                        name: 'Current Season',
                        type: 'bar',
                        data: [4800, 3500, 4000, 3700, 3600]
                    },
                    {
                        name: 'Previous Season',
                        type: 'bar',
                        data: [4500, 3200, 3800, 3400, 3300]
                    }
                ]
            });
        });
        </script>
    </section>
</main>
<!-- End #main -->

<?php 
  include '../admin/includes/footer.php';
?>