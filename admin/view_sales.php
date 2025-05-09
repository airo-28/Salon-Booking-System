<?php
session_start();
include '../db_conn.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Calculate totals
$revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(revenue) as total FROM service_reports"))['total'];
$completed = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE status = 'Completed'"))['total'];
$pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE status = 'Pending'"))['total'];

// Fetch sales reports
$sales = mysqli_query($conn, "SELECT sr.*, b.service_name, b.customer_name, b.employee_id 
                            FROM service_reports sr
                            JOIN bookings b ON sr.booking_id = b.id
                            ORDER BY report_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Sales - Gwen's Salon</title>
    <?php include 'includes/header.php'; ?>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <h1>Sales Reports</h1>
        
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <h5 class="text-muted">Total Revenue</h5>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-money-bill-wave fa-2x text-success me-3"></i>
                        <h2 class="mb-0">₱<?= number_format($revenue, 2); ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <h5 class="text-muted">Completed Services</h5>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle fa-2x text-primary me-3"></i>
                        <h2 class="mb-0"><?= $completed; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <h5 class="text-muted">Pending Services</h5>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-clock fa-2x text-warning me-3"></i>
                        <h2 class="mb-0"><?= $pending; ?></h2>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Report Date</th>
                                <th>Booking ID</th>
                                <th>Service</th>
                                <th>Customer</th>
                                <th>Status</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($sale = mysqli_fetch_assoc($sales)): ?>
                            <tr>
                                <td><?= date('M d, Y', strtotime($sale['report_date'])); ?></td>
                                <td><?= $sale['booking_id']; ?></td>
                                <td><?= htmlspecialchars($sale['service_name']); ?></td>
                                <td><?= htmlspecialchars($sale['customer_name']); ?></td>
                                <td><span class="badge bg-<?= 
                                    $sale['service_status'] === 'Completed' ? 'success' : 
                                    ($sale['service_status'] === 'Pending' ? 'warning' : 'secondary'); ?>">
                                    <?= $sale['service_status']; ?>
                                </span></td>
                                <td>₱<?= number_format($sale['revenue'], 2); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>