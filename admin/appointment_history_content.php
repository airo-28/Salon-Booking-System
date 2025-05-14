<?php
// This file contains just the appointments table content
?>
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