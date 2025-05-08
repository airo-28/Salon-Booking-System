<?php
$pageTitle = "Manage Employees";
?>
<?php include 'includes/header.php'; ?>

<div class="main-wrapper">
    <?php include 'includes/header.php'; ?>
    
    <div class="main-content p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-users me-2"></i>Employee Management</h1>
            <button class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add Employee</button>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Position</th>
                                <th>Contact</th>
                                <th>Schedule</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Sample Data -->
                            <tr>
                                <td>Sarah Johnson</td>
                                <td>Senior Stylist</td>
                                <td>sarah@salon.com</td>
                                <td>Mon-Fri 9am-5pm</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>