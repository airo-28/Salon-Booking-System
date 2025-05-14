<?php
session_start();
include '../../db_conn.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1]
    ]);
    $supplier_id = filter_input(INPUT_POST, 'supplier_id', FILTER_VALIDATE_INT);
    $restocked_by = $_SESSION['user_id'];

    if (!$product_id || !$quantity) {
        $_SESSION['error'] = "Invalid input data! Please provide valid product and quantity.";
        header("Location: ../manage_inventory.php");
        exit();
    }

    $conn->begin_transaction();
    
    try {
        $check_stmt = $conn->prepare("SELECT id FROM products WHERE id = ?");
        $check_stmt->bind_param("i", $product_id);
        $check_stmt->execute();
        $check_stmt->store_result();
        
        if ($check_stmt->num_rows === 0) {
            throw new Exception("Product not found!");
        }
        $check_stmt->close();

        $update_stmt = $conn->prepare("UPDATE products 
                                     SET stock = stock + ?, 
                                     last_restocked_at = NOW() 
                                     WHERE id = ?");
        $update_stmt->bind_param("ii", $quantity, $product_id);
        $update_stmt->execute();
        
        if ($update_stmt->affected_rows === 0) {
            throw new Exception("Failed to update product stock.");
        }
        $update_stmt->close();

        $insert_stmt = $conn->prepare("INSERT INTO restocks 
                                     (product_id, quantity, supplier_id, restocked_by) 
                                     VALUES (?, ?, ?, ?)");
        $insert_stmt->bind_param("iiii", $product_id, $quantity, $supplier_id, $restocked_by);
        $insert_stmt->execute();
        
        $conn->commit();
        $_SESSION['alert_message'] = "Product restocked successfully!";
    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['error'] = "Error restocking product: " . $e->getMessage();
    }
    
    header("Location: ../index.php?redirect_to=manage_inventory");
    exit();
}
?>