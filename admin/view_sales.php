<?php
$pageTitle = "View Sales";
?>
<?php include 'includes/header.php'; ?>

<div class="main-wrapper">
    <?php include 'includes/header.php'; ?>
    
    <div class="main-content p-4">
        <h1 class="mb-4"><i class="fas fa-chart-line me-2"></i>Sales Overview</h1>

        <div class="row">
            <div class="col-md-6">
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Daily Sales</h5>
                        <canvas id="salesChart" style="height: 300px;"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Top Services</h5>
                        <ul class="list-group">
                            <li class="list-group-item d-flex justify-content-between">
                                Hair Coloring
                                <span class="badge bg-primary">$1,234</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>