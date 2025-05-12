<?php

include 'auth_check.php';


// Set variables based on logged-in employee
$pageTitle = "Employee Dashboard";
$employeeName = $_SESSION['full_name'];

// Get employee-specific stats
include '../db_conn.php';
$employee_id = $_SESSION['user_id'];

// Get count of today's appointments for this employee
$stmt = $conn->prepare("SELECT COUNT(*) FROM bookings WHERE employee_id = ? AND appointment_date = CURDATE()");
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$appointments = $stmt->get_result()->fetch_row()[0];

// Get count of pending approvals for this employee
$stmt = $conn->prepare("SELECT COUNT(*) FROM bookings WHERE employee_id = ? AND status = 'Pending'");
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$pending_approvals = $stmt->get_result()->fetch_row()[0];

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $pageTitle ?> - Gwen's Salon</title> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="css/styles.css" rel="stylesheet">
</head>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="admin-content">

    <!-- Sections (each in its own file) -->
    <div id="dashboard-overview" class="content-section active">
        <?php include 'dashboard_overview.php'; ?>
    </div>
       <div id="manage-bookings" class="content-section">
        <?php include 'manage_bookings.php'; ?>
    </div>
    <div id="manage-customers" class="content-section">
        <?php include 'manage_customers.php'; ?>
    </div>
    <div id="manage-services" class="content-section">
        <?php include 'manage_services.php'; ?>
    </div>

    <div id="manage-inventory" class="content-section">
        <?php include 'manage_inventory.php'; ?>
    </div>
    <div id="view-appointments" class="content-section">
        <?php include 'View_appointments.php'; ?>
    </div>
    <div id="view-sales" class="content-section">
        <?php include 'view_sales.php'; ?>
    </div>
        <div id="my-schedule" class="content-section">
        <?php include 'my_schedule.php'; ?>
    </div>
        <div id="appointment-history" class="content-section">
        <?php include 'appointment_history.php'; ?>

</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/dashboard.js"></script>

</body>
</html> 