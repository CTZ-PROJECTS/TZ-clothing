<?php
header('Content-Type: application/json');
include 'db_connect.php';

$user_id = $_GET['user_id'];

$stmt = $conn->prepare("SELECT * FROM inbox WHERE user_id = ? ORDER BY date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$messages = [];
while($row = $result->fetch_assoc()) {
    $messages[] = $row;
}
echo json_encode(['inbox' => $messages]);
?>