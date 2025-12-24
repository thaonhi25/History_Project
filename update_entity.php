<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once('../includes/db.php'); 

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(["status" => "error", "message" => "Quyền truy cập bị từ chối!"]);
    exit();
}

$entity_id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$title = $_POST['title'] ?? '';
$content = $_POST['content'] ?? '';
$image_url = $_POST['image_url'] ?? NULL;
$category = $_POST['category'] ?? NULL;

if ($entity_id <= 0 || !$title || !$content) {
    echo json_encode(["status" => "error", "message" => "Vui lòng điền đủ thông tin."]);
    exit();
}

$sql = "UPDATE historical_sites SET title = ?, content = ?, image_url = ?, category = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssi", $title, $content, $image_url, $category, $entity_id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Cập nhật thành công!"]);
} else {
    echo json_encode(["status" => "error", "message" => "Lỗi SQL: " . $conn->error]);
}
?>