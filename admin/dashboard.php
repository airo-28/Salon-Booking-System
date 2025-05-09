<?php
session_start();
include '../db_conn.php';

// Verify authentication
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

// Fetch counts based on role
if ($_SESSION['role'] === 'admin') {
    // Admin counts
    $res = mysqli_query($conn, "SELECT COUNT(*) as total FROM employees");
    $employees = mysqli_fetch_assoc($res)['total'];
    
    $res = mysqli_query($conn, "SELECT COUNT(DISTINCT customer_email) as total FROM bookings");
    $customers = mysqli_fetch_assoc($res)['total'];
    
    $res = mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings");
    $appointments = mysqli_fetch_assoc($res)['total'];
    
    $res = mysqli_query($conn, "SELECT COUNT(*) as total FROM products");
    $inventory = mysqli_fetch_assoc($res)['total'];
} else {
    // Employee counts
    $employee_id = $_SESSION['user_id'];
    $res = mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE employee_id = $employee_id");
    $appointments = mysqli_fetch_assoc($res)['total'];
    
    $res = mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE stock < reorder_level");
    $inventory = mysqli_fetch_assoc($res)['total'];
    
    // Not applicable for employees
    $employees = 0;
    $customers = 0;
}

$pageTitle = ($_SESSION['role'] === 'admin') ? "Admin Dashboard" : "Employee Dashboard";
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
            padding-top: 80px;
            z-index: 1000;
        }

        .main-content {
            margin-left: 280px;
            padding: 30px;
            padding-top: 110px;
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

        .text-accent {
            color: var(--accent) !important;
        }

        .text-gold {
            color: var(--gold) !important;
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
    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <h1 class="mb-4"><?php echo $pageTitle; ?> Overview</h1>
        
        <div class="row g-4">
            <?php if ($_SESSION['role'] === 'admin'): ?>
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
            <?php endif; ?>
            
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
                    <h5 class="text-muted"><?= ($_SESSION['role'] === 'admin') ? 'Inventory Items' : 'Low Stock Items'; ?></h5>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-boxes fa-2x text-gold me-3"></i>
                        <h2 class="mb-0"><?php echo $inventory; ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-12">
                <div class="stat-card">
                    <h4 class="mb-4">Recent Activity</h4>
                    <div class="list-group">
                        <?php
                        // Get recent activity based on role
                        $query = ($_SESSION['role'] === 'admin') 
                            ? "SELECT * FROM bookings ORDER BY created_at DESC LIMIT 3" 
                            : "SELECT * FROM bookings WHERE employee_id = {$_SESSION['user_id']} ORDER BY created_at DESC LIMIT 3";
                        
                        $recent = mysqli_query($conn, $query);
                        while ($activity = mysqli_fetch_assoc($recent)): ?>
                            <div class="list-group-item border-0">
                                <i class="fas fa-calendar-check text-primary me-2"></i>
                                New appointment: <?= htmlspecialchars($activity['customer_name']); ?> - 
                                <?= htmlspecialchars($activity['service_name']); ?> on 
                                <?= date('M d, Y', strtotime($activity['appointment_date'])); ?>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>