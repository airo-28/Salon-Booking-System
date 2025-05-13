<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = "Appointment History";
include '../db_conn.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$employee_id = $_SESSION['user_id'];

// Check if this is an AJAX request
$is_ajax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

// Get filter values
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

// Get statistics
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

// If this is an AJAX request, return only the content
if ($is_ajax) {
    ob_start();
    ?>
    <div class="row g-3 mb-4" id="stats-container">
        <!-- Stats cards same as before -->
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
                            <th>Date & Time</th>
                            <th>Client</th>
                            <th>Service</th>
                            <th>Duration</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr class="<?= $row['status'] == 'Completed' ? 'table-success' : 
                                            ($row['status'] == 'Cancelled' ? 'table-danger' : 
                                            ($row['status'] == 'Approved' ? 'table-info' : '')) ?>">
                                    <td>
                                        <?= date('M j, Y', strtotime($row['appointment_date'])) ?><br>
                                        <small><?= date('g:i A', strtotime($row['appointment_time'])) ?></small>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($row['customer_name']) ?><br>
                                        <small><?= htmlspecialchars($row['customer_phone']) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($row['service_name']) ?></td>
                                    <td><?= $row['service_duration'] ?? 'N/A' ?> mins</td>
                                    <td>₱<?= number_format($row['service_price'] ?? 0, 2) ?></td>
                                    <td>
                                        <span class="badge bg-<?= 
                                            $row['status'] == 'Completed' ? 'success' : 
                                            ($row['status'] == 'Cancelled' ? 'danger' : 
                                            ($row['status'] == 'Approved' ? 'primary' : 'warning')) ?>">
                                            <?= $row['status'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($row['status'] == 'Completed'): ?>
                                            <small><?= date('M j, Y h:i A', strtotime($row['completed_at'])) ?></small>
                                        <?php elseif ($row['status'] == 'Cancelled'): ?>
                                            <small><?= htmlspecialchars($row['cancellation_reason'] ?? 'No reason') ?></small>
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
    <?php
    echo ob_get_clean();
    exit();
}
?>

<div class="appointment-history-container">
    <h1 class="mb-4"><i class="fas fa-history me-2"></i>Appointment History</h1>

    <?php include 'includes/alerts.php'; ?>

    <!-- Filter Form -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form id="appointment-filter-form" class="row g-3">
                <div class="col-md-3">
                    <label for="status-filter" class="form-label">Status</label>
                    <select class="form-select" id="status-filter" name="status">
                        <option value="all" <?= $status_filter == 'all' ? 'selected' : '' ?>>All Statuses</option>
                        <option value="Completed" <?= $status_filter == 'Completed' ? 'selected' : '' ?>>Completed</option>
                        <option value="Cancelled" <?= $status_filter == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                        <option value="Approved" <?= $status_filter == 'Approved' ? 'selected' : '' ?>>Upcoming</option>
                        <option value="Pending" <?= $status_filter == 'Pending' ? 'selected' : '' ?>>Pending</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="date-from" class="form-label">From Date</label>
                    <input type="date" class="form-control" id="date-from" name="date_from" value="<?= $date_from ?>">
                </div>
                <div class="col-md-3">
                    <label for="date-to" class="form-label">To Date</label>
                    <input type="date" class="form-control" id="date-to" name="date_to" value="<?= $date_to ?>">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                    <button type="button" id="reset-filters" class="btn btn-outline-secondary">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Results Container -->
    <div id="appointment-results">
        <!-- Content will be loaded here via AJAX -->
        <?php include 'appointment_history_content.php'; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize date pickers
    flatpickr("#date-from", {
        dateFormat: "Y-m-d",
        maxDate: document.getElementById('date-to').value || null,
        onChange: function(selectedDates, dateStr) {
            document.getElementById('date-to')._flatpickr.set('minDate', dateStr);
        }
    });

    flatpickr("#date-to", {
        dateFormat: "Y-m-d",
        minDate: document.getElementById('date-from').value || null,
        onChange: function(selectedDates, dateStr) {
            document.getElementById('date-from')._flatpickr.set('maxDate', dateStr);
        }
    });

    // Handle form submission with AJAX
    document.getElementById('appointment-filter-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const filterBtn = this.querySelector('button[type="submit"]');
        const originalBtnText = filterBtn.innerHTML;
        
        // Show loading state
        filterBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Filtering';
        filterBtn.disabled = true;
        
        // Make AJAX request
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'appointment_history.php', true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.onload = function() {
            if (this.status === 200) {
                document.getElementById('appointment-results').innerHTML = this.responseText;
                
                // Update URL without reloading
                const params = new URLSearchParams(formData);
                history.pushState(null, '', 'index.php?page=appointment-history&' + params.toString());
            } else {
                alert('Error applying filters');
            }
            
            // Restore button state
            filterBtn.innerHTML = originalBtnText;
            filterBtn.disabled = false;
        };
        xhr.send(formData);
    });

    // Reset filters
    document.getElementById('reset-filters').addEventListener('click', function() {
        document.getElementById('status-filter').value = 'all';
        document.getElementById('date-from').value = '';
        document.getElementById('date-to').value = '';
        document.getElementById('appointment-filter-form').dispatchEvent(new Event('submit'));
    });

    // Handle browser back/forward navigation
    window.addEventListener('popstate', function() {
        // Reload the filters from URL
        const urlParams = new URLSearchParams(window.location.search);
        document.getElementById('status-filter').value = urlParams.get('status') || 'all';
        document.getElementById('date-from').value = urlParams.get('date_from') || '';
        document.getElementById('date-to').value = urlParams.get('date_to') || '';
        
        // Trigger filter update
        document.getElementById('appointment-filter-form').dispatchEvent(new Event('submit'));
    });
});
</script>