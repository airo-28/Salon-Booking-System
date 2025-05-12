<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'auth_check.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$currentPage = basename($_SERVER['PHP_SELF']);
$activeClass = function($target) use ($currentPage) {
    return strpos($currentPage, $target) !== false ? 'active' : '';
};

var_dump($_SESSION);
?>

<div class="admin-wrapper">
    <div class="sidebar">
        <nav class="nav flex-column py-3">
            <a href="#" class="nav-link active" data-target="view-sales">
                <i class="fas fa-home me-2"></i>Home Page
            </a>
            <div class="accordion" id="featuresAccordion">
                <div class="accordion-item border-0">
                    <div id="featuresCollapse" class="accordion-collapse collapse show">
                        <div class="accordion-body p-0">
                            <a href="#" class="nav-link" data-target="manage-employees">
                                <i class="fas fa-users me-2"></i>Manage Employees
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
</div>