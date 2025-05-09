<?php
session_start();
include '../db_conn.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$employee_id = $_SESSION['user_id'];

// Handle status updates
if (isset($_POST['update_status'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE bookings SET status = '$status' WHERE id = $id AND employee_id = $employee_id");
    $_SESSION['message'] = "Booking status updated successfully";
    header("Location: manage_bookings.php");
    exit();
}

// Fetch employee's bookings
$bookings = mysqli_query($conn, "SELECT * FROM bookings 
                               WHERE employee_id = $employee_id
                               ORDER BY appointment_date DESC, appointment_time DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings - Gwen's Salon</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Styles -->
    <style>
        :root {
            --primary: #4A148C;
            --secondary: #7B1FA2;
            --accent: #E040FB;
            --gold: #FFD700;
        }
        
        body {
            font-family: 'Lato', sans-serif;
            background-color: #f8f9fa;
        }
        
        .main-content {
            margin-left: 280px;
            padding: 30px;
            padding-top: 110px;
        }
        
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        
        .table thead {
            background-color: var(--primary);
            color: white;
        }
        
        .table th {
            padding: 15px;
            font-weight: 600;
        }
        
        .table td {
            vertical-align: middle;
            padding: 12px 15px;
        }
        
        .status-pending {
            color: #ffc107;
            font-weight: 600;
        }
        
        .status-confirmed {
            color: #28a745;
            font-weight: 600;
        }
        
        .status-completed {
            color: #17a2b8;
            font-weight: 600;
        }
        
        .status-cancelled {
            color: #dc3545;
            font-weight: 600;
        }
        
        .badge {
            padding: 0.5em 0.75em;
            font-size: 0.85em;
        }
        
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding-top: 90px;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0"><i class="fas fa-calendar-check me-2"></i>My Bookings</h1>
            <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBookingModal">
                <i class="fas fa-plus me-1"></i> New Booking
            </a>
        </div>
        
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= $_SESSION['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>
        
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Service</th>
                                <th>Date & Time</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($booking = mysqli_fetch_assoc($bookings)): ?>
                            <tr>
                                <td class="fw-bold">#<?= $booking['id']; ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar bg-primary text-white rounded-circle me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                            <?= strtoupper(substr($booking['customer_name'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <h6 class="mb-0"><?= htmlspecialchars($booking['customer_name']); ?></h6>
                                            <small class="text-muted"><?= htmlspecialchars($booking['customer_email']); ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark">
                                        <i class="fas fa-spa me-1"></i>
                                        <?= htmlspecialchars($booking['service_name']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold"><?= date('M d, Y', strtotime($booking['appointment_date'])); ?></span>
                                        <small class="text-muted"><?= date('h:i A', strtotime($booking['appointment_time'])); ?></small>
                                    </div>
                                </td>
                                <td>
                                    <form method="POST" class="d-flex align-items-center">
                                        <input type="hidden" name="id" value="<?= $booking['id']; ?>">
                                        <select name="status" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                                            <option value="Pending" <?= $booking['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="Confirmed" <?= $booking['status'] === 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                            <option value="Completed" <?= $booking['status'] === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                            <option value="Cancelled" <?= $booking['status'] === 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        </select>
                                        <noscript>
                                            <button type="submit" name="update_status" class="btn btn-sm btn-primary ms-2">
                                                <i class="fas fa-save"></i>
                                            </button>
                                        </noscript>
                                    </form>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="view_booking.php?id=<?= $booking['id']; ?>" class="btn btn-sm btn-outline-primary" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="#" class="btn btn-sm btn-outline-secondary" title="Send Reminder">
                                            <i class="fas fa-bell"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Booking Modal (Placeholder) -->
    <div class="modal fade" id="addBookingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Add New Booking</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Booking form would go here...</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Save Booking</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-dismiss alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                new bootstrap.Alert(alert).close();
            });
        }, 5000);
    </script>
</body>
</html>