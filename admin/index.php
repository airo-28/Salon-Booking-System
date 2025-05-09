<?php
$pageTitle = "Admin Dashboard";
$adminName = "Lily";
$employees = 24;
$customers = 152;
$appointments = 15;
$inventory = 348;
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
<body>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="admin-content">

    <!-- Sections (each in its own file) -->
    <div id="dashboard-overview" class="content-section active">
        <?php include 'dashboard_overview.php'; ?>
    </div>

    <div id="manage-employees" class="content-section">
        <?php include 'manage_employees.php'; ?>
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

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/dashboard.js"></script>

</body>
</html>
