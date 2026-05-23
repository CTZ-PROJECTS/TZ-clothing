<?php
header('Content-Type: application/json');
include 'db_connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'];
$status = $data['status'];
$message = $data['message'];

// Update order status
$stmt = $conn->prepare("UPDATE orders SET status = ?, admin_message = ? WHERE id = ?");
$stmt->bind_param("ssi", $status, $message, $id);
$stmt->execute();

// Get user_id from order
$userQuery = $conn->prepare("SELECT user_id FROM orders WHERE id = ?");
$userQuery->bind_param("i", $id);
$userQuery->execute();
$userResult = $userQuery->get_result();
$userRow = $userResult->fetch_assoc();
$userId = $userRow['user_id'];

// Insert into inbox
$inboxStmt = $conn->prepare("INSERT INTO inbox (user_id, order_id, message, status) VALUES (?, ?, ?, ?)");
$inboxStmt->bind_param("iiss", $userId, $id, $message, $status);
$inboxStmt->execute();

echo json_encode(['success' => true]);
?>