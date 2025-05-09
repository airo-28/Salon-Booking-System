<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="sidebar-brand p-4">
        <h3 class="text-primary">
            <i class="fas fa-cut fa-fw"></i>
            Gwen's Salon
        </h3>
    </div>
    
    <nav class="nav flex-column p-3">
        <a href="index.php" 
           class="nav-link <?= ($currentPage == 'index.php') ? 'active' : '' ?>">
            <i class="fas fa-home me-2"></i>
            Dashboard
        </a>

        <div class="accordion accordion-flush" id="adminMenu">
            <!-- Features Accordion -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="nav-link collapsed" 
                            type="button" 
                            data-bs-toggle="collapse" 
                            data-bs-target="#featuresMenu">
                        <i class="fas fa-cogs me-2"></i>
                        Management
                    </button>
                </h2>
                <div id="featuresMenu" 
                     class="accordion-collapse collapse" 
                     data-bs-parent="#adminMenu">
                    <div class="accordion-body p-0">
                        <a href="manage_customers.php" 
                           class="nav-link <?= ($currentPage == 'manage_customers.php') ? 'active' : '' ?>">
                            <i class="fas fa-users me-2"></i>
                            Customers
                        </a>
                        <a href="manage_employees.php" 
                           class="nav-link <?= ($currentPage == 'manage_employees.php') ? 'active' : '' ?>">
                            <i class="fas fa-user-tie me-2"></i>
                            Employees
                        </a>
                        <a href="manage_services.php" 
                           class="nav-link <?= ($currentPage == 'manage_services.php') ? 'active' : '' ?>">
                            <i class="fas fa-spa me-2"></i>
                            Services
                        </a>
                        <a href="manage_inventory.php" 
                           class="nav-link <?= ($currentPage == 'manage_inventory.php') ? 'active' : '' ?>">
                            <i class="fas fa-box-open me-2"></i>
                            Inventory
                        </a>
                    </div>
                </div>
            </div>

            <!-- Appointments Section -->
            <a href="view_appointments.php" 
               class="nav-link <?= ($currentPage == 'view_appointments.php') ? 'active' : '' ?>">
                <i class="fas fa-calendar-alt me-2"></i>
                Appointments
            </a>

            <!-- Reports Section -->
            <a href="view_sales.php" 
               class="nav-link <?= ($currentPage == 'view_sales.php') ? 'active' : '' ?>">
                <i class="fas fa-chart-line me-2"></i>
                Sales Reports
            </a>
        </div>

        <!-- System Section -->
        <div class="mt-4 pt-3 border-top">
            <a href="system_settings.php" 
               class="nav-link <?= ($currentPage == 'system_settings.php') ? 'active' : '' ?>">
                <i class="fas fa-cog me-2"></i>
                Settings
            </a>
            <a href="help.php" 
               class="nav-link <?= ($currentPage == 'help.php') ? 'active' : '' ?>">
                <i class="fas fa-question-circle me-2"></i>
                Help Center
            </a>
        </div>
    </nav>
</div>