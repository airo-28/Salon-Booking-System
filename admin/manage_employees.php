<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = "Manage Employees";
include '../db_conn.php';

// Redirect to login if not an admin
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$pageTitle = "Manage Employees";

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_employee'])) {
        // Add new employee
        $full_name = $conn->real_escape_string($_POST['full_name']);
        $role = $conn->real_escape_string($_POST['role']);
        $contact = $conn->real_escape_string($_POST['contact']);
        $username = $conn->real_escape_string($_POST['username']);
        $password = password_hash($conn->real_escape_string($_POST['password']), PASSWORD_DEFAULT);
        
        $query = "INSERT INTO employees (full_name, role, contact, username, password) 
                  VALUES ('$full_name', '$role', '$contact', '$username', '$password')";
        
        if ($conn->query($query)) {
            $_SESSION['alert_message'] = "Employee '{$full_name}' added successfully!";
        } else {
            $_SESSION['alert_message'] = [
                'type' => 'danger',
                'message' => "Error adding employee: " . $conn->error
            ];
        }
        header("Location: index.php?redirect_to=manage-employees");
        exit();
    } 
    elseif (isset($_POST['update_employee'])) {
        // Update employee
        $id = intval($_POST['employee_id']);
        $full_name = $conn->real_escape_string($_POST['full_name']);
        $role = $conn->real_escape_string($_POST['role']);
        $contact = $conn->real_escape_string($_POST['contact']);
        $status = $conn->real_escape_string($_POST['status']);
        
        $query = "UPDATE employees SET 
                  full_name = '$full_name', 
                  role = '$role', 
                  contact = '$contact', 
                  status = '$status' 
                  WHERE id = $id";
        
        if ($conn->query($query)) {
            $_SESSION['alert_message'] = "Employee '{$full_name}' updated successfully!";
        } else {
            $_SESSION['alert_message'] = [
                'type' => 'danger',
                'message' => "Error updating employee: " . $conn->error
            ];
        }
        header("Location: index.php?redirect_to=manage-employees");
        exit();
    }
}

// Get all employees
$employees_query = "SELECT * FROM employees ORDER BY id";
$employees_result = $conn->query($employees_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $pageTitle ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }
        .badge-active {
            background-color: #28a745;
        }
        .badge-inactive {
            background-color: #6c757d;
        }
    </style>
</head>
<body>

    <?php if (isset($_SESSION['alert_message'])): ?>
    <script>
    alert("<?= $_SESSION['alert_message'] ?>");
    </script>
    <?php 
    unset($_SESSION['alert_message']); 
    endif; 
    ?>

