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
                                <h6 id="avgYield">-- kg/ha</h6>
                                <span class="text-muted small">Calculated from farm data</span>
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
                                <h6 id="prodGrowth">--%</h6>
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
                                <h6 id="topCrop">--</h6>
                                <span class="text-muted small" id="topCropShare">--% of total production</span>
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
                                <h6 id="efficiencyScore">--%</h6>
                                <span class="text-muted small">Heuristic from yield per hectare</span>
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
            fetch('analytics-data.php')
                .then(r => r.json())
                .then(res => {
                    if (res.status !== 'success') return;
                    const d = res.data;

                    // Stats cards
                    document.getElementById('avgYield').textContent = (d.stats.average_yield_per_ha
                        ?.toFixed ? d.stats.average_yield_per_ha.toFixed(2) : d.stats
                        .average_yield_per_ha) + ' kg/ha';
                    document.getElementById('prodGrowth').textContent = (d.stats.production_growth_pct ??
                        '--') + '%';
                    document.getElementById('topCrop').textContent = d.stats.top_crop ?? '--';
                    document.getElementById('topCropShare').textContent = (d.stats.top_crop_share_pct ??
                        '--') + '% of total production';
                    document.getElementById('efficiencyScore').textContent = (d.stats.efficiency_score ??
                        '--') + '%';

                    // Line chart: production trends
                    const line = echarts.init(document.querySelector('#lineChart'));
                    line.setOption({
                        tooltip: {
                            trigger: 'axis'
                        },
                        xAxis: {
                            type: 'category',
                            data: d.trends.map(t => t.month_lbl)
                        },
                        yAxis: {
                            type: 'value'
                        },
                        series: [{
                            name: 'Total Yield',
                            type: 'line',
                            data: d.trends.map(t => Number(t.total_yield || 0))
                        }]
                    });

                    // Pie chart: crop distribution
                    const pie = echarts.init(document.querySelector('#pieChart'));
                    pie.setOption({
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
                            data: d.distribution.map(x => ({
                                name: x.crop_type,
                                value: Number(x.total_yield || 0)
                            }))
                        }]
                    });

                    // Bar chart: regional comparison
                    const bar = echarts.init(document.querySelector('#barChart'));
                    const regions = d.regional.map(r => r.region || 'Unknown');
                    bar.setOption({
                        tooltip: {
                            trigger: 'axis'
                        },
                        legend: {
                            data: ['Current Season', 'Previous Season']
                        },
                        xAxis: {
                            type: 'category',
                            data: regions
                        },
                        yAxis: {
                            type: 'value'
                        },
                        series: [{
                                name: 'Current Season',
                                type: 'bar',
                                data: d.regional.map(r => Number(r.current_season || 0))
                            },
                            {
                                name: 'Previous Season',
                                type: 'bar',
                                data: d.regional.map(r => Number(r.previous_season || 0))
                            }
                        ]
                    });
                })
                .catch(err => console.error('Analytics load failed', err));
        });
        </script>
    </section>
</main>
<!-- End #main -->

<?php 
  include '../admin/includes/footer.php';
?>