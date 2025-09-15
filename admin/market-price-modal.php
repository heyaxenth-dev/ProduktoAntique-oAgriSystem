<!-- Market Price Modal -->
<div class="modal fade" id="marketPriceModal" tabindex="-1" aria-labelledby="marketPriceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="marketPriceModalLabel">
                    <i class="bi bi-graph-up text-success"></i> Update Market Prices
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="marketPriceForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="commodity" class="form-label">Commodity <span
                                    class="text-danger">*</span></label>
                            <select class="form-select" id="commodity" name="commodity" required>
                                <option value="" selected disabled>Select Commodity</option>
                                <option value="Rice">Rice</option>
                                <option value="Corn">Corn</option>
                                <option value="Coconut">Coconut</option>
                                <option value="Sugarcane">Sugarcane</option>
                                <option value="Banana">Banana</option>
                                <option value="Vegetables">Vegetables</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="unit" class="form-label">Unit <span class="text-danger">*</span></label>
                            <select class="form-select" id="unit" name="unit" required>
                                <option value="" selected disabled>Select Unit</option>
                                <option value="per kg">per kg</option>
                                <option value="per piece">per piece</option>
                                <option value="per ton">per ton</option>
                                <option value="per sack">per sack</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="current_price" class="form-label">Current Price (₱) <span
                                    class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="current_price" name="current_price"
                                step="0.01" min="0" placeholder="0.00" required>
                        </div>
                        <div class="col-md-6">
                            <label for="previous_price" class="form-label">Previous Price (₱) <span
                                    class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="previous_price" name="previous_price"
                                step="0.01" min="0" placeholder="0.00" required>
                        </div>
                        <div class="col-12">
                            <label for="market_location" class="form-label">Market Location <span
                                    class="text-danger">*</span></label>
                            <select class="form-select" id="market_location" name="market_location" required>
                                <option value="" selected disabled>Select Market Location</option>
                                <option value="San Jose Public Market">San Jose Public Market</option>
                                <option value="Hamtic Central Market">Hamtic Central Market</option>
                                <option value="Sibalom Market">Sibalom Market</option>
                                <option value="Regional Trading Post">Regional Trading Post</option>
                                <option value="Culasi Market">Culasi Market</option>
                                <option value="Tobias Fornier Market">Tobias Fornier Market</option>
                                <option value="Anini-y Market">Anini-y Market</option>
                                <option value="Belison Market">Belison Market</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-3">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i>
                            <strong>Note:</strong> The system will automatically calculate the percentage change based
                            on current and previous prices.
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="saveMarketPrice">
                    <i class="bi bi-check-circle"></i> Save Price Update
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const marketPriceModal = new bootstrap.Modal(document.getElementById('marketPriceModal'));
    const marketPriceForm = document.getElementById('marketPriceForm');
    const saveBtn = document.getElementById('saveMarketPrice');

    // Auto-calculate percentage change
    function calculatePercentageChange() {
        const currentPrice = parseFloat(document.getElementById('current_price').value);
        const previousPrice = parseFloat(document.getElementById('previous_price').value);

        if (currentPrice && previousPrice && previousPrice > 0) {
            const change = ((currentPrice - previousPrice) / previousPrice) * 100;
            const changeText = change >= 0 ? `+${change.toFixed(1)}%` : `${change.toFixed(1)}%`;
            console.log('Price change:', changeText);
        }
    }

    document.getElementById('current_price').addEventListener('input', calculatePercentageChange);
    document.getElementById('previous_price').addEventListener('input', calculatePercentageChange);

    // Form submission
    saveBtn.addEventListener('click', function() {
        const formData = new FormData(marketPriceForm);

        // Validate form
        if (!marketPriceForm.checkValidity()) {
            marketPriceForm.reportValidity();
            return;
        }

        // Show loading state
        saveBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Saving...';
        saveBtn.disabled = true;

        // Send AJAX request
        fetch('market-price-action.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Show success message
                    showAlert('Market price updated successfully!', 'success');
                    marketPriceModal.hide();
                    marketPriceForm.reset();

                    // Refresh dashboard data
                    loadDashboardData();
                } else {
                    showAlert(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('An error occurred while saving the market price.', 'error');
            })
            .finally(() => {
                // Reset button state
                saveBtn.innerHTML = '<i class="bi bi-check-circle"></i> Save Price Update';
                saveBtn.disabled = false;
            });
    });

    // Show alert function
    function showAlert(message, type) {
        const alertDiv = document.createElement('div');
        alertDiv.className =
            `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        // Insert at the top of the modal body
        const modalBody = document.querySelector('#marketPriceModal .modal-body');
        modalBody.insertBefore(alertDiv, modalBody.firstChild);

        // Auto-hide after 5 seconds
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }
});

// Function to open modal (can be called from other parts of the page)
function openMarketPriceModal() {
    const modal = new bootstrap.Modal(document.getElementById('marketPriceModal'));
    modal.show();
}
</script>