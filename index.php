<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>SalaryHub - Employee Salary Management</title>

    <!-- Bootstrap 5 + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css"/>

    <!-- SweetAlert  -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css"/>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css"/>

    <!-- Chart.js for dashboard -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <img src="assets/images/salaryhub-icon.svg" alt="SalaryHub" class="sidebar-logo-icon"/>
            <span class="sidebar-logo-text">
                <span class="brand-text-salary">Salary</span><span class="brand-text-hub">Hub</span>
            </span>
        </div>
        <ul class="sidebar-nav">
            <li class="nav-item">
                <a href="javascript:void(0)" class="nav-link active" data-page="dashboard">
                    <i class="bi bi-grid-1x2-fill"></i> <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="javascript:void(0)" class="nav-link" data-page="employees">
                    <i class="bi bi-people-fill"></i> <span class="nav-text">Employees</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="javascript:void(0)" class="nav-link" data-page="salaries">
                    <i class="bi bi-cash-stack"></i> <span class="nav-text">Salaries</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="javascript:void(0)" class="nav-link" data-page="reports">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i> <span class="nav-text">Reports</span>
                </a>
            </li>
        </ul>
        <div class="sidebar-bottom">
            <hr class="sidebar-divider"/>
            <a href="javascript:void(0)" class="nav-link text-danger" id="logoutBtn">
                <i class="bi bi-box-arrow-right"></i> <span class="nav-text">Logout</span>
            </a>
        </div>
    </div>

    <!-- MAIN CONTENT -->
     
    <div class="main-content" id="mainContent">
        <!-- Top Navbar -->
        <nav class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-secondary toggle-sidebar" id="toggleSidebar">
                    <i class="bi bi-list"></i>
                </button>
                <h5 class="mb-0 fw-semibold" id="pageTitle">Dashboard</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="badge bg-primary rounded-pill px-3 py-2">
                    <i class="bi bi-calendar3 me-1"></i> <?= date('F Y') ?>
                </span>
                <div class="avatar-circle"><span>HR</span></div>
            </div>
        </nav>

        <!-- Page Content -->
        <div class="page-content" id="pageContent">
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2 text-muted">Loading content…</p>
            </div>
        </div>

        <!-- Footer -->
        <footer class="footer">
            <span>&copy; <?= date('Y') ?> SalaryHub — Employee Salary Management System</span>
        </footer>
    </div>

    <!-- Employee Modal -->
    <div class="modal fade" id="employeeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="employeeModalTitle"><i class="bi bi-person-plus me-2"></i>Add Employee</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="employeeModalBody"></div>
            </div>
        </div>
    </div>

    <!-- Salary Modal -->
    <div class="modal fade" id="salaryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="salaryModalTitle"><i class="bi bi-cash-plus me-2"></i>Add Salary</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="salaryModalBody"></div>
            </div>
        </div>
    </div>

    <!-- jQuery, Bootstrap, Custom JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/custom.js"></script>
</body>
</html>