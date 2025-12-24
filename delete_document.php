<?php
// FILE: api/delete_document.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php'; 

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method Not Allowed']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$doc_id = $data['doc_id'] ?? null;

if (empty($doc_id)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Thiếu ID tài liệu cần xóa.']);
    exit;
}

try {
    $sql = "DELETE FROM documents WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception("Lỗi Prepare: " . $conn->error);
    }
    
    $stmt->bind_param("i", $doc_id); // "i" cho integer (ID)
    $stmt->execute();
    
    if ($stmt->affected_rows > 0) {
        $message = 'Đã xóa tài liệu thành công ID: ' . $doc_id;
        $success = true;
    } else {
        // Nếu không có dòng nào bị ảnh hưởng, có thể tài liệu đã bị xóa
        $message = 'Không tìm thấy tài liệu ID: ' . $doc_id . ' hoặc đã bị xóa trước đó.';
        $success = true; 
    }
    
    $stmt->close();
    
    echo json_encode([
        'success' => $success,
        'message' => $message,
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Lỗi server khi xóa: ' . $e->getMessage(),
    ], JSON_UNESCAPED_UNICODE);
}
?>