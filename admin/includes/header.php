<?php
// Predefined admin name
$adminName = "Administrator";
?>

<header class="d-flex justify-content-between align-items-center px-4 py-3 bg-white shadow-sm">
    <h2 class="mb-0 fw-bold text-primary" style="font-family: 'Playfair Display', serif;">
        Gwen's Salon
    </h2>
    <div class="d-flex align-items-center">
        <span class="text-muted me-3">
            <i class="fas fa-user-shield me-2"></i>Welcome, <?php echo $adminName; ?>!
        </span>
        <div class="dropdown">
            <button class="btn btn-link text-muted" type="button" id="userMenu" data-bs-toggle="dropdown">
                <i class="fas fa-ellipsis-v"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="#"><i class="fas fa-user-cog me-2"></i>Profile</a></li>
                <li><a class="dropdown-item" href="#"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>
</header>