<?php
header('Content-Type: application/json');
include 'db_connect.php';

$sql = "SELECT orders.*, users.username FROM orders 
        LEFT JOIN users ON orders.user_id = users.id 
        ORDER BY orders.id DESC";
$result = $conn->query($sql);

$orders = [];
while($row = $result->fetch_assoc()) {
    $orders[] = $row;
}
echo json_encode($orders);
?>