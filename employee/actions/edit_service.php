<?php
session_start();
include '../../db_conn.php';


// Verify authentication and authorization
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service_id = filter_input(INPUT_POST, 'service_id', FILTER_VALIDATE_INT);
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $category = filter_input(INPUT_POST, 'category', FILTER_SANITIZE_STRING);
    $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
    $duration = filter_input(INPUT_POST, 'duration', FILTER_SANITIZE_STRING);
    $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);
    
    // Handle file upload
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/services/';
        $uploadFile = $uploadDir . basename($_FILES['image']['name']);
        
        // Validate file type
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($_FILES['image']['type'], $allowedTypes)) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
                $image = basename($_FILES['image']['name']);
            }
        }
    }
    
    // Update service in database
    $stmt = $conn->prepare("UPDATE services SET 
                            name = ?, 
                            category = ?, 
                            price = ?, 
                            duration = ?, 
                            description = ?" . 
                            ($image ? ", image = ?" : "") . " 
                            WHERE id = ?");
    
    if ($image) {
        $stmt->bind_param("ssdsssi", $name, $category, $price, $duration, $description, $image, $service_id);
    } else {
        $stmt->bind_param("ssdssi", $name, $category, $price, $duration, $description, $service_id);
    }
    
    if ($stmt->execute()) {
    // Store alert-style message in session
    $_SESSION['alert_message'] = "Service '{$name}' updated successfully!";
    } else {
        $_SESSION['alert_message'] = "Error updating service!";
    }

header("Location: ../index.php?redirect_to=manage_services");
exit();
}
?>