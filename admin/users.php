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
                                <h6>247</h6>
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
                                <h6>189</h6>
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
                                <h6>23</h6>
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
                                <h6>35</h6>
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
            <div>
                <select class="form-select" id="roleFilter">
                    <option value="">All Roles</option>
                    <option value="Farmer">Farmer</option>
                    <option value="Cooperative Leader">Cooperative Leader</option>
                    <option value="Agricultural Officer">Agricultural Officer</option>
                    <option value="Data Analyst">Data Analyst</option>
                </select>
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
                    <tbody>
                        <tr>
                            <td>Juan Dela Cruz<br><small class="text-muted">juan.delacruz@email.com</small></td>
                            <td><span class="badge bg-success">Farmer</span></td>
                            <td>Barangay San Jose, Hamtic</td>
                            <td><span class="badge bg-success">Active</span></td>
                            <td>2024-02-28 09:30 AM</td>
                            <td>
                                <a href="#" class="text-primary me-2"><i class="bi bi-pencil-square"></i></a>
                                <a href="#" class="text-danger"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <tr>
                            <td>Maria Santos<br><small class="text-muted">maria.santos@email.com</small></td>
                            <td><span class="badge bg-primary">Cooperative Leader</span></td>
                            <td>Barangay Poblacion, San Jose</td>
                            <td><span class="badge bg-success">Active</span></td>
                            <td>2024-02-27 02:15 PM</td>
                            <td>
                                <a href="#" class="text-primary me-2"><i class="bi bi-pencil-square"></i></a>
                                <a href="#" class="text-danger"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <tr>
                            <td>Pedro Reyes<br><small class="text-muted">pedro.reyes@email.com</small></td>
                            <td><span class="badge bg-purple">Agricultural Officer</span></td>
                            <td>Municipal Agriculture Office</td>
                            <td><span class="badge bg-success">Active</span></td>
                            <td>2024-02-28 08:45 AM</td>
                            <td>
                                <a href="#" class="text-primary me-2"><i class="bi bi-pencil-square"></i></a>
                                <a href="#" class="text-danger"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <tr>
                            <td>Ana Garcia<br><small class="text-muted">ana.garcia@email.com</small></td>
                            <td><span class="badge bg-warning text-dark">Data Analyst</span></td>
                            <td>Provincial Agriculture Office</td>
                            <td><span class="badge bg-success">Active</span></td>
                            <td>2024-02-28 10:20 AM</td>
                            <td>
                                <a href="#" class="text-primary me-2"><i class="bi bi-pencil-square"></i></a>
                                <a href="#" class="text-danger"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <tr>
                            <td>Roberto Cruz<br><small class="text-muted">roberto.cruz@email.com</small></td>
                            <td><span class="badge bg-success">Farmer</span></td>
                            <td>Barangay Malandog, Hamtic</td>
                            <td><span class="badge bg-danger">Inactive</span></td>
                            <td>2024-01-15 04:30 PM</td>
                            <td>
                                <a href="#" class="text-primary me-2"><i class="bi bi-pencil-square"></i></a>
                                <a href="#" class="text-danger"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    </tbody>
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
                        <ul class="list-unstyled mb-0">
                            <li><i class="bi bi-check-circle text-success me-2"></i>Juan Dela Cruz logged in <small
                                    class="text-muted">2 hours ago</small></li>
                            <li><i class="bi bi-plus-circle text-primary me-2"></i>New farmer registered: Ana Lopez
                                <small class="text-muted">4 hours ago</small>
                            </li>
                            <li><i class="bi bi-pencil text-purple me-2"></i>Pedro Reyes updated profile <small
                                    class="text-muted">6 hours ago</small></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- User Distribution -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">User Distribution</h5>
                        <p>Farmers <span class="float-end">76%</span></p>
                        <div class="progress mb-2">
                            <div class="progress-bar bg-success" style="width: 76%"></div>
                        </div>
                        <p>Agricultural Officers <span class="float-end">14%</span></p>
                        <div class="progress mb-2">
                            <div class="progress-bar bg-purple" style="width: 14%"></div>
                        </div>
                        <p>Cooperative Leaders <span class="float-end">10%</span></p>
                        <div class="progress">
                            <div class="progress-bar bg-primary" style="width: 10%"></div>
                        </div>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    var table = $('#usersTable').DataTable({
        pageLength: 5,
        lengthChange: false,
        ordering: true
    });

    // Custom search
    $('#customSearch').on('keyup', function() {
        table.search(this.value).draw();
    });

    // Role filter
    $('#roleFilter').on('change', function() {
        table.column(1).search(this.value).draw();
    });
});
</script>