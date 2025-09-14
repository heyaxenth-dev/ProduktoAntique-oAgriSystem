<?php 
  include '../admin/includes/header.php';
?>

<main id="main" class="main">
    <div class="pagetitle mb-2">
        <h1>Reports</h1>
        <p>Generate comprehensive reports and analytics for agricultural data</p>
    </div>
    <!-- End Page Title -->

    <section class="section dashboard">
        <div class="row">
            <!-- Left: Generate New Report & Preview -->
            <div class="col-lg-8">
                <!-- Generate New Report Card -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Generate New Report</h5>

                        <!-- Report Type Options -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <div class="report-type-card border rounded p-3 active" data-type="production"
                                    style="cursor:pointer;">
                                    <h6 class="fw-bold mb-1"><i class="bi bi-file-earmark-text"></i> Production Report
                                    </h6>
                                    <small class="text-muted">Comprehensive crop production analysis</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="report-type-card border rounded p-3" data-type="market"
                                    style="cursor:pointer;">
                                    <h6 class="fw-bold mb-1"><i class="bi bi-bar-chart"></i> Market Analysis</h6>
                                    <small class="text-muted">Price trends and market insights</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="report-type-card border rounded p-3" data-type="farmer"
                                    style="cursor:pointer;">
                                    <h6 class="fw-bold mb-1"><i class="bi bi-people"></i> Farmer Summary</h6>
                                    <small class="text-muted">Individual farmer performance metrics</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="report-type-card border rounded p-3" data-type="regional"
                                    style="cursor:pointer;">
                                    <h6 class="fw-bold mb-1"><i class="bi bi-map"></i> Regional Overview</h6>
                                    <small class="text-muted">Municipality-wise agricultural data</small>
                                </div>
                            </div>
                        </div>
                        <!-- End Report Type Options -->

                        <!-- Filters -->
                        <form id="reportForm">
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Date Range</label>
                                    <select class="form-select" name="date_range">
                                        <option value="last_month">Last Month</option>
                                        <option value="last_3_months">Last 3 Months</option>
                                        <option value="last_year">Last Year</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Format</label>
                                    <select class="form-select" name="format">
                                        <option value="pdf">PDF</option>
                                        <option value="excel">Excel</option>
                                        <option value="word">Word</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Municipalities</label>
                                    <select class="form-select" name="municipality">
                                        <option value="all">All Municipalities</option>
                                        <option value="san_jose">San Jose</option>
                                        <option value="hamtic">Hamtic</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Crops</label>
                                    <select class="form-select" name="crop">
                                        <option value="all">All Crops</option>
                                        <option value="rice">Rice</option>
                                        <option value="corn">Corn</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Farmers</label>
                                    <select class="form-select" name="farmer">
                                        <option value="all">All Farmers</option>
                                        <option value="farmer_a">Farmer A</option>
                                        <option value="farmer_b">Farmer B</option>
                                    </select>
                                </div>
                            </div>

                            <input type="hidden" name="report_type" id="report_type" value="production">

                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-outline-secondary" id="previewBtn">Preview</button>
                                <button type="submit" class="btn btn-success" id="generateBtn">Generate Report</button>
                            </div>
                        </form>
                        <!-- End Filters -->
                    </div>
                </div>
                <!-- End Generate New Report Card -->

                <!-- Report Preview Card -->
                <div class="card mt-3">
                    <div class="card-body">
                        <h5 class="card-title">Report Preview</h5>
                        <div id="reportPreview" class="border rounded p-4 text-center text-muted"
                            style="min-height:140px;">
                            <i class="bi bi-file-earmark-text display-6 d-block mb-2"></i>
                            Select report parameters and click "Preview" to see report content
                        </div>
                    </div>
                </div>
                <!-- End Report Preview Card -->
            </div>
            <!-- End Left Column -->

            <!-- Right Column: Recent Reports & Stats -->
            <div class="col-lg-4">
                <!-- Recent Reports -->
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Recent Reports</h5>

                        <div class="recent-report border rounded p-3 mb-2">
                            <div class="d-flex align-items-start">
                                <div>
                                    <h6 class="mb-1">Monthly Production Report - February 2024</h6>
                                    <small class="text-muted d-block">Type: Production · Date: 2024-02-28 · Size: 2.4
                                        MB</small>
                                </div>
                                <span class="badge bg-success ms-auto">Ready</span>
                            </div>
                            <div class="mt-2">
                                <button class="btn btn-primary btn-sm">Download</button>
                                <button class="btn btn-outline-secondary btn-sm">Print</button>
                            </div>
                        </div>

                        <div class="recent-report border rounded p-3 mb-2">
                            <div class="d-flex align-items-start">
                                <div>
                                    <h6 class="mb-1">Market Price Analysis - Q1 2024</h6>
                                    <small class="text-muted d-block">Type: Market · Date: 2024-02-25 · Size: 1.8
                                        MB</small>
                                </div>
                                <span class="badge bg-success ms-auto">Ready</span>
                            </div>
                            <div class="mt-2">
                                <button class="btn btn-primary btn-sm">Download</button>
                                <button class="btn btn-outline-secondary btn-sm">Print</button>
                            </div>
                        </div>

                        <div class="recent-report border rounded p-3 mb-2">
                            <div class="d-flex align-items-start">
                                <div>
                                    <h6 class="mb-1">Farmer Performance Summary - January</h6>
                                    <small class="text-muted d-block">Type: Farmer · Date: 2024-02-20 · Size: 3.1
                                        MB</small>
                                </div>
                                <span class="badge bg-success ms-auto">Ready</span>
                            </div>
                            <div class="mt-2">
                                <button class="btn btn-primary btn-sm">Download</button>
                                <button class="btn btn-outline-secondary btn-sm">Print</button>
                            </div>
                        </div>

                        <div class="recent-report border rounded p-3">
                            <div class="d-flex align-items-start">
                                <div>
                                    <h6 class="mb-1">Regional Agricultural Overview - 2023</h6>
                                    <small class="text-muted d-block">Type: Regional · Date: 2024-02-15 · Size: 4.2
                                        MB</small>
                                </div>
                                <span class="badge bg-success ms-auto">Ready</span>
                            </div>
                            <div class="mt-2">
                                <button class="btn btn-primary btn-sm">Download</button>
                                <button class="btn btn-outline-secondary btn-sm">Print</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Recent Reports -->

                <!-- Report Statistics -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Report Statistics</h5>
                        <p class="mb-1">Reports Generated This Month <span class="fw-bold float-end">24</span></p>
                        <p class="mb-1">Most Popular Report <span class="fw-bold float-end">Production</span></p>
                        <p class="mb-1">Total Downloads <span class="fw-bold float-end">156</span></p>
                        <p class="mb-0">Average Generation Time <span class="fw-bold float-end">2.3 min</span></p>
                    </div>
                </div>
                <!-- End Report Statistics -->
            </div>
            <!-- End Right Column -->
        </div>
        <!-- End Row -->
    </section>
    <!-- End Section -->
</main>
<!-- End #main -->

<?php 
  include '../admin/includes/footer.php';
?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Report type selection
    document.querySelectorAll('.report-type-card').forEach(function(card) {
        card.addEventListener('click', function() {
            document.querySelectorAll('.report-type-card').forEach(c => c.classList.remove(
                'active'));
            this.classList.add('active');
            document.getElementById('report_type').value = this.getAttribute('data-type');
        });
    });

    // Preview button (sample behavior: shows a simple message in preview area)
    document.getElementById('previewBtn').addEventListener('click', function() {
        let rt = document.getElementById('report_type').value;
        let dateRange = document.querySelector('[name="date_range"]').value;
        document.getElementById('reportPreview').innerHTML =
            `<div class="text-start"><strong>Preview:</strong> ${rt.charAt(0).toUpperCase()+rt.slice(1)} report for <em>${dateRange.replace('_',' ')}</em>.</div>`;
    });

    // Submit (generate) handler - example: prevent default and show a notification
    document.getElementById('reportForm').addEventListener('submit', function(e) {
        e.preventDefault();
        // Replace this with actual AJAX or form submission to server-side report generator
        alert('Generate report request submitted. (Wire this to your server-side generator.)');
    });
});
</script>