<div class="main-wrapper" style="margin-top: -650px;">
    <div class="main-content p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-users me-2"></i>Employee Management</h1>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                <i class="fas fa-plus me-2"></i>Add Employee
            </button>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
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
                            <?php if ($employees_result->num_rows > 0): ?>
                                <?php while ($employee = $employees_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $employee['id'] ?></td>
                                    <td><?= htmlspecialchars($employee['full_name']) ?></td>
                                    <td><?= htmlspecialchars($employee['role']) ?></td>
                                    <td><?= htmlspecialchars($employee['contact']) ?></td>
                                    <td>
                                        <span class="badge rounded-pill <?= $employee['status'] === 'Active' ? 'badge-active' : 'badge-inactive' ?>">
                                            <?= $employee['status'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary edit-employee" 
                                                data-id="<?= $employee['id'] ?>"
                                                data-fullname="<?= htmlspecialchars($employee['full_name']) ?>"
                                                data-role="<?= htmlspecialchars($employee['role']) ?>"
                                                data-contact="<?= htmlspecialchars($employee['contact']) ?>"
                                                data-status="<?= htmlspecialchars($employee['status']) ?>">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button class="btn btn-sm btn-outline-secondary manage-schedule" 
                                                data-id="<?= $employee['id'] ?>"
                                                data-fullname="<?= htmlspecialchars($employee['full_name']) ?>">
                                            <i class="fas fa-calendar-alt"></i> Schedule
                                        </button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <i class="fas fa-users-slash fa-2x text-muted mb-3"></i>
                                        <h5>No employees found</h5>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Employee Modal -->
<div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-labelledby="addEmployeeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEmployeeModalLabel">Add New Employee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="full_name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="Hair Stylist">Hair Stylist</option>
                            <option value="Massage Therapist">Massage Therapist</option>
                            <option value="Esthetician">Esthetician</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="contact" class="form-label">Contact Number</label>
                        <input type="text" class="form-control" id="contact" name="contact" required>
                    </div>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" name="add_employee">Add Employee</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Employee Modal -->
<div class="modal fade" id="editEmployeeModal" tabindex="-1" aria-labelledby="editEmployeeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" id="employee_id" name="employee_id">
                <div class="modal-header">
                    <h5 class="modal-title" id="editEmployeeModalLabel">Edit Employee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_full_name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="edit_full_name" name="full_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_role" class="form-label">Role</label>
                        <select class="form-select" id="edit_role" name="role" required>
                            <option value="Hair Stylist">Hair Stylist</option>
                            <option value="Massage Therapist">Massage Therapist</option>
                            <option value="Esthetician">Esthetician</option>                    
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_contact" class="form-label">Contact Number</label>
                        <input type="text" class="form-control" id="edit_contact" name="contact" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_status" class="form-label">Status</label>
                        <select class="form-select" id="edit_status" name="status" required>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" name="update_employee">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Manage Schedule Modal -->
<div class="modal fade" id="manageScheduleModal" tabindex="-1" aria-labelledby="manageScheduleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" id="schedule_employee_id" name="employee_id">
                <div class="modal-header">
                    <h5 class="modal-title" id="manageScheduleModalLabel">Manage Schedule for <span id="employeeName"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label for="work_date" class="form-label">Date</label>
                            <input type="date" class="form-control" id="work_date" name="work_date" required>
                        </div>
                        <div class="col-md-3">
                            <label for="start_time" class="form-label">Start Time</label>
                            <input type="time" class="form-control" id="start_time" name="start_time" required>
                        </div>
                        <div class="col-md-3">
                            <label for="end_time" class="form-label">End Time</label>
                            <input type="time" class="form-control" id="end_time" name="end_time" required>
                        </div>
                        <div class="col-md-2">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="Available">Available</option>
                                <option value="Unavailable">Unavailable</option>
                                <option value="Day Off">Day Off</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Day</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="scheduleTableBody">
                                <!-- Schedule entries will be loaded here via AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" name="update_schedule">Save Schedule</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Handle edit employee button click
    $('.edit-employee').click(function() {
        const id = $(this).data('id');
        const fullname = $(this).data('fullname');
        const role = $(this).data('role');
        const contact = $(this).data('contact');
        const status = $(this).data('status');
        
        $('#employee_id').val(id);
        $('#edit_full_name').val(fullname);
        $('#edit_role').val(role);
        $('#edit_contact').val(contact);
        $('#edit_status').val(status);
        
        $('#editEmployeeModal').modal('show');
    });
    
    // Handle manage schedule button click
    $('.manage-schedule').click(function() {
        const employeeId = $(this).data('id');
        const employeeName = $(this).data('fullname');
        
        $('#schedule_employee_id').val(employeeId);
        $('#employeeName').text(employeeName);
        
        // Load existing schedules
        loadEmployeeSchedules(employeeId);
        
        $('#manageScheduleModal').modal('show');
    });
    
    // Function to load employee schedules
    function loadEmployeeSchedules(employeeId) {
        $.ajax({
            url: 'actions/get_employee_schedules.php',
            type: 'GET',
            data: { employee_id: employeeId },
            success: function(response) {
                $('#scheduleTableBody').html(response);
            },
            error: function() {
                $('#scheduleTableBody').html('<tr><td colspan="6" class="text-center">Error loading schedules</td></tr>');
            }
        });
    }
    
    // Set today's date as default for schedule date
    const today = new Date().toISOString().split('T')[0];
    $('#work_date').val(today);
});
</script>
</body>
</html>