<?php
session_start();
include '../../db_conn.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service_id = $name = $category = $duration = $description = $old_image = null;
    $price = 0.0;
    $new_image = null;
    $success = false;
    
    try {
        $service_id = filter_input(INPUT_POST, 'service_id', FILTER_VALIDATE_INT);
        $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
        $category = filter_input(INPUT_POST, 'category', FILTER_SANITIZE_STRING);
        $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
        $duration = filter_input(INPUT_POST, 'duration', FILTER_SANITIZE_STRING);
        $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);
        
        if (!$service_id || empty($name) || empty($category) || $price === false || empty($duration)) {
            throw new Exception("Invalid or missing required fields");
        }

        $conn->begin_transaction();

        $stmt = $conn->prepare("SELECT image FROM services WHERE id = ?");
        $stmt->bind_param("i", $service_id);
        $stmt->execute();
        $stmt->bind_result($old_image);
        $stmt->fetch();
        $stmt->close();

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/services/';
            
            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $extension;
            $uploadFile = $uploadDir . $filename;
            
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            $fileType = $_FILES['image']['type'];
            
            if (!in_array($fileType, $allowedTypes)) {
                throw new Exception("Invalid file type. Only JPG, PNG, and GIF are allowed!");
            }

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
                throw new Exception("Failed to upload new image");
            }
            
            $new_image = $filename;
        }

        $query = "UPDATE services SET 
                 name = ?, 
                 category = ?, 
                 price = ?, 
                 duration = ?, 
                 description = ?" . 
                 ($new_image ? ", image = ?" : "") . " 
                 WHERE id = ?";
        
        $stmt = $conn->prepare($query);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        
        if ($new_image) {
            $stmt->bind_param("ssdsssi", $name, $category, $price, $duration, $description, $new_image, $service_id);
        } else {
            $stmt->bind_param("ssdssi", $name, $category, $price, $duration, $description, $service_id);
        }
        
        if (!$stmt->execute()) {
            throw new Exception("Execute failed: " . $stmt->error);
        }

        if ($new_image && $old_image && file_exists("../uploads/services/" . $old_image)) {
            if (!unlink("../uploads/services/" . $old_image)) {
                throw new Exception("Failed to delete old image");
            }
        }

        $conn->commit();
        $success = true;
        
        $_SESSION['alert_message'] = "Service '{$name}' updated successfully!";
        
    } catch (Exception $e) {
        if (isset($conn) && $conn instanceof mysqli) {
            $conn->rollback();
        }

        if (isset($uploadFile) && file_exists($uploadFile)) {
            unlink($uploadFile);
        }
        
        $_SESSION['alert_message'] = "Error updating service!";
        
        error_log("Service update error: " . $e->getMessage());
    } finally {
        if (isset($stmt)) {
            $stmt->close();
        }
        
        header("Location: ../index.php?redirect_to=manage_services");
        exit();
    }
}
?> 