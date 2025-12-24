<?php
// FILE: api/add_document.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php'; 

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method Not Allowed']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);


$title = $data['title'] ?? null;
$description = $data['description'] ?? null;
$category = $data['category'] ?? null;
$file_url = $data['file_url'] ?? null;
$thumb_url = isset($data['thumb_url']) ? $data['thumb_url'] : null; 
if (empty($title) || empty($file_url)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Thiếu tiêu đề hoặc File URL.']);
    exit;
}

try {
    // Dòng 27: SAU KHI SỬA ĐỔI
$sql = "INSERT INTO documents (title, description, file_url, category, thumb_url) 
        VALUES (?, ?, ?, ?, ?)";
            
$stmt = $conn->prepare($sql);

    if (!$stmt) {
        throw new Exception("Lỗi Prepare: " . $conn->error);
    }
    
    // Bind các tham số: (string, string, string, string)
$stmt->bind_param("sssss", $title, $description, $file_url, $category, $thumb_url);    
$stmt->execute();
    
    if ($stmt->affected_rows === 0) {
        throw new Exception("Thêm mới thất bại.");
    }
    
    $new_id = $conn->insert_id;
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'message' => 'Thêm mới tài liệu thành công ID: ' . $new_id,
        'id' => $new_id
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
?>