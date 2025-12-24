<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once('../includes/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(["status" => "error", "message" => "Quyền truy cập bị từ chối!"]);
    exit();
}

$province_id = (int)($_POST['province_id'] ?? 0);
$title = $_POST['title'] ?? '';
$content = $_POST['content'] ?? '';
$type = $_POST['type'] ?? 'di_tich'; // Mặc định là di tích
$image_url = $_POST['image_url'] ?? NULL;
$category = $_POST['category'] ?? NULL;

if ($province_id <= 0 || !$title || !$content) {
    echo json_encode(["status" => "error", "message" => "Thiếu thông tin bắt buộc."]);
    exit();
}

$sql = "INSERT INTO historical_sites (province_id, title, content, image_url, type, category) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("isssss", $province_id, $title, $content, $image_url, $type, $category);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Thêm mới thành công!"]);
} else {
    echo json_encode(["status" => "error", "message" => $conn->error]);
}
?>