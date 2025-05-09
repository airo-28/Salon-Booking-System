<?php
$pageTitle = "Manage Customers";
?>

<div class="main-wrapper">
    
    <div class="main-content p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-boxes me-2"></i>Customer Management</h1>
            <button class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add Customer</button>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Customer ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                                <tr><td>1</td><td>John Doe</td><td>john@example.com</td><td>123-456-7890</td></tr>
                                <tr><td>2</td><td>Jane Smith</td><td>jane@example.com</td><td>555-123-4567</td></tr>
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