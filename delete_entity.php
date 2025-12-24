<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once('../includes/db.php');

// Kiểm tra quyền Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(["status" => "error", "message" => "Quyền truy cập bị từ chối!"]);
    exit();
}

$entity_id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($entity_id > 0) {
    $stmt = $conn->prepare("DELETE FROM historical_sites WHERE id = ?");
    $stmt->bind_param("i", $entity_id);
    
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Xóa thành công!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Lỗi: " . $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "ID không hợp lệ."]);
}
?>