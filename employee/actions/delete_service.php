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
    $success = false;
    
    try {
        if (!$service_id) {
            throw new Exception("Invalid service ID");
        }

        // Begin transaction
        $conn->begin_transaction();

        // Fetch service details (for image and confirmation message)
        $stmt = $conn->prepare("SELECT name, image FROM services WHERE id = ? FOR UPDATE");
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        
        $stmt->bind_param("i", $service_id);
        if (!$stmt->execute()) {
            throw new Exception("Execute failed: " . $stmt->error);
        }
        
        $stmt->bind_result($name, $image);
        if (!$stmt->fetch()) {
            throw new Exception("Service not found");
        }
        $stmt->close();

        // Delete service from database
        $deleteStmt = $conn->prepare("DELETE FROM services WHERE id = ?");
        if (!$deleteStmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        
        $deleteStmt->bind_param("i", $service_id);
        if (!$deleteStmt->execute()) {
            throw new Exception("Delete failed: " . $deleteStmt->error);
        }
        $deleteStmt->close();

        // Delete associated image if exists
        if ($image && file_exists("../uploads/services/" . $image)) {
            if (!unlink("../uploads/services/" . $image)) {
                throw new Exception("Failed to delete service image");
            }
        }

        // Commit transaction
        $conn->commit();
        $success = true;
        
        $_SESSION['service_message'] = "Service '$name' deleted successfully!";
        
    } catch (Exception $e) {
        // Rollback transaction
        if (isset($conn) && $conn instanceof mysqli) {
            $conn->rollback();
        }
        
        $_SESSION['service_message'] = "Failed to delete service. Please try again.";
        
        error_log("Service deletion error: " . $e->getMessage());
    } finally {
        // Close statements if they exist
        if (isset($stmt)) {
            $stmt->close();
        }
        if (isset($deleteStmt)) {
            $deleteStmt->close();
        }
        
        // Redirect back
        header("Location: ../index.php?redirect_to=manage_services");
        exit();
    }
}
?>