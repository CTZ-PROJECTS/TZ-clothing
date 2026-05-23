<?php
header('Content-Type: application/json');
include 'db_connect.php';

$data = json_decode(file_get_contents('php://input'), true);

$stmt = $conn->prepare("INSERT INTO orders (user_id, items, total, shipping_address, size, quantity) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("isdssi", $data['userId'], $data['items'], $data['total'], $data['shippingAddress'], $data['size'], $data['quantity']);

if($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
?>