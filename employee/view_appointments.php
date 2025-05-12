<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$pageTitle = "View Appointments";
include '../db_conn.php';

// Verify authentication
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$employee_id = $_SESSION['user_id'];

// Fetch appointments for this employee only
$query = "SELECT b.*, e.full_name as employee_name 
          FROM bookings b
          LEFT JOIN employees e ON b.employee_id = e.id
          WHERE b.status IN ('Pending', 'Approved') 
          AND b.employee_id = $employee_id
          ORDER BY b.appointment_date, b.appointment_time";
$result = $conn->query($query);
?>

<div class="main-wrapper">
    <div class="main-content p-4">
        <h1 class="mb-4"><i class="fas fa-calendar-alt me-2"></i>Appointment History</h1>

        <?php include 'includes/alerts.php'; ?>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Service</th>
                                <th>Date/Time</th>
                                <th>Stylist</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['customer_name']) ?></td>
                                <td><?= htmlspecialchars($row['service_name']) ?></td>
                                <td>
                                    <?= date('M j, Y', strtotime($row['appointment_date'])) ?><br>
                                    <small><?= date('g:i A', strtotime($row['appointment_time'])) ?></small>
                                </td>
                                <td><?= htmlspecialchars($row['employee_name'] ?? 'Not assigned') ?></td>
                                <td>
                                    <span class="badge bg-<?= 
                                        $row['status'] == 'Approved' ? 'primary' : 'warning' ?>">
                                        <?= $row['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-success complete-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#appointmentActionModal"
                                            data-id="<?= $row['id'] ?>"
                                            data-name="<?= htmlspecialchars($row['customer_name']) ?>"
                                            data-service="<?= htmlspecialchars($row['service_name']) ?>"
                                            data-date="<?= date('M j, Y h:i A', strtotime($row['appointment_date'] . ' ' . $row['appointment_time'])) ?>"
                                            data-action="complete">
                                        <i class="fas fa-check"></i> Complete
                                    </button>
                                    <button class="btn btn-sm btn-danger cancel-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#appointmentActionModal"
                                            data-id="<?= $row['id'] ?>"
                                            data-name="<?= htmlspecialchars($row['customer_name']) ?>"
                                            data-service="<?= htmlspecialchars($row['service_name']) ?>"
                                            data-date="<?= date('M j, Y h:i A', strtotime($row['appointment_date'] . ' ' . $row['appointment_time'])) ?>"
                                            data-action="cancel">
                                        <i class="fas fa-times"></i> Cancel
                                    </button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Appointment Action Modal -->
<div class="modal fade" id="appointmentActionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>You are about to <span id="actionType" class="fw-bold"></span> this appointment:</p>
                <ul class="list-unstyled">
                    <li><strong>Client:</strong> <span id="clientName"></span></li>
                    <li><strong>Service:</strong> <span id="serviceName"></span></li>
                    <li><strong>Date/Time:</strong> <span id="appointmentDateTime"></span></li>
                </ul>
                <div id="productDeductionSection" class="mt-3 d-none">
                    <h6>Products to be deducted:</h6>
                    <ul id="productsList" class="list-group"></ul>
                </div>
                <p class="mt-3 fw-bold">Are you sure you want to proceed?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="actionForm" method="post" class="d-inline">
                    <input type="hidden" name="booking_id" id="modalBookingId">
                    <button type="submit" class="btn" id="confirmActionBtn">
                        <i class="fas fa-check me-1"></i> Confirm
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>