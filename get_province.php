<?php
header('Content-Type: application/json; charset=utf-8');
require_once('../includes/db.php');

$province_svg_id = isset($_GET['id']) ? $_GET['id'] : '';

if ($province_svg_id) {
    // 1. Lấy thông tin chung của Tỉnh
    $sql_main = "SELECT * FROM provinces WHERE svg_id = ?";
    $stmt = $conn->prepare($sql_main);
    $stmt->bind_param("s", $province_svg_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $province = $result->fetch_assoc();

    if ($province) {
        $province_id = $province['id']; // Lấy ID để query bảng liên quan
$imgUrl = '';
    if (!empty($province['image_url'])) {
        // KIỂM TRA: image_url có thể đã là đường dẫn đầy đủ hoặc chỉ tên file
        if (strpos($province['image_url'], 'http') === 0) {
            $imgUrl = $province['image_url'];
        } else {
            $imgUrl = 'assets/images/' . $province['image_url'];
        }
    }
        // 2. Lấy các mục nội dung (Sections)
        $sql_sec = "SELECT id, parent_id, title, content, image_url
                    FROM province_sections 
                    WHERE province_id = ? 
                    ORDER BY sort_order ASC";
                    
        $stmt_sec = $conn->prepare($sql_sec);
        $stmt_sec->bind_param("i", $province_id);
        $stmt_sec->execute();
        $result_sec = $stmt_sec->get_result();

        $all_sections = [];
        while ($row = $result_sec->fetch_assoc()) {
            $all_sections[] = $row;
        }

        // 3. Xử lý phân cấp Sections (Gom con vào cha)
        $tree = [];
        foreach ($all_sections as $sec) {
            if ($sec['parent_id'] == NULL) {
                $sec['children'] = [];
                $tree[$sec['id']] = $sec;
            }
        }
        foreach ($all_sections as $sec) {
            if ($sec['parent_id'] != NULL) {
                if (isset($tree[$sec['parent_id']])) {
                    $tree[$sec['parent_id']]['children'][] = $sec;
                }
            }
        }
        $final_sections = array_values($tree);

        // --- 4. [MỚI] Lấy Nhân vật lịch sử từ bảng historical_sites ---
        $people = [];
        // Chỉ lấy những dòng có type là 'nhan_vat' và thuộc tỉnh này
        $sql_people = "SELECT id, title, content, image_url, category 
               FROM historical_sites 
               WHERE province_id = ? AND type = 'nhan_vat'";
        
        $stmt_people = $conn->prepare($sql_people);
        $stmt_people->bind_param("i", $province_id);
        $stmt_people->execute();
        $result_people = $stmt_people->get_result();

        while ($row = $result_people->fetch_assoc()) {
            // Xử lý đường dẫn ảnh nhân vật, đảm bảo trả về chuỗi rỗng nếu NULL
            $personImg = !empty($row['image_url']) ? 'assets/images/' . $row['image_url'] : '';

            $people[] = [
                // Thêm ID
              'id' => isset($row['id']) ? $row['id'] : null,
                
                'name' => $row['title'] ?? 'Unknown Name', 
                'description' => $row['content'] ?? '',
                // Tạo mô tả ngắn để hiển thị trên Card (cắt 80 ký tự)
                'short_desc' => mb_strimwidth(strip_tags($row['content'] ?? ''), 0, 80, "..."),
                'image_url' => $personImg,
                'category' => $row['category'] ?? 'Danh nhân'
            ];
        }
        // ---------------------------------------------------------------

        // Trả về JSON đầy đủ
        echo json_encode([
            "status" => "success",
            "data" => [
                "name" => $province['name'],
                "desc" => $province['description'],
                "image" => $imgUrl,
                "sections" => $final_sections, 
                "people" => $people            
            ]
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Không tìm thấy tỉnh"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Thiếu ID"]);
}
?>