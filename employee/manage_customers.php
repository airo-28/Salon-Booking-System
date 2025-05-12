<?php
$pageTitle = "Customer Insights";
include '../db_conn.php';
// Verify employee is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_employee'])) {
    header("Location: ../login.php");
    exit();
}

// Fetch all customers with their most recent stylist
$query = "SELECT 
            b.customer_name, 
            b.customer_email,
            b.customer_phone,
            COUNT(*) as total_bookings,
            MAX(b.appointment_date) as last_visit,
            e.full_name as last_stylist
          FROM bookings b
          LEFT JOIN employees e ON b.employee_id = e.id
          GROUP BY b.customer_email
          ORDER BY last_visit DESC";
$result = $conn->query($query);
?>

<div class="main-wrapper">
    <div class="main-content p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-users me-2"></i>Customer Insights</h1>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Contact</th>
                                <th>Visits</th>
                                <th>Last Visit</th>
                                <th>Last Stylist</th>
                                <th>History</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($customer = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($customer['customer_name']) ?></td>
                                <td>
                                    <?= htmlspecialchars($customer['customer_phone']) ?><br>
                                    <small class="text-muted"><?= htmlspecialchars($customer['customer_email']) ?></small>
                                </td>
                                <td><?= $customer['total_bookings'] ?></td>
                                <td>
                                    <?= date('M j, Y', strtotime($customer['last_visit'])) ?>
                                </td>
                                <td>
                                    <?= $customer['last_stylist'] ? htmlspecialchars($customer['last_stylist']) : 'Not assigned' ?>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary view-history-btn" 
                                        data-email="<?= htmlspecialchars($customer['customer_email']) ?>" 
                                        data-name="<?= htmlspecialchars($customer['customer_name']) ?>">
                                    <i class="fas fa-history"></i> View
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

<!-- Modal -->
<div class="modal fade" id="customerHistoryModal" tabindex="-1" aria-labelledby="historyModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-history me-2"></i>Booking History for <span id="modalCustomerName"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="historyModalBody">
        <p class="text-muted">Loading history...</p>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const modal = new bootstrap.Modal(document.getElementById('customerHistoryModal'));

    document.querySelectorAll('.view-history-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const email = this.dataset.email;
            const name = this.dataset.name;
            document.getElementById('modalCustomerName').textContent = name;
            document.getElementById('historyModalBody').innerHTML = "<p class='text-muted'>Loading history...</p>";

            fetch('customer_history.php?email=' + encodeURIComponent(email))
                .then(response => response.text())
                .then(html => {
                    document.getElementById('historyModalBody').innerHTML = html;
                    modal.show();
                })
                .catch(() => {
                    document.getElementById('historyModalBody').innerHTML = "<p class='text-danger'>Failed to load history.</p>";
                });
        });
    });
});
</script>


<style>
.employee-badge {
    background-color: #e3f2fd;
    color: #0d6efd;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 0.9rem;
}
</style>

<?php include 'includes/footer.php'; ?>