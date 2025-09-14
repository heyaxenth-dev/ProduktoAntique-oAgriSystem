<?php 
  include '../admin/includes/header.php';
?>

<main id="main" class="main">
    <div class="pagetitle mb-4">
        <h1 class="fw-bold">Data Entry</h1>
        <p>Add new agricultural data and crop information</p>
    </div>
    <!-- End Page Title -->

    <section class="section">
        <!-- New Crop Data Entry -->
        <div class="card p-3">
            <div class="card-body">
                <h5 class="card-title"><span class="text-success"><i class="bi bi-plus"></i></span>New Crop Data Entry
                </h5>

                <!-- New Data Entry Form -->
                <form class="row g-3" id="farmerForm" method="POST" action="code.php">
                    <div class="col-md-6">
                        <label for="FarmersName" class="form-label">Farmer's Name</label>
                        <input type="text" class="form-control" id="FarmersName" name="farmers_name"
                            placeholder="Enter Farmer's Name">
                        <small class="text-danger error-message" style="display:none;">This field is required</small>
                    </div>

                    <div class="col-md-6">
                        <label for="Location" class="form-label">Location</label>
                        <input type="text" class="form-control" id="Location" name="location"
                            placeholder="Barangay, Municipality">
                        <small class="text-danger error-message" style="display:none;">This field is required</small>
                    </div>

                    <div class="col-md-4">
                        <label for="cropType" class="form-label">Crop Type</label>
                        <select name="crop_type" id="cropType" class="form-select">
                            <option value="" selected disabled>Select Crop Type</option>
                            <option value="rice">Rice</option>
                            <option value="corn">Corn</option>
                            <option value="vegetables">Vegetables</option>
                            <option value="fruits">Fruits</option>
                        </select>
                        <small class="text-danger error-message" style="display:none;">This field is required</small>
                    </div>

                    <div class="col-md-4">
                        <label for="cropVariety" class="form-label">Crop Variety</label>
                        <input type="text" class="form-control" id="cropVariety" name="crop_variety"
                            placeholder="Enter Crop Variety">
                        <small class="text-danger error-message" style="display:none;">This field is required</small>
                    </div>

                    <div class="col-md-4">
                        <label for="area" class="form-label">Area (Hectares)</label>
                        <input type="text" class="form-control" id="area" name="area" placeholder="0.00">
                        <small class="text-danger error-message" style="display:none;">This field is required</small>
                    </div>

                    <div class="col-md-6">
                        <label for="plantingDate" class="form-label">Planting Date</label>
                        <input type="date" class="form-control" id="plantingDate" name="planting_date">
                        <small class="text-danger error-message" style="display:none;">This field is required</small>
                    </div>

                    <div class="col-md-6">
                        <label for="harvestDate" class="form-label">Expected Harvest Date</label>
                        <input type="date" class="form-control" id="harvestDate" name="harvest_date">
                        <small class="text-danger error-message" style="display:none;">This field is required</small>
                    </div>

                    <div class="col-md-6">
                        <label for="yieldEstimate" class="form-label">Yield Estimate (tons)</label>
                        <input type="number" class="form-control" id="yieldEstimate" name="yield_estimate"
                            placeholder="0">
                        <small class="text-danger error-message" style="display:none;">This field is required</small>
                    </div>

                    <div class="col-md-6">
                        <label for="soilType" class="form-label">Soil Type</label>
                        <select name="soil_type" id="soilType" class="form-select">
                            <option value="" selected disabled>Select soil type</option>
                            <option value="good">Good</option>
                            <option value="average">Average</option>
                            <option value="poor">Poor</option>
                        </select>
                        <small class="text-danger error-message" style="display:none;">This field is required</small>
                    </div>

                    <div class="col-md-6">
                        <label for="irrigatioType" class="form-label">Irrigation Type</label>
                        <select name="irrigation_type" id="irrigatioType" class="form-select">
                            <option value="" selected disabled>Select Irrigation Type</option>
                            <option value="rainfed">Rainfed</option>
                            <option value="surface">Surface</option>
                            <option value="drip">Drip</option>
                            <option value="sprinkler">Sprinkler</option>
                        </select>
                        <small class="text-danger error-message" style="display:none;">This field is required</small>
                    </div>

                    <div class="col-md-6">
                        <label for="fertilizerUsed" class="form-label">Fertilizer Used</label>
                        <input type="text" class="form-control" id="fertilizerUsed" name="fertilizer_used"
                            placeholder="Type of Fertilizer">
                        <small class="text-danger error-message" style="display:none;">This field is required</small>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">Submit</button>
                        <button type="reset" class="btn btn-secondary">Reset</button>
                    </div>
                </form>

                <!-- End New Data Entry Form -->

                <!-- This will show the response message -->
                <div id="formMessage" style="margin-top: 10px;"></div>

            </div>
        </div><!-- End New Crop Data Entry -->
    </section>
</main>
<!-- End #main -->

<?php 
  // Include the footer from the admin dashboard
  // This will ensure that the footer is consistent with the admin theme
include '../admin/includes/footer.php';
?>