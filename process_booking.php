<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'db_conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $serviceName = htmlspecialchars(trim($_POST['service_name']));
    $servicePrice = htmlspecialchars(trim($_POST['service_price']));
    $customerName = htmlspecialchars(trim($_POST['name']));
    $customerEmail = htmlspecialchars(trim($_POST['email']));
    $customerPhone = htmlspecialchars(trim($_POST['phone']));
    $appointmentDate = $_POST['date'];
    $appointmentTime = $_POST['time'];

    $stmt = $conn->prepare("INSERT INTO bookings (
        service_name,
        service_price,
        customer_name,
        customer_email,
        customer_phone,
        appointment_date,
        appointment_time
    ) VALUES (?, ?, ?, ?, ?, ?, ?)");

    if ($stmt) {
        $stmt->bind_param(
            "sssssss",
            $serviceName,
            $servicePrice,
            $customerName,
            $customerEmail,
            $customerPhone,
            $appointmentDate,
            $appointmentTime
        );

        if ($stmt->execute()) {
            // ✅ Redirect with booking info in URL for modal
            header("Location: booking.php?status=success&service=" . urlencode($serviceName) . "&price=" . urlencode($servicePrice));
            exit();
        } else {
            echo "Error executing statement: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Failed to prepare statement: " . $conn->error;
    }

    $conn->close();
} else {
    header("Location: index.php");
    exit();
}
?>
