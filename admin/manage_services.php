<?php
session_start();
include '../db_conn.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle service deletion
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    mysqli_query($conn, "DELETE FROM services WHERE id = $id");
    $_SESSION['message'] = "Service deleted successfully";
    header("Location: manage_services.php");
    exit();
}

// Fetch all services
$services = mysqli_query($conn, "SELECT * FROM services ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Services - Gwen's Salon</title>
    <?php include 'includes/header.php'; ?>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <h1>Manage Services</h1>
        
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
        <?php endif; ?>
        
        <div class="d-flex justify-content-between mb-3">
            <a href="add_service.php" class="btn btn-primary">Add New Service</a>
        </div>
        
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Service Name</th>
                                <th>Description</th>
                                <th>Price</th>
                                <th>Duration</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($service = mysqli_fetch_assoc($services)): ?>
                            <tr>
                                <td><?= $service['id']; ?></td>
                                <td><?= htmlspecialchars($service['name']); ?></td>
                                <td><?= htmlspecialchars($service['description']); ?></td>
                                <td>₱<?= number_format($service['price'], 2); ?></td>
                                <td><?= htmlspecialchars($service['duration']); ?></td>
                                <td>
                                    <a href="edit_service.php?id=<?= $service['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="manage_services.php?delete=<?= $service['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this service?')">Delete</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>