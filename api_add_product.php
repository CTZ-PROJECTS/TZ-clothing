<?php
header('Content-Type: application/json');
include 'db_connect.php';

$name = $_POST['name'];
$category = $_POST['category'];
$price = $_POST['price'];
$stock = $_POST['stock'];
$sizes = $_POST['sizes'] ?: 'S,M,L,XL';

$image_url = null;
if(isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
    $uploadDir = 'uploads/';
    if(!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
    $filename = time() . '_' . basename($_FILES['image']['name']);
    $targetFile = $uploadDir . $filename;
    if(move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
        $image_url = '/' . $targetFile;
    }
}

$stmt = $conn->prepare("INSERT INTO products (name, category, price, stock, sizes, image_url) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssdiss", $name, $category, $price, $stock, $sizes, $image_url);

if($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $conn->error]);
}
?>