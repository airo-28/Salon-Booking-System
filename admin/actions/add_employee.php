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

    $conn->begin_transaction();

    try {
        $query = "INSERT INTO employees (full_name, role, contact, username, password) 
                  VALUES ('$full_name', '$role', '$contact', '$username', '$password')";

        if (!$conn->query($query)) {
            throw new Exception("Insert failed: " . $conn->error);
        }

        $conn->commit(); 
        $_SESSION['alert_message'] = "Employee '{$full_name}' added successfully!";
    } catch (Exception $e) {
        $conn->rollback(); 
        $_SESSION['alert_message'] = "Failed to add employee. Error: " . $e->getMessage();
    }

    $conn->close();
    header("Location: ../index.php");
    exit();
}
?>
