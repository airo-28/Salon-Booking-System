<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <nav class="nav flex-column py-3">
        <a href="dashboard.php" class="nav-link <?= ($currentPage == 'dashboard.php') ? 'active' : '' ?>">
            <i class="fas fa-home me-2"></i>Home Page
        </a>
        
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <div class="accordion" id="featuresAccordion">
                <div class="accordion-item border-0">
                    <h2 class="accordion-header">
                        <button class="nav-link collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#featuresCollapse">
                            <i class="fas fa-cogs me-2"></i>Admin Features
                        </button>
                    </h2>
                    <div id="featuresCollapse" class="accordion-collapse collapse">
                        <div class="accordion-body p-0">
                            <a href="manage_employees.php" class="nav-link <?= ($currentPage == 'manage_employees.php') ? 'active' : '' ?>">
                                <i class="fas fa-users me-2"></i>Manage Employees
                            </a>
                            <a href="manage_services.php" class="nav-link <?= ($currentPage == 'manage_services.php') ? 'active' : '' ?>">
                                <i class="fas fa-spa me-2"></i>Manage Services
                            </a>
                            <a href="manage_inventory.php" class="nav-link <?= ($currentPage == 'manage_inventory.php') ? 'active' : '' ?>">
                                <i class="fas fa-boxes me-2"></i>Manage Inventory
                            </a>
                            <a href="view_appointments.php" class="nav-link <?= ($currentPage == 'view_appointments.php') ? 'active' : '' ?>">
                                <i class="fas fa-calendar-alt me-2"></i>View Appointments
                            </a>
                            <a href="view_sales.php" class="nav-link <?= ($currentPage == 'view_sales.php') ? 'active' : '' ?>">
                                <i class="fas fa-chart-line me-2"></i>View Sales
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="accordion-body p-0">
                <a href="manage_bookings.php" class="nav-link <?= ($currentPage == 'manage_bookings.php') ? 'active' : '' ?>">
                    <i class="fas fa-calendar-check me-2"></i>Manage Bookings
                </a>
                <a href="manage_inventory.php" class="nav-link <?= ($currentPage == 'manage_inventory.php') ? 'active' : '' ?>">
                    <i class="fas fa-boxes me-2"></i>Manage Inventory
                </a>
            </div>
        <?php endif; ?>
    </nav>
</div>