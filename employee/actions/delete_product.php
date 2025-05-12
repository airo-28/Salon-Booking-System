<?php
session_start();
include '../../db_conn.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    
    if ($product_id) {
        // Start transaction
        $conn->begin_transaction();
        
        try {
            // First delete from service_products
            $conn->query("DELETE FROM service_products WHERE product_id = $product_id");
            
            // Then delete restocks
            $conn->query("DELETE FROM restocks WHERE product_id = $product_id");
            
            // Finally delete the product
            $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
            $stmt->bind_param("i", $product_id);
            $stmt->execute();
            
            $conn->commit();
           $_SESSION['alert_message'] = "Product '{$name}' deleted successfully!";
        } catch (Exception $e) {
            $conn->rollback();
            $_SESSION['error'] = "Error deleting product: " . $e->getMessage();
        }
    } else {
        $_SESSION['error'] = "Invalid product ID!";
    }
    
     header("Location: ../index.php?redirect_to=manage_inventory");
    exit();
}
?>