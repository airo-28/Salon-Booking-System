<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$currentPage = basename($_SERVER['PHP_SELF']);
$activeClass = function($target) use ($currentPage) {
    return strpos($currentPage, $target) !== false ? 'active' : '';
};
?>


<div class="admin-wrapper">
    <div class="sidebar">
        <nav class="nav flex-column py-3">
            <a href="#" class="nav-link active" data-target="dashboard-overview">
                <i class="fas fa-home me-2"></i>Home Page
            </a>
            <div class="accordion" id="featuresAccordion">
                <div class="accordion-item border-0">
                    <div id="featuresCollapse" class="accordion-collapse collapse show">
                        <div class="accordion-body p-0">
                            <a href="#" class="nav-link" data-target="manage-bookings">
                                <i class="fas fa-users me-2"></i>Manage Bookings
                            </a>
                            <a href="#" class="nav-link" data-target="manage-customers">
                                <i class="fas fa-user-friends me-2"></i>Manage Customers
                            </a>
                            <a href="#" class="nav-link" data-target="manage-services">
                                <i class="fas fa-spa me-2"></i>Manage Services
                            </a>
                            <a href="#" class="nav-link" data-target="manage-inventory">
                                <i class="fas fa-boxes me-2"></i>Manage Inventory
                            </a>
                            <a href="#" class="nav-link" data-target="view-appointments">
                                <i class="fas fa-calendar-alt me-2"></i>View Appointments
                            </a>
                            <a href="#" class="nav-link" data-target="my-schedule">
                                <i class="fas fa-calendar-alt me-2"></i>My Schedule
                            </a>
                            <a href="#" class="nav-link" data-target="appointment-history">
                                <i class="fas fa-calendar-alt me-2"></i>Appointment History
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </div>