<?php
session_start();
include '../../db_conn.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = filter_input(INPUT_POST, 'booking_id', FILTER_VALIDATE_INT);
    
    if ($booking_id) {
        $conn->begin_transaction();
        
        try {
            // Get service name and verify booking status
            $stmt = $conn->prepare("SELECT service_name FROM bookings WHERE id = ? AND status = 'Approved'");
            $stmt->bind_param("i", $booking_id);
            $stmt->execute();
            $stmt->bind_result($service_name);
            
            if (!$stmt->fetch()) {
                throw new Exception("Invalid booking or booking not in 'Approved' status");
            }
            $stmt->close();
            
            // First check if all products have sufficient stock
            $check_stmt = $conn->prepare("SELECT p.id, p.name, p.stock, sp.quantity_used, p.unit 
                                         FROM products p
                                         JOIN service_products sp ON p.id = sp.product_id
                                         JOIN services s ON sp.service_id = s.id
                                         WHERE s.name = ?");
            $check_stmt->bind_param("s", $service_name);
            $check_stmt->execute();
            $result = $check_stmt->get_result();
            
            $insufficient = [];
            $productsExist = false; // 1. Initialize products exist flag
            
            while ($row = $result->fetch_assoc()) {
                $productsExist = true; // 2. Mark that products exist
                if ($row['stock'] < $row['quantity_used']) {
                    $insufficient[] = "{$row['name']} (needs {$row['quantity_used']} {$row['unit']}, has {$row['stock']})";
                }
            }
            $check_stmt->close();
            
            if (!empty($insufficient)) {
                throw new Exception("Insufficient stock for: " . implode(', ', $insufficient));
            }
            
            // 3. Only update stocks if products exist for this service
            if ($productsExist) {
                // Update product stocks
                $update_stmt = $conn->prepare("UPDATE products p
                                 JOIN service_products sp ON p.id = sp.product_id
                                 JOIN services s ON sp.service_id = s.id
                                 JOIN bookings b ON b.service_name = s.name
                                 SET p.stock = p.stock - sp.quantity_used
                                 WHERE b.id = ?");
                $update_stmt->bind_param("i", $booking_id);
                $update_stmt->execute();
                
                if ($update_stmt->affected_rows === 0) {
                    throw new Exception("Failed to update product stocks");
                }
                $update_stmt->close();
            }
            
            // Mark booking as completed
            $stmt = $conn->prepare("UPDATE bookings SET status = 'Completed', completed_at = NOW() WHERE id = ?");
            $stmt->bind_param("i", $booking_id);
            $stmt->execute();
            
            if ($stmt->affected_rows === 0) {
                throw new Exception("Failed to update booking status");
            }
            $stmt->close();
            
            $conn->commit();
            $_SESSION['alert_message'] = "Appointment completed successfully!";
        } catch (Exception $e) {
            $conn->rollback();
            $_SESSION['alert_message'] = "Error: " . $e->getMessage();
        }
    } else {
        $_SESSION['alert_message'] = "Invalid booking ID";
    }
    
    header("Location: ../index.php?redirect_to=view_appointments");
    exit();
}
?>