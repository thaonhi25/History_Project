<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php'; 

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method Not Allowed']);
    exit;
}

// Đọc dữ liệu JSON từ request body
$data = json_decode(file_get_contents("php://input"), true);

$doc_id = $data['doc_id'] ?? null;
$title = $data['title'] ?? null;
$description = $data['description'] ?? null;
$category = $data['category'] ?? null;
$file_url = $data['file_url'] ?? null;
$thumb_url = isset($data['thumb_url']) ? $data['thumb_url'] : null;
if (empty($doc_id) || empty($title) || empty($file_url)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Thiếu dữ liệu bắt buộc (ID, Tiêu đề, File URL).']);
    exit;
}

try {
  $sql = "UPDATE documents SET 
        title = ?, description = ?, file_url = ?, category = ?, thumb_url = ? 
        WHERE id = ?";
            
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception("Lỗi Prepare: " . $conn->error);
    }
    
    // Bind các tham số: (string, string, string, string, integer)
$stmt->bind_param("sssssi", $title, $description, $file_url, $category, $thumb_url, $doc_id);    
$stmt->execute();
    
    if ($stmt->affected_rows === 0 && $stmt->error) {
        throw new Exception("Cập nhật thất bại: " . $stmt->error);
    }
    
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'message' => 'Cập nhật tài liệu thành công ID: ' . $doc_id,
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
    ], JSON_UNESCAPED_UNICODE);
}
?>