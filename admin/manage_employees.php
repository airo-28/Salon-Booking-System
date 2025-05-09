<?php
$pageTitle = "Manage Employees";
?>

<div class="main-wrapper">
    
    <div class="main-content p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-boxes me-2"></i>Employee Management</h1>
            <button class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add Employee</button>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Employee ID</th>
                                <th>Name</th>
                                <th>Role</th>
                                <th>Contact</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                                <tr><td>101</td><td>Alice Brown</td><td>Stylist</td><td>111-222-3333</td></tr>
                                <tr><td>102</td><td>Bob Green</td><td>Receptionist</td><td>444-555-6666</td></tr>
                                <!-- <td>
                                    <button class="btn btn-sm btn-outline-primary">Update</button>
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </td> -->
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>