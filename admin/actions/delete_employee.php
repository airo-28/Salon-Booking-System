<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../../db_conn.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Check for POST request instead of GET
if (isset($_POST['employee_id'])) {
    $employee_id = $_POST['employee_id'];

    $conn->begin_transaction();

    try {
        // First check if employee exists
        $check_query = "SELECT id FROM employees WHERE id = ?";
        $stmt = $conn->prepare($check_query);
        $stmt->bind_param("i", $employee_id);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows === 0) {
            throw new Exception("Employee not found!");
        }
        $stmt->close();

        // Then delete
        $delete_query = "DELETE FROM employees WHERE id = ?";
        $stmt = $conn->prepare($delete_query);
        $stmt->bind_param("i", $employee_id);

        if ($stmt->execute()) {
            $conn->commit();
            $_SESSION['alert_message'] = "Employee deleted successfully!";
        } else {
            throw new Exception("Error deleting employee: " . $conn->error);
        }

        $stmt->close();
    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['alert_message'] = $e->getMessage();
    }
} else {
    $_SESSION['alert_message'] = "Invalid employee ID!";
}

$conn->close();

// Redirect back to manage_employees.php instead of index.php
header("Location: ../index.php");
exit();
?>