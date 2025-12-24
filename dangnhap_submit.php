<?php
// FILE: api/dangnhap_submit.php
session_start();
require_once "../includes/db.php";

header('Content-Type: application/json');
$response = ["status" => "error", "message" => "Lỗi không xác định."];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy dữ liệu JSON từ request body
    $data = json_decode(file_get_contents("php://input"), true);
    
    $email = $data["email"] ?? null;
    $password = $data["password"] ?? null;
    $accountType = $data["account_type"] ?? 'user'; // Mặc định là user

    if (empty($email) || empty($password)) {
        $response["message"] = "Vui lòng nhập đầy đủ Email và Mật khẩu.";
        echo json_encode($response);
        exit;
    }

    // Lấy TẤT CẢ thông tin cần thiết: id, password, full_name, role, username
    $stmt = $conn->prepare("SELECT id, password, full_name, role, username FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {
            
            // KIỂM TRA QUYỀN
            if ($accountType === 'admin' && $user['role'] !== 'admin') {
                $response["message"] = "Bạn không có quyền đăng nhập với vai trò Quản trị viên!";
            } else {
                // Đăng nhập thành công -> Lưu session
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["full_name"] = $user["full_name"];
                $_SESSION["user_role"] = $user["role"];

                $response["status"] = "success";
                $response["message"] = "Đăng nhập thành công!";
                
                // === THÊM DỮ LIỆU CẦN THIẾT CHO JAVASCRIPT ===
                // Trả về tên người dùng hoặc tên đầy đủ để hiển thị trên Header
                $response["user_name"] = $user["username"];
                $response["full_name"] = $user["full_name"]; 
                $response["user_role"] = $user["role"];
                
                $response["redirect"] = ($user["role"] === 'admin') ? "admin.html" : "index.html"; 
            }
        } else {
            $response["message"] = "Sai mật khẩu!";
        }
    } else {
        $response["message"] = "Email hoặc Tên đăng nhập không tồn tại!";
    }
}

echo json_encode($response);
?>