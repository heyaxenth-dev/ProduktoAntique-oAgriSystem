// Map file names or paths to titles
const pageTitles = {
	'user-management.php': 'User Management',
	'reports.php': 'Reports',
	'market-prices.php': 'Market Prices',
	'data-entry.php': 'Data Entry',
	'analytics.php': 'Analytics',
	'dashboard.php': 'Welcome! - Produkto Antiqueño Agricultural System',
};

// Get the current page file name
const currentPage = window.location.pathname.split('/').pop();

// Set the title if found, otherwise default
document.title =
	pageTitles[currentPage] || 'Produkto Antiqueño Agricultural System';

// Highlight the current page in the navigation
// This script will highlight the current page in the navigation bar
document.addEventListener('DOMContentLoaded', function () {
	// Get current page file name
	const currentPage = window.location.pathname.split('/').pop();

	// Loop through nav links
	document.querySelectorAll('.main-nav .nav-link').forEach((link) => {
		// Get href file name
		const linkPage = link.getAttribute('href').split('/').pop();

		// Match current page
		if (linkPage === currentPage) {
			// Remove active from all
			document
				.querySelectorAll('.main-nav .nav-link')
				.forEach((l) => l.classList.remove('active'));
			// Add to current
			link.classList.add('active');
		}
	});
});

document.addEventListener('DOMContentLoaded', function () {
	const form = document.getElementById('farmerForm');
	const requiredFields = [
		'FarmersName',
		'Location',
		'cropType',
		'cropVariety',
		'area',
		'plantingDate',
		'harvestDate',
		'yieldEstimate',
		'soilType',
		'irrigatioType',
		'fertilizerUsed',
	];

	// Live validation: remove error message when typing/selecting
	requiredFields.forEach((id) => {
		const field = document.getElementById(id);
		const errorMessage = field.parentElement.querySelector('.error-message');

		field.addEventListener('input', () => {
			if (field.value.trim()) {
				field.style.border = '1px solid #ccc';
				errorMessage.style.display = 'none';
			}
		});

		field.addEventListener('change', () => {
			if (field.value.trim()) {
				field.style.border = '1px solid #ccc';
				errorMessage.style.display = 'none';
			}
		});
	});

	// Submit with validation + AJAX
	form.addEventListener('submit', function (e) {
		e.preventDefault();
		let isValid = true;

		requiredFields.forEach((id) => {
			const field = document.getElementById(id);
			const errorMessage = field.parentElement.querySelector('.error-message');

			if (!field.value.trim()) {
				field.style.border = '2px solid red';
				errorMessage.style.display = 'block';
				isValid = false;
			} else {
				field.style.border = '1px solid #ccc';
				errorMessage.style.display = 'none';
			}
		});

		if (!isValid) {
			Swal.fire({
				icon: 'warning',
				title: 'Missing Fields',
				text: 'Please fill in all required fields.',
			});
			return;
		}

		let formData = new FormData(form);

		fetch(form.action, {
			method: 'POST',
			body: formData,
		})
			.then((response) => response.text())
			.then((data) => {
				if (data.toLowerCase().includes('success')) {
					Swal.fire({
						icon: 'success',
						title: 'Success',
						text: 'Data has been saved successfully!',
					}).then(() => {
						form.reset();
					});
				} else {
					Swal.fire({
						icon: 'error',
						title: 'Error',
						text: data,
					});
				}
			})
			.catch((error) => {
				Swal.fire({
					icon: 'error',
					title: 'Error',
					text: error,
				});
			});
	});
});
