<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$pageTitle = "View Appointments";
include '../db_conn.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$employee_id = $_SESSION['user_id'];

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
                <form id="actionForm" method="post" action="" class="d-inline">
                    <input type="hidden" name="booking_id" id="modalBookingId">
                    <input type="hidden" name="action_type" id="actionTypeInput">
                    <button type="submit" class="btn" id="confirmActionBtn">
                        <i class="fas fa-check me-1"></i> Confirm
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('appointmentActionModal');
    
    modal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const action = button.getAttribute('data-action');
        const form = document.getElementById('actionForm');
        const bookingId = button.getAttribute('data-id');
        
        // Set form action based on button
        if (action === 'complete') {
            form.action = 'actions/complete_appointment.php';
            document.getElementById('actionType').textContent = 'complete';
            document.getElementById('confirmActionBtn').className = 'btn btn-success';
        } else {
            form.action = 'actions/cancel_appointment.php';
            document.getElementById('actionType').textContent = 'cancel';
            document.getElementById('confirmActionBtn').className = 'btn btn-danger';
        }
        
        // Set the hidden inputs
        document.getElementById('modalBookingId').value = bookingId;
        document.getElementById('actionTypeInput').value = action;
        
        // Set the visible data
        document.getElementById('clientName').textContent = button.getAttribute('data-name');
        document.getElementById('serviceName').textContent = button.getAttribute('data-service');
        document.getElementById('appointmentDateTime').textContent = button.getAttribute('data-date');
        
        // For completion, show products that will be deducted
        if (action === 'complete') {
            fetch('get_service_products.php?service_name=' + encodeURIComponent(button.getAttribute('data-service')))
                .then(response => response.json())
                .then(products => {
                    const productsList = document.getElementById('productsList');
                    productsList.innerHTML = '';
                    
                    if (products.length > 0) {
                        document.getElementById('productDeductionSection').classList.remove('d-none');
                        products.forEach(product => {
                            const li = document.createElement('li');
                            li.className = 'list-group-item';
                            li.textContent = `${product.name} (${product.quantity_used} ${product.unit})`;
                            productsList.appendChild(li);
                        });
                    } else {
                        document.getElementById('productDeductionSection').classList.add('d-none');
                    }
                });
        } else {
            document.getElementById('productDeductionSection').classList.add('d-none');
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>