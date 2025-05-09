<?php
session_start();
include '../db_conn.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Handle status updates
if (isset($_POST['update_status'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE bookings SET status = '$status' WHERE id = $id");
    $_SESSION['message'] = "Appointment status updated";
    header("Location: view_appointments.php");
    exit();
}

// Fetch appointments based on role
if ($_SESSION['role'] === 'admin') {
    $appointments = mysqli_query($conn, "SELECT b.*, e.full_name as employee_name 
                                       FROM bookings b
                                       LEFT JOIN employees e ON b.employee_id = e.id
                                       ORDER BY appointment_date DESC, appointment_time DESC");
} else {
    $employee_id = $_SESSION['user_id'];
    $appointments = mysqli_query($conn, "SELECT * FROM bookings 
                                       WHERE employee_id = $employee_id
                                       ORDER BY appointment_date DESC, appointment_time DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Appointments - Gwen's Salon</title>
    <?php include 'includes/header.php'; ?>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <h1>View Appointments</h1>
        
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
        <?php endif; ?>
        
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Service</th>
                                <th>Date & Time</th>
                                <th>Assigned To</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($appointment = mysqli_fetch_assoc($appointments)): ?>
                            <tr>
                                <td><?= $appointment['id']; ?></td>
                                <td><?= htmlspecialchars($appointment['customer_name']); ?></td>
                                <td><?= htmlspecialchars($appointment['service_name']); ?></td>
                                <td>
                                    <?= date('M d, Y', strtotime($appointment['appointment_date'])); ?><br>
                                    <?= date('h:i A', strtotime($appointment['appointment_time'])); ?>
                                </td>
                                <td><?= isset($appointment['employee_name']) ? htmlspecialchars($appointment['employee_name']) : 'Unassigned'; ?></td>
                                <td>
                                    <form method="POST" class="d-flex">
                                        <input type="hidden" name="id" value="<?= $appointment['id']; ?>">
                                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                            <option value="Pending" <?= $appointment['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="Confirmed" <?= $appointment['status'] === 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                            <option value="Completed" <?= $appointment['status'] === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                            <option value="Cancelled" <?= $appointment['status'] === 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        </select>
                                        <noscript><button type="submit" name="update_status" class="btn btn-sm btn-primary ms-2">Update</button></noscript>
                                    </form>
                                </td>
                                <td>
                                    <a href="view_appointment.php?id=<?= $appointment['id']; ?>" class="btn btn-sm btn-info">View</a>
                                </td>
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