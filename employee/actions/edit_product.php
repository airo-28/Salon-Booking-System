<?php
session_start();
include '../../db_conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $category = filter_input(INPUT_POST, 'category', FILTER_SANITIZE_STRING);
    $stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);
    $reorder_level = filter_input(INPUT_POST, 'reorder_level', FILTER_VALIDATE_INT);
    $unit = filter_input(INPUT_POST, 'unit', FILTER_SANITIZE_STRING);
    $supplier_id = filter_input(INPUT_POST, 'supplier_id', FILTER_VALIDATE_INT);

    if ($product_id && $name && $stock !== false) {
        $conn->begin_transaction();

        try {
            $stmt = $conn->prepare("UPDATE products SET 
                name = ?, 
                category = ?, 
                stock = ?, 
                reorder_level = ?, 
                unit = ?, 
                supplier_id = ? 
                WHERE id = ?");
            
            $stmt->bind_param("ssiisii", 
                $name, 
                $category, 
                $stock, 
                $reorder_level, 
                $unit, 
                $supplier_id,
                $product_id);

            if ($stmt->execute()) {
                $conn->commit();
                $_SESSION['alert_message'] = "Product updated successfully!";
            } else {
                throw new Exception("Execute failed: " . $stmt->error);
            }
        } catch (Exception $e) {
            $conn->rollback();
            $_SESSION['alert_message'] = "Error updating product: " . $e->getMessage();
        }
    } else {
        $_SESSION['alert_message'] = "Invalid input data";
    }

    header("Location: ../index.php?page=manage-inventory");
    exit();
}
?>
