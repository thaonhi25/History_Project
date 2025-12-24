<?php
// FILE: api/track_download.php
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
    echo json_encode(['success' => false, 'error' => 'Missing document ID.']);
    exit;
}

try {
    // Tăng download_count lên 1
    $sql = "UPDATE documents SET download_count = download_count + 1 WHERE id = ?";
            
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception("Lỗi Prepare: " . $conn->error);
    }
    
    $stmt->bind_param("i", $doc_id);
    $stmt->execute();
    $stmt->close();
    
    echo json_encode(['success' => true, 'message' => 'Download tracked'], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
?>