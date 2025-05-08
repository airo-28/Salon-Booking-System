<?php
$pageTitle = "Manage Services";
?>
<?php include 'includes/header.php'; ?>

<div class="main-wrapper">
    <?php include 'includes/header.php'; ?>
    
    <div class="main-content p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-spa me-2"></i>Service Management</h1>
            <button class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add Service</button>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Hair Cutting</h5>
                        <p class="text-muted">$45 - 60 mins</p>
                        <div class="d-flex justify-content-between">
                            <button class="btn btn-sm btn-outline-primary">Edit</button>
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>