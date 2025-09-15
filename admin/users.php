<?php 
  include '../admin/includes/header.php';
?>

<main id="main" class="main">
    <div class="pagetitle mb-2">
        <h1>User Management</h1>
        <p>Manage farmers, cooperatives, and system users</p>
    </div>

    <section class="section dashboard">
        <div class="row">
            <!-- Top Stats Cards -->
            <div class="col-lg-3 col-md-6">
                <div class="card info-card">
                    <div class="card-body">
                        <h5 class="card-title">Total Users</h5>
                        <div class="d-flex align-items-center">
                            <div class="ps-3">
                                <h6 id="countTotalUsers">--</h6>
                            </div>
                            <i class="bi bi-people ms-auto text-primary fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card info-card">
                    <div class="card-body">
                        <h5 class="card-title">Active Farmers</h5>
                        <div class="d-flex align-items-center">
                            <div class="ps-3">
                                <h6 id="countActiveFarmers">--</h6>
                            </div>
                            <i class="bi bi-person-check ms-auto text-success fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card info-card">
                    <div class="card-body">
                        <h5 class="card-title">Cooperative Leaders</h5>
                        <div class="d-flex align-items-center">
                            <div class="ps-3">
                                <h6 id="countCoopLeaders">--</h6>
                            </div>
                            <i class="bi bi-people-fill ms-auto text-purple fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card info-card">
                    <div class="card-body">
                        <h5 class="card-title">Agricultural Officers</h5>
                        <div class="d-flex align-items-center">
                            <div class="ps-3">
                                <h6 id="countAgriOfficers">--</h6>
                            </div>
                            <i class="bi bi-person-badge ms-auto text-warning fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Top Cards -->

        <!-- User Search and Filter -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="w-50">
                <input type="text" id="customSearch" class="form-control"
                    placeholder="Search users by name, email, or location">
            </div>
            <div class="d-flex align-items-center gap-2">
                <select class="form-select" id="roleFilter">
                    <option value="">All Roles</option>
                    <option value="Farmer">Farmer</option>
                    <option value="Cooperative Leader">Cooperative Leader</option>
                    <option value="Agricultural Officer">Agricultural Officer</option>
                    <option value="Data Analyst">Data Analyst</option>
                    <option value="Admin">Admin</option>
                </select>
                <button class="btn btn-success" type="button" data-bs-toggle="modal" data-bs-target="#userCreateModal">
                    + Add New User
                </button>
            </div>
        </div>

        <!-- Users Table -->
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Users</h5>
                <table id="usersTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Role</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Last Login</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="usersTbody"></tbody>
                </table>
            </div>
        </div>
        <!-- End Users Table -->

        <div class="row">
            <!-- Recent User Activity -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Recent User Activity</h5>
                        <ul class="list-unstyled mb-0" id="recentActivity"></ul>
                    </div>
                </div>
            </div>

            <!-- User Distribution -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">User Distribution</h5>
                        <div id="userDistribution"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php 
  include '../admin/includes/footer.php';
?>

<!-- DataTables JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- Create User Modal -->
<div class="modal fade" id="userCreateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Register New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="userCreateForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-select">
                                <option value="Farmer">Farmer</option>
                                <option value="Cooperative Leader">Cooperative Leader</option>
                                <option value="Agricultural Officer">Agricultural Officer</option>
                                <option value="Data Analyst">Data Analyst</option>
                                <option value="Admin">Admin</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="Active" selected>Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div id="userCreateFeedback" class="mt-3 small"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Create User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load users data
    fetch('users-data.php')
        .then(r => r.json())
        .then(res => {
            if (res.status !== 'success') return;
            const d = res.data;
            // Counts
            document.getElementById('countTotalUsers').textContent = d.counts.total_users;
            document.getElementById('countActiveFarmers').textContent = d.counts.active_farmers;
            document.getElementById('countCoopLeaders').textContent = d.counts.coop_leaders;
            document.getElementById('countAgriOfficers').textContent = d.counts.agri_officers;

            // Table rows
            const tbody = document.getElementById('usersTbody');
            tbody.innerHTML = d.users.map(u => `
                <tr>
                    <td>${u.name}<br><small class="text-muted">${u.email}</small></td>
                    <td><span class="badge ${badgeClassForRole(u.role)}">${u.role}</span></td>
                    <td>${u.location || ''}</td>
                    <td><span class="badge ${u.status === 'Active' ? 'bg-success' : 'bg-danger'}">${u.status}</span></td>
                    <td>${u.last_login || ''}</td>
                    <td>
                        <a href="#" class="text-primary me-2"><i class="bi bi-pencil-square"></i></a>
                        <a href="#" class="text-danger"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            `).join('');

            // Init datatable
            var table = $('#usersTable').DataTable({
                pageLength: 5,
                lengthChange: false,
                ordering: true
            });

            // Search and filter
            $('#customSearch').on('keyup', function() {
                table.search(this.value).draw();
            });
            $('#roleFilter').on('change', function() {
                table.column(1).search(this.value).draw();
            });

            // Recent activity
            const ra = document.getElementById('recentActivity');
            ra.innerHTML = d.recent.map(a => `
                <li><i class="bi bi-dot text-success me-2"></i>${a.name || 'System'} - ${a.action} <small class="text-muted">${a.created_at}</small></li>
            `).join('');

            // Distribution
            const dist = document.getElementById('userDistribution');
            dist.innerHTML = d.distribution.map(item => {
                const pct = Math.round((item.c / d.counts.total_users) * 100);
                const color = colorForRole(item.role);
                return `
                    <p>${item.role} <span class="float-end">${pct}%</span></p>
                    <div class="progress mb-2">
                        <div class="progress-bar ${color}" style="width: ${pct}%"></div>
                    </div>
                `;
            }).join('');
        })
        .catch(err => console.error('Failed to load users', err));

    // Create user submit
    document.getElementById('userCreateForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const form = e.target;
        const feedback = document.getElementById('userCreateFeedback');
        feedback.textContent = 'Saving...';
        fetch('user-create.php', {
            method: 'POST',
            body: new FormData(form)
        }).then(r => r.json()).then(res => {
            if (res.status === 'success') {
                feedback.className = 'mt-3 small text-success';
                feedback.textContent = 'User created successfully';
                form.reset();
                // refresh data quickly
                setTimeout(() => {
                    window.location.reload();
                }, 700);
            } else {
                feedback.className = 'mt-3 small text-danger';
                feedback.textContent = res.message || 'Failed to create user';
            }
        }).catch(() => {
            feedback.className = 'mt-3 small text-danger';
            feedback.textContent = 'Network error';
        });
    });
});

function badgeClassForRole(role) {
    if (role === 'Farmer') return 'bg-success';
    if (role === 'Cooperative Leader') return 'bg-primary';
    if (role === 'Agricultural Officer') return 'bg-purple';
    if (role === 'Data Analyst') return 'bg-warning text-dark';
    if (role === 'Admin') return 'bg-dark';
    return 'bg-secondary';
}

function colorForRole(role) {
    if (role === 'Farmer') return 'bg-success';
    if (role === 'Cooperative Leader') return 'bg-primary';
    if (role === 'Agricultural Officer') return 'bg-purple';
    if (role === 'Data Analyst') return 'bg-warning';
    if (role === 'Admin') return 'bg-dark';
    return 'bg-secondary';
}
</script>