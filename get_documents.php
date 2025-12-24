<?php
// FILE: api/get_documents.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php'; 

try {
    
   // Dòng 9: SAU KHI SỬA ĐỔI
$sql = "SELECT id, title, description, file_url, category, thumb_url, created_at, view_count, download_count
        FROM documents
        ORDER BY created_at DESC";
            
    $stmt = $conn->prepare($sql);
    
    // Kiểm tra lỗi chuẩn bị
    if (!$stmt) {
        throw new Exception("Lỗi Prepare: " . $conn->error);
    }
    
    $stmt->execute();
    
    // === CÁCH LẤY DỮ LIỆU CHUẨN TRONG MYSQLI ===
    $result = $stmt->get_result(); // Lấy đối tượng kết quả
    $rows = $result->fetch_all(MYSQLI_ASSOC); // Lấy tất cả hàng
    // ===========================================
    
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'data' => $rows,
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
    ], JSON_UNESCAPED_UNICODE);
}
?>