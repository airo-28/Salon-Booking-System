<?php
session_start();
include '../../db_conn.php';

// Verify authentication
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $category = filter_input(INPUT_POST, 'category', FILTER_SANITIZE_STRING);
    $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
    $duration = filter_input(INPUT_POST, 'duration', FILTER_SANITIZE_STRING);
    $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);
    
    // Handle file upload
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/services/';
        
        // Create directory if it doesn't exist
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        // Generate unique filename
        $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $extension;
        $uploadFile = $uploadDir . $filename;
        
        // Validate file type
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($_FILES['image']['type'], $allowedTypes)) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
                $image = $filename;
            } else {
                $_SESSION['error'] = "Failed to upload image!";
                header("Location: ../manage_services.php");
                exit();
            }
        } else {
            $_SESSION['error'] = "Invalid file type. Only JPG, PNG, and GIF are allowed!";
            header("Location: ../manage_services.php");
            exit();
        }
    }
    
    // Insert into database
    $stmt = $conn->prepare("INSERT INTO services 
                          (name, category, price, duration, description, image) 
                          VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdsss", $name, $category, $price, $duration, $description, $image);
    
    if ($stmt->execute()) {
    // Store alert-style message in session
    $_SESSION['alert_message'] = "Service '{$name}' added successfully!";
    } else {
        $_SESSION['alert_message'] = "Error updating service!";
    }

header("Location: ../index.php?redirect_to=manage_services");
exit();
}
?>