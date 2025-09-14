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
            <!-- Average Yield -->
            <div class="col-xxl-3 col-md-6">
                <div class="card info-card sales-card">
                    <div class="card-body">
                        <h5 class="card-title">Average Yield</h5>
                        <h2>4,250 kg/ha</h2>
                        <span class="text-success small">↑ 8.5% from last season</span>
                    </div>
                </div>
            </div>

            <!-- Production Growth -->
            <div class="col-xxl-3 col-md-6">
                <div class="card info-card">
                    <div class="card-body">
                        <h5 class="card-title">Production Growth</h5>
                        <h2>12.3%</h2>
                        <span class="text-success small">↑ Compared to last year</span>
                    </div>
                </div>
            </div>

            <!-- Top Performing Crop -->
            <div class="col-xxl-3 col-md-6">
                <div class="card info-card">
                    <div class="card-body">
                        <h5 class="card-title">Top Performing Crop</h5>
                        <h2>Rice</h2>
                        <span class="text-muted small">35% of total production</span>
                    </div>
                </div>
            </div>

            <!-- Efficiency Score -->
            <div class="col-xxl-3 col-md-6">
                <div class="card info-card">
                    <div class="card-body">
                        <h5 class="card-title">Efficiency Score</h5>
                        <h2>87%</h2>
                        <span class="text-success small">↑ 5% improvement</span>
                    </div>
                </div>
            </div>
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
                            <li>✅ <strong>Rice Production Leading:</strong> Rice continues to be the dominant crop with
                                35% of production.</li>
                            <li>🌽 <strong>Corn Shows Strong Growth:</strong> Corn production increased by 15% compared
                                to the previous season.</li>
                            <li>📊 <strong>Regional Performance:</strong> Hamtic region shows the highest yield
                                performance.</li>
                            <li>📅 <strong>Seasonal Trends:</strong> Production peaks observed during dry season
                                (March–May).</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Scripts -->
        <script>
        document.addEventListener("DOMContentLoaded", () => {
            // Line Chart (Production Trends)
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

            // Pie Chart (Crop Distribution)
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

            // Bar Chart (Regional Yield Comparison)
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