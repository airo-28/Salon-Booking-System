<?php
session_start();
include '../../db_conn.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

if (isset($_GET['id'])) {
    $booking_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if ($booking_id) {
        $conn->begin_transaction();

        try {
            $stmt = $conn->prepare("SELECT service_name, customer_name FROM bookings WHERE id = ?");
            $stmt->bind_param("i", $booking_id);
            $stmt->execute();
            $stmt->bind_result($serviceName, $customerName);
            $stmt->fetch();
            $stmt->close();

            $stmt = $conn->prepare("UPDATE bookings SET status = 'Rejected' WHERE id = ?");
            $stmt->bind_param("i", $booking_id);

            if ($stmt->execute()) {
                $conn->commit(); 
                $_SESSION['alert_message'] = "Booking rejected for {$customerName} - {$serviceName}";
                header("Location: ../index.php?redirect_to=manage_bookings");
                exit();
            } else {
                throw new Exception("Rejection update failed");
            }
        } catch (Exception $e) {
            $conn->rollback(); 
            $_SESSION['alert_message'] = "Failed to reject booking.";
        }
    }
}
header("Location: ../manage_bookings.php");
exit();
?>
