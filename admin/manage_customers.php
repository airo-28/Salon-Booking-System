<?php
$pageTitle = "Manage Customers";
?>
<?php include 'includes/header.php'; ?>

<div class="main-wrapper">
    <?php include 'includes/header.php'; ?>
    
    <div class="main-content p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-user-friends me-2"></i>Customer Management</h1>
            <button class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add Customer</button>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Contact</th>
                                <th>Last Visit</th>
                                <th>Preferences</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Emily Rodriguez</td>
                                <td>emily@email.com</td>
                                <td>2023-07-15</td>
                                <td>Hair Coloring</td>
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