<?php
session_start();
include '../db_conn.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit();
}

$service_name = filter_input(INPUT_GET, 'service_name', FILTER_SANITIZE_STRING);

if ($service_name) {
    $stmt = $conn->prepare("SELECT p.name, sp.quantity_used, p.unit 
                          FROM service_products sp
                          JOIN products p ON sp.product_id = p.id
                          JOIN services s ON sp.service_id = s.id
                          WHERE s.name = ?");
    $stmt->bind_param("s", $service_name);
    $stmt->execute();
    $result = $stmt->get_result();
    
    echo json_encode($result->fetch_all(MYSQLI_ASSOC));
} else {
    echo json_encode([]);
}
?>