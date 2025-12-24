// File: api/update_province_data.php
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
$province_svg_id = isset($_POST['svg_id']) ? $_POST['svg_id'] : '';
$name = isset($_POST['name']) ? $_POST['name'] : '';
$description = isset($_POST['description']) ? $_POST['description'] : '';
$image_url = isset($_POST['image_url']) ? $_POST['image_url'] : '';
$section_1_title = isset($_POST['section_1_title']) ? $_POST['section_1_title'] : '';
$section_1_content = isset($_POST['section_1_content']) ? $_POST['section_1_content'] : '';

if (!$province_svg_id) {
    echo json_encode(["status" => "error", "message" => "Missing province ID (svg_id)."]);
    exit();
}

try {
    // Bắt đầu transaction
    $conn->begin_transaction();

    // 1. Cập nhật thông tin chính của Tỉnh
    $sql_province = "UPDATE provinces SET name = ?, description = ?, image_url = ? WHERE svg_id = ?";
    $stmt_province = $conn->prepare($sql_province);
    // Sử dụng bind_param với kiểu dữ liệu 'ssms' (string, string, mediumtext, string) - giả định image_url có thể dài
    // Thực tế: image_url thường là string, tôi sẽ dùng 'ssss'
    $stmt_province->bind_param("ssss", $name, $description, $image_url, $province_svg_id);
    $stmt_province->execute();
    
    // Lấy province_id để cập nhật section
    $sql_get_id = "SELECT id FROM provinces WHERE svg_id = ?";
    $stmt_get_id = $conn->prepare($sql_get_id);
    $stmt_get_id->bind_param("s", $province_svg_id);
    $stmt_get_id->execute();
    $result_id = $stmt_get_id->get_result();
    $province = $result_id->fetch_assoc();
    $province_id = $province['id'];

    // 2. Cập nhật Section đầu tiên (Giả định là section có sort_order thấp nhất hoặc ID cụ thể)
    // Giả định Section 1 là section có parent_id = NULL và sort_order = 1
    $sql_section = "UPDATE province_sections 
                    SET title = ?, content = ? 
                    WHERE province_id = ? AND parent_id IS NULL AND sort_order = 1";
    $stmt_section = $conn->prepare($sql_section);
    // Sử dụng bind_param với kiểu dữ liệu 'ssi' (string, string, integer)
    $stmt_section->bind_param("ssi", $section_1_title, $section_1_content, $province_id);
    $stmt_section->execute();
    
    // Commit transaction
    $conn->commit();
    
    echo json_encode(["status" => "success", "message" => "Cập nhật thông tin tỉnh thành công!"]);

} catch (Exception $e) {
    // Rollback nếu có lỗi
    $conn->rollback();
    error_log("Lỗi cập nhật tỉnh: " . $e->getMessage());
    echo json_encode(["status" => "error", "message" => "Cập nhật thất bại: " . $e->getMessage()]);
}

$conn->close();
?>