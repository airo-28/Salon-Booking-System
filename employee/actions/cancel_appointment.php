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
            // First verify the booking exists and isn't already cancelled/completed
            $check_stmt = $conn->prepare("SELECT status FROM bookings WHERE id = ?");
            $check_stmt->bind_param("i", $booking_id);
            $check_stmt->execute();
            $check_stmt->bind_result($status);
            
            if (!$check_stmt->fetch()) {
                throw new Exception("Booking not found");
            }
            
            if ($status === 'Cancelled') {
                throw new Exception("Booking is already cancelled");
            }
            
            if ($status === 'Completed') {
                throw new Exception("Cannot cancel a completed booking");
            }
            $check_stmt->close();
            
            // Cancel the booking
            $stmt = $conn->prepare("UPDATE bookings SET status = 'Cancelled' WHERE id = ?");
            $stmt->bind_param("i", $booking_id);

            if (!$stmt->execute()) {
                throw new Exception("Database error: " . $stmt->error);
            }
            
            if ($stmt->affected_rows === 0) {
                throw new Exception("No rows affected - booking may not exist");
            }
            
            $conn->commit();
            $_SESSION['alert_message'] = "Appointment cancelled successfully.";
        } catch (Exception $e) {
            $conn->rollback(); 
            $_SESSION['alert_message'] = "Failed to cancel appointment: " . $e->getMessage();
        }
    } else {
        $_SESSION['alert_message'] = "Invalid booking ID";
    }

    header("Location: ../index.php?redirect_to=view_appointments");
    exit();
}
?>