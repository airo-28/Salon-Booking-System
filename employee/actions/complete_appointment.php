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
            // 1. Get service details
            $stmt = $conn->prepare("SELECT service_name FROM bookings WHERE id = ? AND status = 'Approved'");
            $stmt->bind_param("i", $booking_id);
            $stmt->execute();
            $stmt->bind_result($service_name);
            if (!$stmt->fetch()) throw new Exception("Invalid booking");
            $stmt->close();
            
            // 2. Deduct products
            $stmt = $conn->prepare("UPDATE products p
                                  JOIN service_products sp ON p.id = sp.product_id
                                  JOIN services s ON sp.service_id = s.id
                                  SET p.stock = p.stock - sp.quantity_used
                                  WHERE s.name = ? AND p.stock >= sp.quantity_used");
            $stmt->bind_param("s", $service_name);
            $stmt->execute();
            $stmt->close();
            
            // 3. Mark as completed
            $stmt = $conn->prepare("UPDATE bookings SET status = 'Completed', completed_at = NOW() WHERE id = ?");
            $stmt->bind_param("i", $booking_id);
            $stmt->execute();
            $stmt->close();
            
            $conn->commit();
            $_SESSION['alert_message'] = "Appointment completed successfully!";
        } catch (Exception $e) {
            $conn->rollback();
            $_SESSION['error'] = "Error: " . $e->getMessage();
        }
    } else {
        $_SESSION['error'] = "Invalid booking ID";
    }
    
    header("Location: ../index.php?redirect_to=view_appointments");
    exit();
}
?>