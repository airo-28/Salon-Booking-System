<?php
include '../db_conn.php';

// Verify the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Verify connection is active
if (!$conn || !$conn->ping()) {
    die("Database connection error");
}

$employee_id = $_SESSION['user_id'];
$today = date('Y-m-d');

// Initialize variables
$appointments = 0;
$pending_approvals = 0;
$inventory = 0;

// Fetch today's appointments
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM bookings WHERE employee_id = ? AND DATE(appointment_date) = ?");
$stmt->bind_param("is", $employee_id, $today);
$stmt->execute();
$result = $stmt->get_result();
if ($result) {
    $appointments = $result->fetch_assoc()['count'];
}
$stmt->close();

// Fetch pending approvals
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM bookings WHERE employee_id = ? AND status = 'Pending'");
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result) {
    $pending_approvals = $result->fetch_assoc()['count'];
}
$stmt->close();

// Fetch low inventory count
$result = $conn->query("SELECT COUNT(*) as count FROM products WHERE stock <= reorder_level");
if ($result) {
    $inventory = $result->fetch_assoc()['count'];
}
?>

<h1 class="mb-4">Employee Dashboard</h1>
<div class="row g-4">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <h5 class="text-muted">Today's Appointments</h5>
            <div class="d-flex align-items-center">
                <i class="fas fa-calendar-alt fa-2x text-primary me-3"></i>
                <h2 class="mb-0"><?= htmlspecialchars($appointments) ?></h2>
            </div>  
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <h5 class="text-muted">Pending Approvals</h5>
            <div class="d-flex align-items-center">
                <i class="fas fa-clock fa-2x text-warning me-3"></i>
                <h2 class="mb-0"><?= htmlspecialchars($pending_approvals) ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <h5 class="text-muted">Low Stock Items</h5>
            <div class="d-flex align-items-center">
                <i class="fas fa-boxes fa-2x text-danger me-3"></i>
                <h2 class="mb-0"><?= htmlspecialchars($inventory) ?></h2>
            </div>
        </div>
    </div>
</div>