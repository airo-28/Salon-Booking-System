<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../db_conn.php';

if (!isset($_SESSION['user_id'])) {
    exit();
}

$employee_id = $_SESSION['user_id'];

// Get filter values from REQUEST
$status_filter = isset($_REQUEST['status']) ? $_REQUEST['status'] : 'all';
$date_from = isset($_REQUEST['date_from']) ? $_REQUEST['date_from'] : '';
$date_to = isset($_REQUEST['date_to']) ? $_REQUEST['date_to'] : '';

// Build the query with filters
$query = "SELECT b.*, e.full_name as employee_name, 
                 s.price as service_price, s.duration as service_duration
          FROM bookings b
          LEFT JOIN employees e ON b.employee_id = e.id
          LEFT JOIN services s ON b.service_name = s.name
          WHERE b.employee_id = $employee_id";

if ($status_filter != 'all') {
    $query .= " AND b.status = '" . $conn->real_escape_string($status_filter) . "'";
}

if (!empty($date_from)) {
    $query .= " AND b.appointment_date >= '" . $conn->real_escape_string($date_from) . "'";
}

if (!empty($date_to)) {
    $query .= " AND b.appointment_date <= '" . $conn->real_escape_string($date_to) . "'";
}

$query .= " ORDER BY b.appointment_date DESC, b.appointment_time DESC";
$result = $conn->query($query);

// Get statistics with same filters
$stats_query = "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) as completed,
    SUM(CASE WHEN status = 'Cancelled' THEN 1 ELSE 0 END) as cancelled,
    SUM(CASE WHEN status = 'Approved' THEN 1 ELSE 0 END) as upcoming,
    SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending
    FROM bookings WHERE employee_id = $employee_id";

if ($status_filter != 'all') {
    $stats_query .= " AND status = '" . $conn->real_escape_string($status_filter) . "'";
}

if (!empty($date_from)) {
    $stats_query .= " AND appointment_date >= '" . $conn->real_escape_string($date_from) . "'";
}

if (!empty($date_to)) {
    $stats_query .= " AND appointment_date <= '" . $conn->real_escape_string($date_to) . "'";
}

$stats = $conn->query($stats_query)->fetch_assoc();
?>

<div class="row g-3 mb-4" id="stats-container">
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center py-3">
                <h3 class="text-primary mb-1"><?= $stats['total'] ?></h3>
                <p class="text-muted mb-0 small">Total Appointments</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center py-3">
                <h3 class="text-success mb-1"><?= $stats['completed'] ?></h3>
                <p class="text-muted mb-0 small">Completed</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center py-3">
                <h3 class="text-warning mb-1"><?= $stats['upcoming'] ?></h3>
                <p class="text-muted mb-0 small">Upcoming</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center py-3">
                <h3 class="text-danger mb-1"><?= $stats['cancelled'] ?></h3>
                <p class="text-muted mb-0 small">Cancelled</p>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="py-2">Date & Time</th>
                        <th class="py-2">Client</th>
                        <th class="py-2">Service</th>
                        <th class="py-2">Duration</th>
                        <th class="py-2">Price</th>
                        <th class="py-2">Status</th>
                        <th class="py-2">Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr class="<?= $row['status'] == 'Completed' ? 'table-success' : 
                                    ($row['status'] == 'Cancelled' ? 'table-danger' : 
                                    ($row['status'] == 'Approved' && strtotime($row['appointment_date']) >= strtotime('today') ? 'table-info' : '')) ?>">
                            <td class="py-2">
                                <?= date('M j, Y', strtotime($row['appointment_date'])) ?><br>
                                <small class="text-muted"><?= date('g:i A', strtotime($row['appointment_time'])) ?></small>
                            </td>
                            <td class="py-2">
                                <?= htmlspecialchars($row['customer_name']) ?><br>
                                <small class="text-muted"><?= htmlspecialchars($row['customer_phone']) ?></small>
                            </td>
                            <td class="py-2"><?= htmlspecialchars($row['service_name']) ?></td>
                            <td class="py-2"><?= $row['service_duration'] ?? 'N/A' ?> mins</td>
                            <td class="py-2">₱<?= number_format($row['service_price'] ?? 0, 2) ?></td>
                            <td class="py-2">
                                <span class="badge rounded-pill py-1 px-2 bg-<?= 
                                    $row['status'] == 'Completed' ? 'success' : 
                                    ($row['status'] == 'Cancelled' ? 'danger' : 
                                    ($row['status'] == 'Approved' ? 'primary' : 'warning')) ?>">
                                    <?= $row['status'] ?>
                                </span>
                            </td>
                            <td class="py-2">
                                <?php if ($row['status'] == 'Completed'): ?>
                                    <small class="text-muted"><?= date('M j, Y h:i A', strtotime($row['completed_at'])) ?></small>
                                <?php elseif ($row['status'] == 'Cancelled'): ?>
                                    <small class="text-muted">
                                        <?= !empty($row['cancellation_reason']) ? htmlspecialchars($row['cancellation_reason']) : 'No reason' ?>
                                    </small>
                                <?php elseif (strtotime($row['appointment_date']) < strtotime('today')): ?>
                                    <small class="text-muted">Expired</small>
                                <?php else: ?>
                                    <small class="text-muted">Pending</small>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-calendar-times fa-2x text-muted mb-3"></i>
                                <h5>No appointments found</h5>
                                <p class="text-muted">Try adjusting your filters</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>