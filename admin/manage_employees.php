<?php
session_start();
include '../db_conn.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle employee deletion
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    mysqli_query($conn, "DELETE FROM employee_schedules WHERE employee_id = $id");
    mysqli_query($conn, "DELETE FROM employees WHERE id = $id");
    $_SESSION['message'] = "Employee deleted successfully";
    header("Location: manage_employees.php");
    exit();
}

// Fetch all employees
$employees = mysqli_query($conn, "SELECT * FROM employees ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Employees - Gwen's Salon</title>
    <?php include 'includes/header.php'; ?>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <h1>Manage Employees</h1>
        
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
        <?php endif; ?>
        
        <div class="d-flex justify-content-between mb-3">
            <a href="add_employee.php" class="btn btn-primary">Add New Employee</a>
        </div>
        
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Role</th>
                                <th>Contact</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($employee = mysqli_fetch_assoc($employees)): ?>
                            <tr>
                                <td><?= $employee['id']; ?></td>
                                <td><?= htmlspecialchars($employee['full_name']); ?></td>
                                <td><?= htmlspecialchars($employee['role']); ?></td>
                                <td><?= htmlspecialchars($employee['contact']); ?></td>
                                <td><span class="badge bg-<?= $employee['status'] === 'Active' ? 'success' : 'secondary'; ?>"><?= $employee['status']; ?></span></td>
                                <td>
                                    <a href="edit_employee.php?id=<?= $employee['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="manage_employees.php?delete=<?= $employee['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this employee?')">Delete</a>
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