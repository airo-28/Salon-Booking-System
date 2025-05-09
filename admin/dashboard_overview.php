<h1 class="mb-4">Dashboard Overview</h1>
<div class="row g-4">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <h5 class="text-muted">Employees</h5>
            <div class="d-flex align-items-center">
                <i class="fas fa-users fa-2x text-primary me-3"></i>
                <h2 class="mb-0"><?= $employees ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <h5 class="text-muted">Customers</h5>
            <div class="d-flex align-items-center">
                <i class="fas fa-user-friends fa-2x text-secondary me-3"></i>
                <h2 class="mb-0"><?= $customers ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <h5 class="text-muted">Appointments</h5>
            <div class="d-flex align-items-center">
                <i class="fas fa-calendar-alt fa-2x text-accent me-3"></i>
                <h2 class="mb-0"><?= $appointments ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <h5 class="text-muted">Inventory Items</h5>
            <div class="d-flex align-items-center">
                <i class="fas fa-boxes fa-2x text-gold me-3"></i>
                <h2 class="mb-0"><?= $inventory ?></h2>
            </div>
        </div>
    </div>
</div>
