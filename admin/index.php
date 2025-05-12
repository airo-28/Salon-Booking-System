<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'auth_check.php';

$pageTitle = "Admin Dashboard";
$adminName = $_SESSION['full_name'];

include '../db_conn.php';
$admin_id = $_SESSION['user_id'];

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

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
     <div id="view-sales" class="content-section active">
        <?php include 'view_sales.php'; ?>
    </div>
    <div id="manage-employees" class="content-section">
        <?php include 'manage_employees.php'; ?>
    </div>
    <div id="appointment-history" class="content-section">
        <?php include 'appointment_history.php'; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/dashboard.js"></script>

</body>
</html>