<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']) {
    $_SESSION['is_employee'] = 0; // Force admin-only role
}

// For admin-specific pages
if (isset($admin_only)) {
    if (!isset($_SESSION['is_admin'])) {
        header("Location: ../unauthorized.php");
        exit();
    }
}

// For employee-specific pages
if (isset($employee_only)) {
    if (!isset($_SESSION['is_employee'])) {
        header("Location: ../unauthorized.php");
        exit();
    }
}
?>