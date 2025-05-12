<?php
session_start();
include '../../db_conn.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_employee'])) {
    $id = intval($_POST['employee_id']);
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $role = $conn->real_escape_string($_POST['role']);
    $contact = $conn->real_escape_string($_POST['contact']);
    $status = $conn->real_escape_string($_POST['status']);
    
    $query = "UPDATE employees SET 
              full_name = '$full_name', 
              role = '$role', 
              contact = '$contact', 
              status = '$status' 
              WHERE id = $id";
    
    if ($conn->query($query)) {
        $_SESSION['alert_message'] = "Employee '{$full_name}' updated successfully!";
    } else {
        $_SESSION['service_message'] = "Failed to edit employee. Please try again.";
    }
    $conn->close();
    header("Location: ../admin.php");
    exit();
}
?>