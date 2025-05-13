<?php
session_start();
include '../../db_conn.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

if (isset($_GET['id'])) {
    $booking_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    $employee_id = $_SESSION['user_id'];

    if ($booking_id) {
        $conn->begin_transaction();

        try {
            $stmt = $conn->prepare("SELECT service_name, service_price, customer_name FROM bookings WHERE id = ?");
            $stmt->bind_param("i", $booking_id);
            $stmt->execute();
            $stmt->bind_result($serviceName, $servicePrice, $customerName);
            $stmt->fetch();
            $stmt->close();

            $stmt = $conn->prepare("UPDATE bookings SET status = 'Approved', employee_id = ? WHERE id = ?");
            $stmt->bind_param("ii", $employee_id, $booking_id);

            if ($stmt->execute()) {
                $conn->commit(); 
                $_SESSION['alert_message'] = "Booking approved for {$customerName} - {$serviceName} (₱{$servicePrice})";
                header("Location: ../index.php?redirect_to=manage_bookings");
                exit();
            } else {
                throw new Exception("Approval update failed");
            }
        } catch (Exception $e) {
            $conn->rollback(); 
            $_SESSION['alert_message'] = "Failed to approve booking.";
        }
    }
}
header("Location: ../manage_bookings.php");
exit();
?>
