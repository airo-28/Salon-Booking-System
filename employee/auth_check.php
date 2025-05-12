<?php
// auth_check.php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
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