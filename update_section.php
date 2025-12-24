// File: api/update_section.php
<?php
header('Content-Type: application/json; charset=utf-8');
// Giả định file db.php nằm ở vị trí ../includes/db.php so với file API này
require_once('../includes/db.php'); 

// Chỉ cho phép phương thức POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
    exit();
}

// Lấy dữ liệu từ POST
$section_id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$title = isset($_POST['title']) ? $_POST['title'] : '';
$content = isset($_POST['content']) ? $_POST['content'] : '';
$image_url = isset($_POST['image_url']) ? $_POST['image_url'] : NULL;
// Có thể thêm các trường khác như sort_order, parent_id nếu cần

if ($section_id <= 0 || !$title || !$content) {
    echo json_encode(["status" => "error", "message" => "Missing required fields (id, title, content)."]);
    exit();
}

// Chuẩn bị SQL UPDATE
// Cập nhật title, content và image_url
$sql = "UPDATE province_sections 
        SET title = ?, content = ?, image_url = ?
        WHERE id = ?";
$stmt = $conn->prepare($sql);

// Sử dụng bind_param: sssi (string, string, string/NULL, integer)
$stmt->bind_param("sssi", 
    $title, 
    $content, 
    $image_url,
    $section_id
);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(["status" => "success", "message" => "Cập nhật Section ID: {$section_id} thành công!"]);
    } else {
        echo json_encode(["status" => "success", "message" => "Không có dữ liệu nào được thay đổi cho Section ID: {$section_id}.", "data_changed" => false]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Lỗi thực thi SQL: " . $conn->error]);
}

$stmt->close();
$conn->close();
?>