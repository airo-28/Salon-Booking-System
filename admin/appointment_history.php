<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = "Appointment History";
include '../db_conn.php';

// Redirect to login if not an admin
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Get filter parameters
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : '';

// Build base query
$query = "SELECT b.*, e.full_name AS employee_name 
          FROM bookings b 
          LEFT JOIN employees e ON b.employee_id = e.id";

// Add filters
$where = [];
if ($status_filter != 'all') {
    $where[] = "b.status = '" . $conn->real_escape_string($status_filter) . "'";
}

if (!empty($date_from)) {
    $where[] = "b.appointment_date >= '" . $conn->real_escape_string($date_from) . "'";
}

if (!empty($date_to)) {
    $where[] = "b.appointment_date <= '" . $conn->real_escape_string($date_to) . "'";
}

if (!empty($where)) {
    $query .= " WHERE " . implode(" AND ", $where);
}

// Complete query
$query .= " ORDER BY b.appointment_date DESC, b.appointment_time DESC";
$result = $conn->query($query);

// Get appointment statistics
$stats_query = "SELECT
                COUNT(*) as total,
                SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status = 'Cancelled' THEN 1 ELSE 0 END) as cancelled,
                SUM(CASE WHEN status = 'Approved' THEN 1 ELSE 0 END) as upcoming,
                SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending
                FROM bookings";
$stats = $conn->query($stats_query)->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointment History - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
    <style>
        .stat-card {
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
        }
        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }
    </style>
</head>
<body>

  <?php if (isset($_SESSION['alert_message'])): ?>
    <script>
    alert("<?= $_SESSION['alert_message'] ?>");
    </script>
    <?php 
    unset($_SESSION['alert_message']); 
    endif; 
    ?>

<div class="appointment-history-content" style="margin-top: -650px;">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0"><i class="fas fa-history me-2"></i>Appointment History</h1>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-3 mb-4" id="stats-container">
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 stat-card">
                    <div class="card-body text-center py-3">
                        <h3 class="text-primary mb-1"><?= $stats['total'] ?></h3>
                        <p class="text-muted mb-0 small">Total</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 stat-card">
                    <div class="card-body text-center py-3">
                        <h3 class="text-success mb-1"><?= $stats['completed'] ?></h3>
                        <p class="text-muted mb-0 small">Completed</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 stat-card">
                    <div class="card-body text-center py-3">
                        <h3 class="text-warning mb-1"><?= $stats['upcoming'] ?></h3>
                        <p class="text-muted mb-0 small">Upcoming</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 stat-card">
                    <div class="card-body text-center py-3">
                        <h3 class="text-danger mb-1"><?= $stats['cancelled'] ?></h3>
                        <p class="text-muted mb-0 small">Cancelled</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body py-3">
                <form id="history-filter-form" class="row g-3 align-items-center">
                    <div class="col-lg-3 col-md-6">
                        <label for="status" class="form-label mb-1 small">Status</label>
                        <select class="form-select form-select-sm" id="status" name="status">
                            <option value="all" <?= $status_filter == 'all' ? 'selected' : '' ?>>All</option>
                            <option value="Completed" <?= $status_filter == 'Completed' ? 'selected' : '' ?>>Completed</option>
                            <option value="Cancelled" <?= $status_filter == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            <option value="Approved" <?= $status_filter == 'Approved' ? 'selected' : '' ?>>Upcoming</option>
                            <option value="Pending" <?= $status_filter == 'Pending' ? 'selected' : '' ?>>Pending</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label for="date_from" class="form-label mb-1 small">From Date</label>
                        <input type="date" class="form-control form-control-sm" id="date_from" name="date_from" value="<?= $date_from ?>">
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label for="date_to" class="form-label mb-1 small">To Date</label>
                        <input type="date" class="form-control form-control-sm" id="date_to" name="date_to" value="<?= $date_to ?>">
                    </div>
                    <div class="col-lg-3 col-md-6 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-sm me-2">
                            <i class="fas fa-filter me-1"></i> Filter
                        </button>
                        <button type="button" id="reset-filters" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Appointment Table -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="py-2">Date & Time</th>
                                <th class="py-2">Client</th>
                                <th class="py-2">Service</th>
                                <th class="py-2">Price</th>
                                <th class="py-2">Employee</th>
                                <th class="py-2">Status</th>
                                <th class="py-2">Details</th>
                            </tr>
                        </thead>
                        <tbody id="appointments-body">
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
                                    <td class="py-2">
                                        ₱<?= number_format((float)preg_replace('/[^\d.]/', '', $row['service_price']), 2) ?>
                                    </td>
                                    <td class="py-2"><?= $row['employee_name'] ?? 'Unassigned' ?></td>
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
                                            <small class="text-muted">Completed: <?= date('M j, Y h:i A', strtotime($row['completed_at'])) ?></small>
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
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
// Initialize date pickers
flatpickr("#date_from", {
    dateFormat: "Y-m-d",
    maxDate: document.getElementById('date_to').value || null
});

flatpickr("#date_to", {
    dateFormat: "Y-m-d",
    minDate: document.getElementById('date_from').value || null
});

// Update date constraints when one changes
document.getElementById('date_from').addEventListener('change', function() {
    document.getElementById('date_to')._flatpickr.set('minDate', this.value);
});

document.getElementById('date_to').addEventListener('change', function() {
    document.getElementById('date_from')._flatpickr.set('maxDate', this.value);
});

// AJAX form submission
document.getElementById('history-filter-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const params = new URLSearchParams(formData);
    
    // Show loading state
    const filterBtn = document.querySelector('#history-filter-form button[type="submit"]');
    const originalBtnText = filterBtn.innerHTML;
    filterBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Filtering';
    filterBtn.disabled = true;
    
    // Reload the page with new filters
    window.location.href = 'appointment_history.php?' + params.toString();
});

// Reset filters
document.getElementById('reset-filters').addEventListener('click', function() {
    window.location.href = 'appointment_history.php';
});
</script>
</body>
</html>