<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = "Manage Bookings";
include '../db_conn.php';

// Verify the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$employee_id = $_SESSION['user_id'];

// Function to get employee name
function getEmployeeName($conn, $employee_id) {
    if (empty($employee_id)) {
        return 'Not assigned';
    }
    
    $name = 'Not assigned'; // Initialize with default value
    
    try {
        $stmt = $conn->prepare("SELECT full_name FROM employees WHERE id = ?");
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        
        $stmt->bind_param("i", $employee_id);
        if (!$stmt->execute()) {
            throw new Exception("Execute failed: " . $stmt->error);
        }
        
        $stmt->bind_result($name);
        $stmt->fetch();
        $stmt->close();
        
        return $name ?: 'Not assigned'; // Return 'Not assigned' if $name is empty
    } catch (Exception $e) {
        // Log error if needed
        error_log("Error getting employee name: " . $e->getMessage());
        return 'Not assigned';
    }
}

// Fetch only pending bookings
$query = "SELECT * FROM bookings 
          WHERE status = 'Pending' 
          ORDER BY appointment_date, appointment_time";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gwen's Salon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="css/styles.css" rel="stylesheet">
</head>
<body>
    <div class="main-wrapper">
        <div class="main-content p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-calendar-check me-2"></i>Pending Bookings</h1>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <?php if ($result->num_rows === 0): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <h5>No pending bookings found</h5>
                        </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Service</th>
                                    <th>Customer</th>
                                    <th>Contact</th>
                                    <th>Date/Time</th>
                                    <th>Assigned To</th>
                                    <th>Actions</th>    
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($booking = $result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlspecialchars($booking['service_name']) ?></strong><br>
                                        <span class="text-muted"><?= htmlspecialchars($booking['service_price']) ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($booking['customer_name']) ?></td>
                                    <td>
                                        <?= htmlspecialchars($booking['customer_phone']) ?><br>
                                        <small class="text-muted"><?= htmlspecialchars($booking['customer_email']) ?></small>
                                    </td>
                                    <td>
                                        <?= date('M j, Y', strtotime($booking['appointment_date'])) ?><br>
                                        <small><?= date('h:i A', strtotime($booking['appointment_time'])) ?></small>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars(getEmployeeName($conn, $booking['employee_id'])) ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-success approve-btn" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#actionModal"
                                                data-id="<?= $booking['id'] ?>"
                                                data-name="<?= htmlspecialchars($booking['customer_name']) ?>"
                                                data-service="<?= htmlspecialchars($booking['service_name']) ?>"
                                                data-price="<?= htmlspecialchars($booking['service_price']) ?>"
                                                data-date="<?= date('M j, Y h:i A', strtotime($booking['appointment_date'] . ' ' . $booking['appointment_time'])) ?>">
                                            <i class="fas fa-check"></i> Approve
                                        </button>
                                        <button class="btn btn-sm btn-danger reject-btn"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#actionModal"
                                                data-id="<?= $booking['id'] ?>"
                                                data-name="<?= htmlspecialchars($booking['customer_name']) ?>"
                                                data-service="<?= htmlspecialchars($booking['service_name']) ?>"
                                                data-date="<?= date('M j, Y h:i A', strtotime($booking['appointment_date'] . ' ' . $booking['appointment_time'])) ?>">
                                            <i class="fas fa-times"></i> Reject
                                        </button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php if (isset($_SESSION['alert_message'])): ?>
    <script>
    alert("<?= $_SESSION['alert_message'] ?>");
    </script>
    <?php 
    unset($_SESSION['alert_message']); 
    endif; 
    ?>

    <!-- Action Confirmation Modal -->
    <div class="modal fade" id="actionModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="actionModalLabel">Booking Confirmation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>You are about to <span id="actionType" class="fw-bold"></span> this booking:</p>
                    <ul class="list-unstyled">
                        <li><strong>Customer:</strong> <span id="customerName"></span></li>
                        <li><strong>Service:</strong> <span id="serviceName"></span></li>
                        <li><strong>Date/Time:</strong> <span id="bookingDate"></span></li>
                    </ul>
                    <p class="mt-3">Are you sure you want to proceed?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <a href="#" class="btn" id="confirmActionBtn">
                        <i class="fas fa-check me-1"></i> Confirm
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize action modal
        const actionModalEl = document.getElementById('actionModal');
        const actionModal = actionModalEl ? new bootstrap.Modal(actionModalEl) : null;
        
        // Handle button clicks
        const confirmActionBtn = document.getElementById('confirmActionBtn');
        
        // Approve button handler
        document.querySelectorAll('.approve-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                if (!actionModal) return;
                
                document.getElementById('actionType').textContent = 'APPROVE';
                document.getElementById('actionType').className = 'fw-bold text-success';
                document.getElementById('customerName').textContent = this.dataset.name;
                document.getElementById('serviceName').textContent = this.dataset.service;
                document.getElementById('bookingDate').textContent = this.dataset.date;
                
                confirmActionBtn.href = `actions/approve_bookings.php?id=${this.dataset.id}`;
                confirmActionBtn.className = 'btn btn-success';
                confirmActionBtn.innerHTML = '<i class="fas fa-check me-1"></i> Approve Booking';
            });
        });
        
        // Reject button handler
        document.querySelectorAll('.reject-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                if (!actionModal) return;
                
                document.getElementById('actionType').textContent = 'REJECT';
                document.getElementById('actionType').className = 'fw-bold text-danger';
                document.getElementById('customerName').textContent = this.dataset.name;
                document.getElementById('serviceName').textContent = this.dataset.service;
                document.getElementById('bookingDate').textContent = this.dataset.date;
                
                confirmActionBtn.href = `actions/reject_bookings.php?id=${this.dataset.id}`;
                confirmActionBtn.className = 'btn btn-danger';
                confirmActionBtn.innerHTML = '<i class="fas fa-times me-1"></i> Reject Booking';
            });
        });
    });
    </script>
</body>
</html>

<?php include 'includes/footer.php'; ?>