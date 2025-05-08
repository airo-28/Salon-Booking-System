<?php
$pageTitle = "Admin Dashboard";
$rootPath = "./";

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
    <title><?php echo $pageTitle; ?> - Gwen's Salon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4A148C;
            --secondary: #7B1FA2;
            --accent: #E040FB;
            --gold: #FFD700;
        }

        body {
            font-family: 'Lato', sans-serif;
            background: #fafafa;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .sidebar {
            background: white;
            width: 280px;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            box-shadow: 2px 0 15px rgba(0, 0, 0, 0.1);
            padding-top: 80px; /* Space for header height */
            z-index: 1000;
        }

        .main-content {
            margin-left: 280px;
            padding: 30px;
            padding-top: 110px; /* Space for header height */
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            transition: transform 0.3s ease;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .nav-link {
            color: var(--primary);
            padding: 12px 25px;
            border-radius: 8px;
            margin: 4px 15px;
        }

        .nav-link:hover {
            background: rgba(74, 20, 140, 0.1);
        }

        .nav-link.active {
            background: var(--primary);
            color: white!important;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
                padding-top: 0;
            }
            .main-content {
                margin-left: 0;
                padding-top: 130px;
            }
        }
    </style>
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <div class="sidebar">
        <nav class="nav flex-column py-3">
            <a href="admin.php" class="nav-link active">
                <i class="fas fa-home me-2"></i>Home Page
            </a>
            <div class="accordion" id="featuresAccordion">
                <div class="accordion-item border-0">
                    <h2 class="accordion-header">
                        <button class="nav-link collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#featuresCollapse">
                            <i class="fas fa-cogs me-2"></i>Features
                        </button>
                    </h2>
                    <div id="featuresCollapse" class="accordion-collapse collapse">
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

    <div class="main-content">
        <h1 class="mb-4">Dashboard Overview</h1>
        
        <div class="row g-4">
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <h5 class="text-muted">Employees</h5>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-users fa-2x text-primary me-3"></i>
                        <h2 class="mb-0"><?php echo $employees; ?></h2>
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
