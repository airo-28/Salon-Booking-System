<?php
session_start();
include '../../db_conn.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $category = $unit = '';
    $stock = $reorder_level = $supplier_id = 0;
    
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $category = filter_input(INPUT_POST, 'category', FILTER_SANITIZE_STRING);
    $stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);
    $reorder_level = filter_input(INPUT_POST, 'reorder_level', FILTER_VALIDATE_INT);
    $unit = filter_input(INPUT_POST, 'unit', FILTER_SANITIZE_STRING);
    $supplier_id = filter_input(INPUT_POST, 'supplier_id', FILTER_VALIDATE_INT);

    $conn->begin_transaction();

    try {
        if (empty($name) || empty($category) || $stock === false || $reorder_level === false || empty($unit) || $supplier_id === false) {
            throw new Exception("Invalid input data");
        }

        $stmt = $conn->prepare("INSERT INTO products 
                              (name, category, stock, reorder_level, unit, supplier_id) 
                              VALUES (?, ?, ?, ?, ?, ?)");
        
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("ssiisi", $name, $category, $stock, $reorder_level, $unit, $supplier_id);
        
        if (!$stmt->execute()) {
            throw new Exception("Execute failed: " . $stmt->error);
        }

        $conn->commit();
        
        $_SESSION['alert_message'] = "Product '{$name}' added successfully!";
        
    } catch (Exception $e) {
        $conn->rollback();
        
        $_SESSION['error'] = "Error adding product: " . $conn->error;
        
        error_log("Product addition failed: " . $e->getMessage());
    } finally {
        if (isset($stmt)) {
            $stmt->close();
        }
        
        $conn->close();
        
        header("Location: ../index.php?redirect_to=manage_inventory");
        exit();
    }
}
?>