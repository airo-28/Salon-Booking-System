<?php
// This file contains just the stats cards
?>
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100 stat-card">
            <div class="card-body text-center py-3">
                <h3 class="text-primary mb-1"><?= $stats['total'] ?></h3>
                <p class="text-muted mb-0 small">Total Appointments</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100 stat-card">
            <div class="card-body text-center py-3">
                <h3 class="text-success mb-1"><?= $stats['completed'] ?></h3>
                <p class="text-muted mb-0 small">Completed</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100 stat-card">
            <div class="card-body text-center py-3">
                <h3 class="text-info mb-1"><?= $stats['upcoming'] ?></h3>
                <p class="text-muted mb-0 small">Upcoming</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100 stat-card">
            <div class="card-body text-center py-3">
                <h3 class="text-danger mb-1"><?= $stats['cancelled'] ?></h3>
                <p class="text-muted mb-0 small">Cancelled</p>
            </div>
        </div>
    </div>
</div>