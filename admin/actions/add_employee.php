<?php
session_start();
include '../../db_conn.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_employee'])) {
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $role = $conn->real_escape_string($_POST['role']);
    $contact = $conn->real_escape_string($_POST['contact']);
    $username = $conn->real_escape_string($_POST['username']);
    $password = password_hash($conn->real_escape_string($_POST['password']), PASSWORD_DEFAULT);
    
    $query = "INSERT INTO employees (full_name, role, contact, username, password) 
              VALUES ('$full_name', '$role', '$contact', '$username', '$password')";
    
    if ($conn->query($query)) {
        $_SESSION['alert_message'] = "Employee '{$full_name}' added successfully!";
    } else {
        $_SESSION['service_message'] = "Failed to add employee. Please try again.";
    }
    $conn->close();
    header("Location: ../admin.php");
    exit();
}
?>