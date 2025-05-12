<?php
include '../db_conn.php';

if (!isset($_GET['email'])) {
    echo "<p class='text-danger'>No customer email provided.</p>";
    exit;
}

$email = $conn->real_escape_string($_GET['email']);

$query = "SELECT 
            b.service_name,
            b.service_price,
            b.appointment_date,
            b.appointment_time,
            b.status,
            e.full_name AS stylist
          FROM bookings b
          LEFT JOIN employees e ON b.employee_id = e.id
          WHERE b.customer_email = '$email'
          ORDER BY b.appointment_date DESC, b.appointment_time DESC";

$result = $conn->query($query);

if ($result->num_rows > 0): ?>
    <div class="table-responsive">
        <table class="table table-bordered small">
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Price</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Stylist</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['service_name']) ?></td>
                    <td>₱<?= htmlspecialchars($row['service_price']) ?></td>
                    <td><?= date('M j, Y', strtotime($row['appointment_date'])) ?></td>
                    <td><?= date('g:i A', strtotime($row['appointment_time'])) ?></td>
                    <td><?= $row['stylist'] ? htmlspecialchars($row['stylist']) : 'Not assigned' ?></td>
                    <td><span class="badge bg-<?= strtolower($row['status']) === 'completed' ? 'success' : (strtolower($row['status']) === 'pending' ? 'warning' : 'secondary') ?>">
                        <?= htmlspecialchars($row['status']) ?></span></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <p>No booking history available for this customer.</p>
<?php endif; ?>
