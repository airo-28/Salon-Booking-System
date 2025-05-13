<?php
session_start();
include '../../db_conn.php';

if (!isset($_SESSION['user_id'])) {
    header("HTTP/1.1 401 Unauthorized");
    exit();
}

if (isset($_GET['service_name'])) {
    $service_name = $conn->real_escape_string($_GET['service_name']);
    
    $query = "SELECT p.name, sp.quantity_used, p.unit 
              FROM products p
              JOIN service_products sp ON p.id = sp.product_id
              JOIN services s ON sp.service_id = s.id
              WHERE s.name = '$service_name'";
    
    $result = $conn->query($query);
    $products = [];
    
    while ($row = $result->fetch_assoc()) {
        $products[] = [
            'name' => $row['name'],
            'quantity_used' => $row['quantity_used'],
            'unit' => $row['unit']
        ];
    }
    
    header('Content-Type: application/json');
    echo json_encode($products);
    exit();
}

header("HTTP/1.1 400 Bad Request");
echo json_encode([]);
?>