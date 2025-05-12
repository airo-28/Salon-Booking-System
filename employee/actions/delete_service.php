<?php
session_start();
include '../../db_conn.php';

// Verify authentication
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service_id = filter_input(INPUT_POST, 'service_id', FILTER_VALIDATE_INT);
    
    if ($service_id) {
        // Fetch service details (for image and confirmation message)
        $stmt = $conn->prepare("SELECT name, image FROM services WHERE id = ?");
        $stmt->bind_param("i", $service_id);
        $stmt->execute();
        $stmt->bind_result($name, $image);
        $stmt->fetch();
        $stmt->close();
        
        // Delete service from database
        $deleteStmt = $conn->prepare("DELETE FROM services WHERE id = ?");
        $deleteStmt->bind_param("i", $service_id);
        
        if ($deleteStmt->execute()) {
            // Delete associated image if exists
            if ($image && file_exists("../uploads/services/" . $image)) {
                unlink("../uploads/services/" . $image);
            }
            
            $_SESSION['service_message'] = "Service '$name' deleted successfully!";
        } else {
            $_SESSION['service_message'] = "Failed to delete service. Please try again.";
        }
        
        $deleteStmt->close();
    } else {
        $_SESSION['service_message'] = "Invalid service ID.";
    }
    
    header("Location: ../index.php?redirect_to=manage_services");
    exit();
}
?>