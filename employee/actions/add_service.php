<?php
session_start();
include '../../db_conn.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $category = $duration = $description = $image = null;
    $price = 0.0;
    $success = false;
    
    try {
        $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
        $category = filter_input(INPUT_POST, 'category', FILTER_SANITIZE_STRING);
        $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
        $duration = filter_input(INPUT_POST, 'duration', FILTER_SANITIZE_STRING);
        $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);
        
        if (empty($name) || empty($category) || $price === false || empty($duration)) {
            throw new Exception("Required fields are missing or invalid");
        }

        $conn->begin_transaction();

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/services/';
            
            if (!file_exists($uploadDir)) {
                if (!mkdir($uploadDir, 0777, true)) {
                    throw new Exception("Failed to create upload directory");
                }
            }
            
            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $extension;
            $uploadFile = $uploadDir . $filename;
            
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            $fileType = $_FILES['image']['type'];
            
            if (!in_array($fileType, $allowedTypes)) {
                throw new Exception("Invalid file type. Only JPG, PNG, and GIF are allowed!");
            }

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
                throw new Exception("Failed to upload image");
            }
            
            $image = $filename;
        }

        $stmt = $conn->prepare("INSERT INTO services 
                              (name, category, price, duration, description, image) 
                              VALUES (?, ?, ?, ?, ?, ?)");
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        
        $stmt->bind_param("ssdsss", $name, $category, $price, $duration, $description, $image);
        
        if (!$stmt->execute()) {
            throw new Exception("Execute failed: " . $stmt->error);
        }

        $conn->commit();
        $success = true;
        
        $_SESSION['alert_message'] = "Service '{$name}' added successfully!";
        
    } catch (Exception $e) {
        if (isset($conn) && $conn instanceof mysqli) {
            $conn->rollback();
        }
        

        if (isset($uploadFile) && file_exists($uploadFile)) {
            unlink($uploadFile);
        }
        
        $_SESSION['alert_message'] = "Error adding service!";
        
        error_log("Service addition error: " . $e->getMessage());
    } finally {
        if (isset($stmt)) {
            $stmt->close();
        }

        header("Location: ../index.php?redirect_to=manage_services");
        exit();
    }
}
?>