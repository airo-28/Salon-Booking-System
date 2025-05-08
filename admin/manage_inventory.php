<?php
$pageTitle = "Manage Inventory";
?>
<?php include 'includes/header.php'; ?>

<div class="main-wrapper">
    <?php include 'includes/header.php'; ?>
    
    <div class="main-content p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-boxes me-2"></i>Inventory Management</h1>
            <button class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add Item</button>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Category</th>
                                <th>Quantity</th>
                                <th>Last Restock</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Professional Shampoo</td>
                                <td>Hair Care</td>
                                <td>58</td>
                                <td>2023-07-01</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary">Restock</button>
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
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