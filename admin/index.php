<?php
$pageTitle = "Admin Dashboard";
$adminName = "Gwendolyn Peralta"; // Predefined admin name

// Placeholder data
$employees = 24;
$customers = 152;
$appointments = 15;
$inventory = 348;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> - Gwen's Salon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="css/styles.css" rel="stylesheet">
<body>
<?php include 'includes/header.php'; ?>

    <div class="admin-wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <nav class="nav flex-column py-3">
                <a href="admin.php" class="nav-link active">
                    <i class="fas fa-home me-2"></i>Home Page
                </a>
                <div class="accordion" id="featuresAccordion">
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="nav-link" type="button" data-bs-toggle="collapse" data-bs-target="#featuresCollapse">
                                <i class="fas fa-cogs me-2"></i>Features
                            </button>
                        </h2>
                        <div id="featuresCollapse" class="accordion-collapse collapse show">
                            <div class="accordion-body p-0">
                                <a href="manage_employees.php" class="nav-link">
                                    <i class="fas fa-users me-2"></i>Manage Employees
                                </a>
                                <a href="manage_customers.php" class="nav-link">
                                    <i class="fas fa-user-friends me-2"></i>Manage Customers
                                </a>
                                <a href="manage_services.php" class="nav-link">
                                    <i class="fas fa-spa me-2"></i>Manage Services
                                </a>
                                <a href="manage_inventory.php" class="nav-link">
                                    <i class="fas fa-boxes me-2"></i>Manage Inventory
                                </a>
                                <a href="view_appointments.php" class="nav-link">
                                    <i class="fas fa-calendar-alt me-2"></i>View Appointments
                                </a>
                                <a href="view_sales.php" class="nav-link">
                                    <i class="fas fa-chart-line me-2"></i>View Sales
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="admin-content">
            <div class="container-fluid">
                <h1 class="mb-4">Dashboard Overview</h1>
                
                <div class="row g-4">
                    <!-- Dashboard Stats Cards -->
                    <div class="col-md-6 col-xl-3">
                        <div class="stat-card">
                            <h5 class="text-muted">Employees</h5>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-users fa-2x text-primary me-3"></i>
                                <h2 class="mb-0"><?= $employees ?></h2>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <h5 class="text-muted">Customers</h5>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-user-friends fa-2x text-secondary me-3"></i>
                        <h2 class="mb-0"><?php echo $customers; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <h5 class="text-muted">Appointments</h5>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-calendar-alt fa-2x text-accent me-3"></i>
                        <h2 class="mb-0"><?php echo $appointments; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <h5 class="text-muted">Inventory Items</h5>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-boxes fa-2x text-gold me-3"></i>
                        <h2 class="mb-0"><?php echo $inventory; ?></h2>
                    </div>
                </div>
            </div>
        </div>
                    
                </div>

                <!-- Recent Activity Section -->
                <div class="row mt-5">
                    <div class="col-12">
                        <div class="stat-card">
                            <h4 class="mb-4">Recent Activity</h4>
                            <div class="list-group">
                        <div class="list-group-item border-0">
                            <i class="fas fa-user-plus text-success me-2"></i>
                            New customer registered - John Doe
                        </div>
                        <div class="list-group-item border-0">
                            <i class="fas fa-calendar-check text-primary me-2"></i>
                            New appointment booked for 2023-08-15
                        </div>
                        <div class="list-group-item border-0">
                            <i class="fas fa-box text-warning me-2"></i>
                            Inventory item "Shampoo" low stock
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>