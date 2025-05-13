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

    $conn->begin_transaction(); 

    try {
        $query = "UPDATE employees SET 
                  full_name = '$full_name', 
                  role = '$role', 
                  contact = '$contact', 
                  status = '$status' 
                  WHERE id = $id";

        if (!$conn->query($query)) {
            throw new Exception("Update failed: " . $conn->error);
        }

        $conn->commit();
        $_SESSION['alert_message'] = "Employee '{$full_name}' updated successfully!";
    } catch (Exception $e) {
        $conn->rollback(); 
        $_SESSION['alert_message'] = "Failed to edit employee. Error: " . $e->getMessage();
    }

    $conn->close();
    header("Location: ../index.php");
    exit();
}
?>
