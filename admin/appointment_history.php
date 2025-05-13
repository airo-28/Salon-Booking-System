<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}



$pageTitle = "Appointment History";
include '../db_conn.php';



// Check authentication and admin status
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Sanitize input parameters
$status_filter = isset($_GET['status']) ? htmlspecialchars($_GET['status']) : 'all';
$date_from = isset($_GET['date_from']) ? htmlspecialchars($_GET['date_from']) : '';
$date_to = isset($_GET['date_to']) ? htmlspecialchars($_GET['date_to']) : '';

// Main query with prepared statements
$query = "SELECT b.*, e.full_name AS employee_name 
          FROM bookings b 
          LEFT JOIN employees e ON b.employee_id = e.id";

$params = [];
$types = '';
$where = [];

if ($status_filter != 'all') {
    $where[] = "b.status = ?";
    $params[] = $status_filter;
    $types .= 's';
}

if (!empty($date_from)) {
    $where[] = "b.appointment_date >= ?";
    $params[] = $date_from;
    $types .= 's';
}

if (!empty($date_to)) {
    $where[] = "b.appointment_date <= ?";
    $params[] = $date_to;
    $types .= 's';
}

if (!empty($where)) {
    $query .= " WHERE " . implode(" AND ", $where);
}

$query .= " ORDER BY b.appointment_date DESC, b.appointment_time DESC";

try {
    $stmt = $conn->prepare($query);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
} catch (Exception $e) {
    $_SESSION['alert_message'] = "Error loading appointments: " . $e->getMessage();
    header("Location: appointment_history.php");
    exit();
}

// Stats query with same filters
$stats_query = "SELECT
                COUNT(*) as total,
                SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status = 'Cancelled' THEN 1 ELSE 0 END) as cancelled,
                SUM(CASE WHEN status = 'Approved' THEN 1 ELSE 0 END) as upcoming,
                SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending
                FROM bookings";

if (!empty($where)) {
    $stats_query .= " WHERE " . implode(" AND ", $where);
}

try {
    if (!empty($where)) {
        $stats_stmt = $conn->prepare($stats_query);
        $stats_stmt->bind_param($types, ...$params);
        $stats_stmt->execute();
        $stats = $stats_stmt->get_result()->fetch_assoc();
    } else {
        $stats = $conn->query($stats_query)->fetch_assoc();
    }
} catch (Exception $e) {
    $stats = [
        'total' => 0,
        'completed' => 0,
        'cancelled' => 0,
        'upcoming' => 0,
        'pending' => 0
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
    <style>
        .stat-card {
            transition: transform 0.2s;
            border-radius: 10px;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }
        .badge-completed {
            background-color: #28a745;
        }
        .badge-cancelled {
            background-color: #dc3545;
        }
        .badge-upcoming {
            background-color: #17a2b8;
        }
        .badge-pending {
            background-color: #ffc107;
            color: #212529;
        }
        @media (max-width: 768px) {
            .appointment-history-content {
                margin-top: 0 !important;
                padding-top: 20px;
            }
            .card-body {
                padding: 1rem;
            }
            table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }
            .stat-card {
                margin-bottom: 15px;
            }
        }
        #loading-spinner {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 1000;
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

        <div class="row g-3 mb-4" id="stats-container">
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 stat-card">
                    <div class="card-body text-center py-3">
                        <h3 class="text-primary mb-1"><?= $stats['total'] ?></h3>
                        <p class="text-muted mb-0 small">Total Appointments</p>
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
                        <h3 class="text-info mb-1"><?= $stats['upcoming'] ?></h3>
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

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="appointments-table">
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
                                        <span class="badge rounded-pill py-1 px-2 <?= 
                                            $row['status'] == 'Completed' ? 'badge-completed' : 
                                            ($row['status'] == 'Cancelled' ? 'badge-cancelled' : 
                                            ($row['status'] == 'Approved' ? 'badge-upcoming' : 'badge-pending')) ?>">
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

<div id="loading-spinner" class="spinner-border text-primary" role="status">
    <span class="visually-hidden">Loading...</span>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize date pickers
    flatpickr("#date_from", {
        dateFormat: "Y-m-d",
        maxDate: document.getElementById('date_to').value || null,
        onChange: function(selectedDates, dateStr) {
            document.getElementById('date_to')._flatpickr.set('minDate', dateStr);
        }
    });

    flatpickr("#date_to", {
        dateFormat: "Y-m-d",
        minDate: document.getElementById('date_from').value || null,
        onChange: function(selectedDates, dateStr) {
            document.getElementById('date_from')._flatpickr.set('maxDate', dateStr);
        }
    });

    // Filter form submission with AJAX
   document.getElementById('history-filter-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const params = new URLSearchParams(formData);
    
    const filterBtn = document.querySelector('#history-filter-form button[type="submit"]');
    const originalBtnText = filterBtn.innerHTML;
    filterBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Filtering';
    filterBtn.disabled = true;
    
    // Show loading spinner and disable table
    document.getElementById('appointments-table').style.opacity = '0.5';
    document.getElementById('loading-spinner').style.display = 'block';
    
    try {
        const response = await fetch(`appointment_history.php?${params.toString()}&ajax=1`);
        if (!response.ok) throw new Error('Network response was not ok');
        
        // Get just the table body content from response
        const html = await response.text();
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        
        // Update table body
        const newBody = doc.getElementById('appointments-body');
        if (newBody) {
            document.getElementById('appointments-body').innerHTML = newBody.innerHTML;
        }
        
        // Update stats
        const newStats = doc.getElementById('stats-container');
        if (newStats) {
            document.getElementById('stats-container').innerHTML = newStats.innerHTML;
        }
        
        // Update URL without reloading
        window.history.pushState({}, '', `appointment_history.php?${params.toString()}`);
        
    } catch (error) {
        console.error('Error:', error);
        alert('Failed to load filtered results. Please try again.');
    } finally {
        // Restore UI
        document.getElementById('appointments-table').style.opacity = '1';
        document.getElementById('loading-spinner').style.display = 'none';
        filterBtn.innerHTML = originalBtnText;
        filterBtn.disabled = false;
    }
});

    // Reset filters
    document.getElementById('reset-filters').addEventListener('click', function() {
        document.getElementById('status').value = 'all';
        document.getElementById('date_from').value = '';
        document.getElementById('date_to').value = '';
        document.getElementById('history-filter-form').dispatchEvent(new Event('submit'));
    });

    // Handle back/forward navigation
    window.addEventListener('popstate', function() {
        location.reload();
    });
});
</script>
</body>
</html>