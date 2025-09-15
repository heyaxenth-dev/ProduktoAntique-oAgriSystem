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
                        <label for="FarmersName" class="form-label">Farmer's Name <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="FarmersName" name="farmers_name"
                            placeholder="Enter Farmer's Name" required>
                        <small class="text-danger error-message" style="display:none;">This field is required</small>
                    </div>

                    <div class="col-md-6">
                        <label for="Location" class="form-label">Location <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="Location" name="location"
                            placeholder="Barangay, Municipality" required>
                        <small class="text-danger error-message" style="display:none;">This field is required</small>
                    </div>

                    <div class="col-md-4">
                        <label for="cropType" class="form-label">Crop Type <span class="text-danger">*</span></label>
                        <select name="crop_type" id="cropType" class="form-select" required>
                            <option value="" selected disabled>Select Crop Type</option>
                            <option value="rice">Rice</option>
                            <option value="corn">Corn</option>
                            <option value="vegetables">Vegetables</option>
                            <option value="fruits">Fruits</option>
                        </select>
                        <small class="text-danger error-message" style="display:none;">This field is required</small>
                    </div>

                    <div class="col-md-4">
                        <label for="cropVariety" class="form-label">Crop Variety <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="cropVariety" name="crop_variety"
                            placeholder="Enter Crop Variety" required>
                        <small class="text-danger error-message" style="display:none;">This field is required</small>
                    </div>

                    <div class="col-md-4">
                        <label for="area" class="form-label">Area (Hectares) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="area" name="area" placeholder="0.00" step="0.01"
                            min="0.01" required>
                        <small class="text-danger error-message" style="display:none;">This field is required</small>
                    </div>

                    <div class="col-md-6">
                        <label for="plantingDate" class="form-label">Planting Date <span
                                class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="plantingDate" name="planting_date" required>
                        <small class="text-danger error-message" style="display:none;">This field is required</small>
                    </div>

                    <div class="col-md-6">
                        <label for="harvestDate" class="form-label">Expected Harvest Date <span
                                class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="harvestDate" name="harvest_date" required>
                        <small class="text-danger error-message" style="display:none;">This field is required</small>
                    </div>

                    <div class="col-md-6">
                        <label for="yieldEstimate" class="form-label">Yield Estimate (tons) <span
                                class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="yieldEstimate" name="yield_estimate"
                            placeholder="0" step="0.01" min="0" required>
                        <small class="text-danger error-message" style="display:none;">This field is required</small>
                    </div>

                    <div class="col-md-6">
                        <label for="soilType" class="form-label">Soil Type <span class="text-danger">*</span></label>
                        <select name="soil_type" id="soilType" class="form-select" required>
                            <option value="" selected disabled>Select soil type</option>
                            <option value="good">Good</option>
                            <option value="average">Average</option>
                            <option value="poor">Poor</option>
                        </select>
                        <small class="text-danger error-message" style="display:none;">This field is required</small>
                    </div>

                    <div class="col-md-6">
                        <label for="irrigatioType" class="form-label">Irrigation Type <span
                                class="text-danger">*</span></label>
                        <select name="irrigation_type" id="irrigatioType" class="form-select" required>
                            <option value="" selected disabled>Select Irrigation Type</option>
                            <option value="rainfed">Rainfed</option>
                            <option value="surface">Surface</option>
                            <option value="drip">Drip</option>
                            <option value="sprinkler">Sprinkler</option>
                        </select>
                        <small class="text-danger error-message" style="display:none;">This field is required</small>
                    </div>

                    <div class="col-md-6">
                        <label for="fertilizerUsed" class="form-label">Fertilizer Used <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="fertilizerUsed" name="fertilizer_used"
                            placeholder="Type of Fertilizer" required>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('farmerForm');
    const messageDiv = document.getElementById('formMessage');

    // Form validation
    function validateForm() {
        let isValid = true;
        const requiredFields = form.querySelectorAll('input[required], select[required], textarea[required]');

        requiredFields.forEach(field => {
            const errorMsg = field.parentNode.querySelector('.error-message');

            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                if (errorMsg) {
                    errorMsg.style.display = 'block';
                }
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
                if (errorMsg) {
                    errorMsg.style.display = 'none';
                }
            }
        });

        // Additional validation for specific fields
        const areaField = document.getElementById('area');
        const yieldField = document.getElementById('yieldEstimate');

        if (areaField && parseFloat(areaField.value) <= 0) {
            areaField.classList.add('is-invalid');
            isValid = false;
        }

        if (yieldField && parseFloat(yieldField.value) < 0) {
            yieldField.classList.add('is-invalid');
            isValid = false;
        }

        return isValid;
    }

    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        // Clear previous messages
        messageDiv.innerHTML = '';
        messageDiv.className = '';

        // Validate form
        if (!validateForm()) {
            showMessage('Please fill in all required fields correctly.', 'error');
            return;
        }

        // Show loading state
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Processing...';
        submitBtn.disabled = true;

        // Prepare form data
        const formData = new FormData(form);

        // Send AJAX request
        fetch('code.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    showMessage(data.message, 'success');
                    form.reset();
                    // Clear validation states
                    form.querySelectorAll('.is-invalid').forEach(field => {
                        field.classList.remove('is-invalid');
                    });
                    form.querySelectorAll('.error-message').forEach(msg => {
                        msg.style.display = 'none';
                    });
                } else {
                    showMessage(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('An error occurred while processing your request.', 'error');
            })
            .finally(() => {
                // Reset button state
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
    });

    // Show message function
    function showMessage(message, type) {
        messageDiv.innerHTML = `
            <div class="alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show" role="alert">
                <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;

        // Auto-hide success messages after 5 seconds
        if (type === 'success') {
            setTimeout(() => {
                const alert = messageDiv.querySelector('.alert');
                if (alert) {
                    alert.remove();
                }
            }, 5000);
        }
    }

    // Real-time validation
    form.querySelectorAll('input, select, textarea').forEach(field => {
        field.addEventListener('blur', function() {
            const errorMsg = this.parentNode.querySelector('.error-message');

            if (this.hasAttribute('required') && !this.value.trim()) {
                this.classList.add('is-invalid');
                if (errorMsg) {
                    errorMsg.style.display = 'block';
                }
            } else {
                this.classList.remove('is-invalid');
                if (errorMsg) {
                    errorMsg.style.display = 'none';
                }
            }
        });
    });
});
</script>

<?php 
  // Include the footer from the admin dashboard
  // This will ensure that the footer is consistent with the admin theme
include '../admin/includes/footer.php';
?>